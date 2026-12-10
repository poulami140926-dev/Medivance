<?php

namespace App\Http\Controllers\Center;

use App\Http\Controllers\Controller;
use App\Models\CenterExpense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class ExpenseController extends Controller
{
    private const CATEGORIES = [
        'Center Rent',
        'Electricity & Internet',
        'Faculty Honorarium',
        'Study Material & Printing',
        'Marketing & Banners',
        'Housekeeping & Maintenance',
        'Office Stationery',
        'Miscellaneous',
    ];

    private const PAYMENT_MODES = [
        'Cash',
        'UPI / QR',
        'Bank Transfer / NEFT',
        'Cheque',
    ];

    public function index(): View
    {
        $centerId = Auth::guard('center')->user()->studyCenter->id;
        $monthExpenses = CenterExpense::query()
            ->where('study_center_id', $centerId)
            ->whereBetween('expense_date', [
                now()->startOfMonth()->toDateString(),
                now()->endOfMonth()->toDateString(),
            ])
            ->get(['category', 'amount']);
        $monthlyTotal = $monthExpenses->sum('amount');
        $categoryTotals = $monthExpenses
            ->groupBy('category')
            ->map(fn ($expenses) => $expenses->sum('amount'))
            ->sortDesc();
        $expenses = CenterExpense::query()
            ->where('study_center_id', $centerId)
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        return view('center.expenses', compact('expenses', 'monthlyTotal', 'categoryTotals'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'expense_date' => ['required', 'date', 'before_or_equal:today'],
            'amount' => ['required', 'integer', 'min:1', 'max:100000000'],
            'payment_mode' => ['required', Rule::in(self::PAYMENT_MODES)],
            'vendor' => ['nullable', 'string', 'max:150'],
            'bill_number' => ['nullable', 'string', 'max:100'],
            'attachment' => ['nullable', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $centerId = Auth::guard('center')->user()->studyCenter->id;
        DB::transaction(function () use ($request, $validated, $centerId): void {
            $expense = CenterExpense::create([
                'study_center_id' => $centerId,
                'title' => $validated['title'],
                'category' => $validated['category'],
                'expense_date' => $validated['expense_date'],
                'amount' => $validated['amount'],
                'payment_mode' => $validated['payment_mode'],
                'vendor' => $validated['vendor'] ?? null,
                'bill_number' => $validated['bill_number'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
            ]);

            $expense->voucher_number = sprintf('VCH-%s-%04d', now()->format('Y'), $expense->id);

            if ($request->hasFile('attachment')) {
                $path = $request->file('attachment')->store('center-expenses/' . $centerId, 'local');
                if ($path === false) {
                    throw new RuntimeException('Unable to store the uploaded expense attachment.');
                }

                $expense->attachment_path = $path;
            }

            $expense->save();
        });

        return redirect()
            ->route('center.expenses')
            ->with('status', 'Expense saved successfully.');
    }
}
