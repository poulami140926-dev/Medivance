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
            return redirect()->route('student.dashboard');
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

        return redirect()->intended(route('student.dashboard'));
    }

    public function dashboard(): View
    {
        $student = Auth::guard('student')->user();

        return view('student.dashboard', compact('student'));
    }

    public function exam(Request $request): View
    {
        $student = Auth::guard('student')->user();
        $allowedSubjects = ['physics', 'chemistry', 'biology'];
        $requested = strtolower((string) $request->query('subject', ''));
        $subject = in_array($requested, $allowedSubjects, true) ? $requested : null;

        $allQuestions = [
            [
                'subject' => 'Physics',
                'text' => 'What is the SI unit of force?',
                'options' => ['Joule', 'Newton', 'Watt', 'Pascal'],
                'correct' => 1,
            ],
            [
                'subject' => 'Biology',
                'text' => 'Which of the following is the powerhouse of the cell?',
                'options' => ['Nucleus', 'Mitochondria', 'Ribosome', 'Golgi Body'],
                'correct' => 1,
            ],
            [
                'subject' => 'Chemistry',
                'text' => 'What is the chemical formula of water?',
                'options' => ['CO2', 'O2', 'H2O', 'NaCl'],
                'correct' => 2,
            ],
            [
                'subject' => 'Physics',
                'text' => 'What is the acceleration due to gravity on Earth (approx.)?',
                'options' => ['9.8 m/s²', '6.7 m/s²', '3.0 m/s²', '12.5 m/s²'],
                'correct' => 0,
            ],
            [
                'subject' => 'Chemistry',
                'text' => 'What is the atomic number of Carbon?',
                'options' => ['4', '6', '8', '12'],
                'correct' => 1,
            ],
            [
                'subject' => 'Biology',
                'text' => 'Which pigment is responsible for photosynthesis in plants?',
                'options' => ['Haemoglobin', 'Melanin', 'Chlorophyll', 'Carotene'],
                'correct' => 2,
            ],
            [
                'subject' => 'Physics',
                'text' => 'Which law states that every action has an equal and opposite reaction?',
                'options' => ['First Law', 'Second Law', 'Third Law', 'Ohm’s Law'],
                'correct' => 2,
            ],
            [
                'subject' => 'Chemistry',
                'text' => 'Which gas is most abundant in Earth’s atmosphere?',
                'options' => ['Oxygen', 'Carbon dioxide', 'Argon', 'Nitrogen'],
                'correct' => 3,
            ],
            [
                'subject' => 'Biology',
                'text' => 'What is the basic structural and functional unit of the kidney?',
                'options' => ['Neuron', 'Nephron', 'Alveolus', 'Villus'],
                'correct' => 1,
            ],
            [
                'subject' => 'Physics',
                'text' => 'What is the SI unit of electric current?',
                'options' => ['Volt', 'Ohm', 'Ampere', 'Coulomb'],
                'correct' => 2,
            ],
        ];

        $questions = $subject
            ? array_values(array_filter(
                $allQuestions,
                fn (array $q): bool => strtolower($q['subject']) === $subject
            ))
            : $allQuestions;

        return view('student.exam', compact('student', 'subject', 'questions'));
    }

    public function results(): View
    {
        $student = Auth::guard('student')->user();

        return view('student.results', compact('student'));
    }

    public function profile(): View
    {
        $student = Auth::guard('student')->user()->load(['studyCenter', 'course', 'batch']);

        return view('student.profile', compact('student'));
    }

    public function settings(): View
    {
        $student = Auth::guard('student')->user();

        return view('student.settings', compact('student'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'digits:6'],
            'password' => ['required', 'digits:6', 'confirmed', 'different:current_password'],
        ], [
            'current_password.digits' => 'The current password must be exactly 6 digits.',
            'password.digits' => 'The new password must be exactly 6 digits.',
            'password.different' => 'The new password must be different from the current password.',
        ]);

        $student = Auth::guard('student')->user();

        if (! $student->password || ! Hash::check($validated['current_password'], $student->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        $student->forceFill([
            'password' => $validated['password'],
        ])->save();

        return back()->with('status', 'Your login password has been updated.');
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
