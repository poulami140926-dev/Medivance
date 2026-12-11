<?php

namespace App\Http\Controllers\Center;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentInvoice;
use App\Models\StudentReceipt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentController extends Controller
{
    private const PAYMENT_MODES = ['UPI / QR', 'Cash', 'Card / POS', 'Bank / NEFT'];

    private const FEE_HEADS = ['Course Fee', 'Admission Fee', 'Admission + Course Fee'];

    public function index(Request $request): View
    {
        $centerId = Auth::guard('center')->user()->studyCenter->id;
        $invoices = StudentInvoice::query()
            ->with('student')
            ->where('study_center_id', $centerId)
            ->where('balance_amount', '>', 0)
            ->latest('invoice_date')
            ->get();
        $receipts = StudentReceipt::query()
            ->with(['student', 'invoice'])
            ->where('study_center_id', $centerId)
            ->latest('receipt_date')
            ->latest('id')
            ->get();
        $todayReceipts = $receipts->filter(fn (StudentReceipt $receipt): bool => $receipt->receipt_date->isToday());
        $monthCollection = $receipts
            ->filter(fn (StudentReceipt $receipt): bool => $receipt->receipt_date->isSameMonth(now()))
            ->sum('amount');

        $selectedInvoiceId = null;
        if ($request->filled('invoice_id')) {
            $selectedInvoiceId = $invoices
                ->first(fn (StudentInvoice $invoice): bool => (string) $invoice->id === (string) $request->query('invoice_id'))
                ?->id;
        } elseif ($request->filled('student_id')) {
            $selectedInvoiceId = $invoices
                ->first(fn (StudentInvoice $invoice): bool => (string) $invoice->student_id === (string) $request->query('student_id'))
                ?->id;
        }

        return view('center.payments', [
            'invoices' => $invoices,
            'receipts' => $receipts,
            'todayCollection' => $todayReceipts->sum('amount'),
            'todayReceiptCount' => $todayReceipts->count(),
            'monthCollection' => $monthCollection,
            'pendingCollection' => $invoices->sum('balance_amount'),
            'selectedInvoiceId' => $selectedInvoiceId,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $centerId = Auth::guard('center')->user()->studyCenter->id;
        $validated = $request->validate([
            'invoice_id' => [
                'required',
                'integer',
                Rule::exists('student_invoices', 'id')->where('study_center_id', $centerId),
            ],
            'receipt_date' => ['required', 'date', 'before_or_equal:today'],
            'fee_head' => ['required', Rule::in(self::FEE_HEADS)],
            'amount' => ['required', 'integer', 'min:1', 'max:10000000'],
            'payment_mode' => ['required', Rule::in(self::PAYMENT_MODES)],
            'transaction_reference' => ['nullable', 'string', 'max:100'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $receipt = DB::transaction(function () use ($centerId, $validated): StudentReceipt {
            $invoice = StudentInvoice::query()
                ->where('study_center_id', $centerId)
                ->lockForUpdate()
                ->findOrFail($validated['invoice_id']);

            if ($validated['amount'] > $invoice->balance_amount) {
                throw ValidationException::withMessages([
                    'amount' => 'The payment cannot exceed the remaining invoice balance.',
                ]);
            }

            $receipt = StudentReceipt::issue([
                'study_center_id' => $centerId,
                'student_id' => $invoice->student_id,
                'student_invoice_id' => $invoice->id,
                'receipt_date' => $validated['receipt_date'],
                'fee_head' => $validated['fee_head'],
                'amount' => $validated['amount'],
                'payment_mode' => $validated['payment_mode'],
                'transaction_reference' => $validated['transaction_reference'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
            ]);

            $invoice->paid_amount += $receipt->amount;
            $invoice->balance_amount -= $receipt->amount;
            $invoice->save();

            $studentTotals = StudentInvoice::query()
                ->where('student_id', $invoice->student_id)
                ->selectRaw('SUM(total_fee) as total_fee, SUM(paid_amount) as paid_amount, SUM(balance_amount) as balance_amount')
                ->first();

            Student::whereKey($invoice->student_id)->update([
                'total_fee' => $studentTotals->total_fee,
                'paid_amount' => $studentTotals->paid_amount,
                'balance_amount' => $studentTotals->balance_amount,
                'receipt_code' => $receipt->receipt_number,
            ]);

            return $receipt;
        });

        return redirect()
            ->route('center.payments')
            ->with('status', 'Payment recorded and receipt generated successfully.')
            ->with('created_receipt_id', $receipt->id);
    }

    public function receipt(StudentReceipt $receipt): Response
    {
        $centerId = Auth::guard('center')->user()->studyCenter->id;
        $receipt = StudentReceipt::query()
            ->with(['student', 'invoice', 'studyCenter'])
            ->where('study_center_id', $centerId)
            ->findOrFail($receipt->id);

        return Pdf::loadView('center.receipt', compact('receipt'))
            ->setPaper('a4')
            ->stream($receipt->receipt_number.'.pdf');
    }
}
