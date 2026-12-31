<?php

namespace App\Http\Controllers;

use App\Models\CenterExpense;
use App\Models\StudentReceipt;
use App\Models\StudyCenter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinancialReportController extends Controller
{
    private const ENTRY_TYPES = ['all', 'income', 'admission', 'course', 'combined', 'expense'];

    public function index(Request $request): View|StreamedResponse|RedirectResponse
    {
        $isAdminReport = $request->routeIs('admin.reports');
        $validator = Validator::make($request->query(), [
            'date_from' => ['nullable', 'date', 'before_or_equal:today'],
            'date_to' => ['nullable', 'date', 'before_or_equal:today', 'after_or_equal:date_from'],
            'type' => ['nullable', Rule::in(self::ENTRY_TYPES)],
            'search' => ['nullable', 'string', 'max:120'],
            'center_id' => [
                'nullable',
                'integer',
                Rule::exists('study_centers', 'id'),
            ],
        ]);
        if ($validator->fails()) {
            return redirect()
                ->route($isAdminReport ? 'admin.reports' : 'center.reports')
                ->withErrors($validator)
                ->withInput($request->query());
        }

        $validated = $validator->validated();
        $dateFrom = $validated['date_from'] ?? now()->startOfMonth()->toDateString();
        $dateTo = $validated['date_to'] ?? now()->toDateString();
        $centerId = $isAdminReport
            ? ($validated['center_id'] ?? null)
            : Auth::guard('center')->user()->studyCenter->id;
        $centers = $isAdminReport ? StudyCenter::orderBy('name')->get(['id', 'name', 'code']) : collect();

        $rangeReceipts = StudentReceipt::query()
            ->with(['student', 'invoice', 'studyCenter'])
            ->when($centerId, fn ($query) => $query->where('study_center_id', $centerId))
            ->whereDate('receipt_date', '>=', $dateFrom)
            ->whereDate('receipt_date', '<=', $dateTo)
            ->orderBy('receipt_date')
            ->orderBy('id')
            ->get();

        $admissionPaidByInvoice = [];
        $invoiceIds = $rangeReceipts->pluck('student_invoice_id')->unique()->values();
        if ($invoiceIds->isNotEmpty()) {
            $invoiceAdmissionFees = $rangeReceipts
                ->pluck('invoice.admission_fee', 'student_invoice_id');

            $priorReceipts = StudentReceipt::query()
                ->whereIn('student_invoice_id', $invoiceIds)
                ->whereDate('receipt_date', '<', $dateFrom)
                ->whereIn('fee_head', ['Admission Fee', 'Admission + Course Fee'])
                ->orderBy('receipt_date')
                ->orderBy('id')
                ->get(['student_invoice_id', 'fee_head', 'amount']);

            foreach ($priorReceipts as $prior) {
                $invoiceId = $prior->student_invoice_id;
                $paid = $admissionPaidByInvoice[$invoiceId] ?? 0;
                if ($prior->fee_head === 'Admission Fee') {
                    $admissionPaidByInvoice[$invoiceId] = $paid + $prior->amount;
                } else {
                    $admissionPaidByInvoice[$invoiceId] = $paid + min(
                        $prior->amount,
                        max(0, (int) ($invoiceAdmissionFees[$invoiceId] ?? 0) - $paid)
                    );
                }
            }
        }

        $allEntries = [];
        foreach ($rangeReceipts as $receipt) {
            $invoiceId = $receipt->student_invoice_id;
            $admissionPaid = $admissionPaidByInvoice[$invoiceId] ?? 0;
            $admissionIncome = 0;
            $courseIncome = 0;

            if ($receipt->fee_head === 'Admission Fee') {
                $admissionIncome = $receipt->amount;
                $admissionPaidByInvoice[$invoiceId] = $admissionPaid + $receipt->amount;
            } elseif ($receipt->fee_head === 'Admission + Course Fee') {
                $admissionIncome = min(
                    $receipt->amount,
                    max(0, $receipt->invoice->admission_fee - $admissionPaid)
                );
                $courseIncome = $receipt->amount - $admissionIncome;
                $admissionPaidByInvoice[$invoiceId] = $admissionPaid + $admissionIncome;
            } else {
                $courseIncome = $receipt->amount;
            }

            $date = $receipt->receipt_date->toDateString();

            $description = $receipt->fee_head.' · '.$receipt->invoice->course_name;
            if ($receipt->transaction_reference) {
                $description .= ' · Ref '.$receipt->transaction_reference;
            }

            $allEntries[] = [
                'date' => $date,
                'date_label' => $receipt->receipt_date->format('d M Y'),
                'sort_id' => $receipt->id,
                'center' => $receipt->studyCenter->name,
                'reference' => $receipt->receipt_number,
                'party' => $receipt->student->student_name,
                'description' => $description,
                'kind' => match ($receipt->fee_head) {
                    'Admission Fee' => 'admission',
                    'Course Fee' => 'course',
                    default => 'combined',
                },
                'badge' => $receipt->fee_head,
                'category' => $receipt->invoice->course_category,
                'mode' => $receipt->payment_mode,
                'income' => $receipt->amount,
                'expense' => 0,
                'admission_income' => $admissionIncome,
                'course_income' => $courseIncome,
            ];
        }

        $expenses = CenterExpense::query()
            ->with('studyCenter')
            ->when($centerId, fn ($query) => $query->where('study_center_id', $centerId))
            ->whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo)
            ->orderBy('expense_date')
            ->orderBy('id')
            ->get();

        foreach ($expenses as $expense) {
            $date = $expense->expense_date->toDateString();
            $allEntries[] = [
                'date' => $date,
                'date_label' => $expense->expense_date->format('d M Y'),
                'sort_id' => $expense->id,
                'center' => $expense->studyCenter->name,
                'reference' => $expense->voucher_number ?? 'EXP-'.$expense->id,
                'party' => $expense->vendor ?: $expense->title,
                'description' => $expense->title,
                'kind' => 'expense',
                'badge' => 'Expense',
                'category' => $expense->category,
                'mode' => $expense->payment_mode,
                'income' => 0,
                'expense' => $expense->amount,
                'admission_income' => 0,
                'course_income' => 0,
            ];
        }

        usort($allEntries, fn (array $a, array $b): int => [$b['date'], $b['sort_id']] <=> [$a['date'], $a['sort_id']]);

        $dailyTotals = [];
        foreach ($allEntries as $entry) {
            $dailyTotals[$entry['date']] ??= [
                'admission_income' => 0,
                'course_income' => 0,
                'expense' => 0,
            ];
            $dailyTotals[$entry['date']]['admission_income'] += $entry['admission_income'];
            $dailyTotals[$entry['date']]['course_income'] += $entry['course_income'];
            $dailyTotals[$entry['date']]['expense'] += $entry['expense'];
        }

        $dailyRows = collect($dailyTotals)
            ->sortKeysDesc()
            ->map(function (array $totals, string $date): array {
                $income = $totals['admission_income'] + $totals['course_income'];

                return [
                    'date_label' => Carbon::parse($date)->format('d M Y'),
                    ...$totals,
                    'income' => $income,
                    'net' => $income - $totals['expense'],
                ];
            })
            ->values();

        $type = $validated['type'] ?? 'all';
        $search = trim($validated['search'] ?? '');
        $entries = collect($allEntries)
            ->filter(function (array $entry) use ($type, $search): bool {
                $typeMatches = match ($type) {
                    'income' => in_array($entry['kind'], ['admission', 'course', 'combined'], true),
                    'all' => true,
                    default => $entry['kind'] === $type,
                };
                $searchable = mb_strtolower(implode(' ', [
                    $entry['date_label'],
                    $entry['reference'],
                    $entry['center'],
                    $entry['party'],
                    $entry['description'],
                    $entry['category'],
                ]));

                return $typeMatches && ($search === '' || str_contains($searchable, mb_strtolower($search)));
            })
            ->values();

        if ($request->query('export') === 'csv') {
            return response()->streamDownload(function () use ($entries): void {
                $stream = fopen('php://output', 'w');
                fwrite($stream, "\xEF\xBB\xBF");
                fputcsv($stream, [
                    'Date',
                    'Center',
                    'Reference',
                    'Student / Vendor',
                    'Particulars',
                    'Entry Type',
                    'Course / Category',
                    'Payment Mode',
                    'Income',
                    'Expense',
                ]);

                foreach ($entries as $entry) {
                    fputcsv($stream, [
                        $entry['date_label'],
                        $entry['center'],
                        $entry['reference'],
                        $entry['party'],
                        $entry['description'],
                        $entry['badge'],
                        $entry['category'],
                        $entry['mode'],
                        $entry['income'],
                        $entry['expense'],
                    ]);
                }

                fclose($stream);
            }, "center-report-{$dateFrom}-to-{$dateTo}.csv", [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        $totalIncome = collect($allEntries)->sum('income');
        $totalExpenses = collect($allEntries)->sum('expense');
        $admissionIncome = collect($allEntries)->sum('admission_income');
        $courseIncome = collect($allEntries)->sum('course_income');

        return view('center.reports', [
            'entries' => $entries,
            'dailyRows' => $dailyRows,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'type' => $type,
            'search' => $search,
            'totalIncome' => $totalIncome,
            'admissionIncome' => $admissionIncome,
            'courseIncome' => $courseIncome,
            'totalExpenses' => $totalExpenses,
            'netSurplus' => $totalIncome - $totalExpenses,
            'netMargin' => $totalIncome > 0 ? round((($totalIncome - $totalExpenses) / $totalIncome) * 100, 1) : 0,
            'isAdminReport' => $isAdminReport,
            'reportLayout' => $isAdminReport ? 'layouts.admin' : 'layouts.center',
            'reportRoute' => $isAdminReport ? 'admin.reports' : 'center.reports',
            'centers' => $centers,
            'selectedCenterId' => $centerId,
            'admissionIncomeTotal' => $dailyRows->sum('admission_income'),
            'courseIncomeTotal' => $dailyRows->sum('course_income'),
            'expenseTotal' => $dailyRows->sum('expense'),
            'incomeTotal' => $dailyRows->sum('income'),
            'netTotal' => $dailyRows->sum('net'),
        ]);
    }
}
