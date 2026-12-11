<?php

namespace App\Http\Controllers;

use App\Models\StudentInvoice;
use App\Models\StudentReceipt;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('student')->check()) {
            return redirect()->route('student.account');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_phone' => ['required', 'digits:10'],
            'password' => ['required', 'digits:6'],
        ]);

        $student = Student::query()
            ->where('student_phone', $validated['student_phone'])
            ->whereNotNull('password')
            ->get()
            ->first(fn (Student $student): bool => Hash::check($validated['password'], $student->password));

        if (! $student) {
            throw ValidationException::withMessages([
                'student_phone' => 'The phone number or password is incorrect.',
            ]);
        }

        Auth::guard('student')->login($student);
        $request->session()->regenerate();

        return redirect()->intended(route('student.account'));
    }

    public function account(): View
    {
        $student = Auth::guard('student')->user()->load([
            'invoices' => fn ($query) => $query
                ->with(['receipts', 'batch'])
                ->orderByDesc('invoice_date')
                ->orderByDesc('id'),
        ]);
        $totalFee = $student->invoices->sum('total_fee');
        $totalPaid = $student->invoices->sum('paid_amount');
        $totalDue = $student->invoices->sum('balance_amount');

        return view('student.account', compact('student', 'totalFee', 'totalPaid', 'totalDue'));
    }

    public function invoice(StudentInvoice $invoice): Response
    {
        $student = Auth::guard('student')->user();
        $invoice = StudentInvoice::query()
            ->with(['batch', 'student', 'studyCenter'])
            ->where('student_id', $student->id)
            ->findOrFail($invoice->id);

        return Pdf::loadView('center.invoice', compact('invoice'))
            ->setPaper('a4')
            ->stream($invoice->invoice_number.'.pdf');
    }

    public function receipt(StudentReceipt $receipt): Response
    {
        $student = Auth::guard('student')->user();
        $receipt = StudentReceipt::query()
            ->with(['student', 'invoice', 'studyCenter'])
            ->where('student_id', $student->id)
            ->findOrFail($receipt->id);

        return Pdf::loadView('center.receipt', compact('receipt'))
            ->setPaper('a4')
            ->stream($receipt->receipt_number.'.pdf');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('student')->logout();
        $request->session()->regenerate();

        return redirect()->route('home');
    }
}
