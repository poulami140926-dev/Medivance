<?php

namespace App\Http\Controllers\Center;

use App\Http\Controllers\Controller;
use App\Models\CenterBatch;
use App\Models\Course;
use App\Models\Student;
use App\Models\StudentInvoice;
use App\Models\StudentReceipt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class StudentController extends Controller
{
    public function index(): View
    {
        $centerId = Auth::guard('center')->user()->studyCenter->id;
        $students = Student::query()
            ->with(['batch', 'course', 'invoices' => fn ($query) => $query->latest('invoice_date')])
            ->where('study_center_id', $centerId)
            ->latest()
            ->get();
        $courseCategories = $students
            ->pluck('course_category')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('center.students', compact('students', 'courseCategories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->enrollmentRules() + $this->studentRules());

        return $this->saveAdmission($request, $validated);
    }

    public function storeAdmission(Request $request): RedirectResponse
    {
        $centerId = Auth::guard('center')->user()->studyCenter->id;
        $validated = $request->validate($this->enrollmentRules() + [
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id')->where('study_center_id', $centerId),
            ],
        ]);
        $student = Student::where('study_center_id', $centerId)->findOrFail($validated['student_id']);

        return $this->saveAdmission($request, $validated, $student);
    }

    public function invoice(StudentInvoice $invoice): Response
    {
        $centerId = Auth::guard('center')->user()->studyCenter->id;
        $invoice = StudentInvoice::query()
            ->with(['batch', 'student', 'studyCenter'])
            ->where('study_center_id', $centerId)
            ->findOrFail($invoice->id);

        return Pdf::loadView('center.invoice', compact('invoice'))
            ->setPaper('a4')
            ->stream($invoice->invoice_number.'.pdf');
    }

    private function saveAdmission(Request $request, array $validated, ?Student $student = null): RedirectResponse
    {
        $center = Auth::guard('center')->user()->studyCenter;
        $batch = CenterBatch::where('study_center_id', $center->id)
            ->where('status', 'Active')
            ->find($validated['batch_id']);
        if (! $batch) {
            throw ValidationException::withMessages([
                'batch_id' => 'Select an active batch at this center.',
            ]);
        }

        $course = Course::available()->find($validated['selected_course']);
        if (! $course) {
            throw ValidationException::withMessages([
                'selected_course' => 'Select a currently available course.',
            ]);
        }

        $isOnline = $validated['learning_mode'] === 'Online Live';
        $batchMatchesMode = $batch->delivery_mode === 'Both'
            || ($isOnline && $batch->delivery_mode === 'Online')
            || (! $isOnline && $batch->delivery_mode === 'Offline');
        if (! $batchMatchesMode) {
            throw ValidationException::withMessages([
                'batch_id' => 'Select a batch that supports the chosen learning mode.',
            ]);
        }

        if (
            ($isOnline && $course->delivery_mode === 'Offline Classroom Only')
            || (! $isOnline && $course->delivery_mode === 'Online Live Only')
        ) {
            throw ValidationException::withMessages([
                'selected_course' => 'The selected course is not available in that learning mode.',
            ]);
        }

        $courseFee = $isOnline ? $course->online_fee : $course->offline_fee;
        if ($courseFee === null) {
            throw ValidationException::withMessages([
                'selected_course' => 'The selected course has no fee configured for that learning mode.',
            ]);
        }

        $admissionFee = (int) $validated['admission_fee'];
        $discount = (int) $validated['discount_amount'];
        $totalFee = max(0, $courseFee + $admissionFee - $discount);
        $paidAmount = (int) $validated['paying_now'];
        $temporaryPassword = $student ? null : (string) random_int(100000, 999999);

        if ($paidAmount > $totalFee) {
            throw ValidationException::withMessages([
                'paying_now' => 'The amount paid cannot exceed the net fee.',
            ]);
        }
        if ($validated['payment_plan'] === 'Full Payment' && $paidAmount !== $totalFee) {
            throw ValidationException::withMessages([
                'paying_now' => 'Full payment must equal the total payable amount.',
            ]);
        }
        if ($validated['payment_plan'] === 'Partial Payment' && ($paidAmount < 1 || $paidAmount >= $totalFee)) {
            throw ValidationException::withMessages([
                'paying_now' => 'A partial payment must be greater than zero and less than the total payable amount.',
            ]);
        }

        [$student, $invoice, $receipt] = DB::transaction(function () use (
            $request,
            $validated,
            $center,
            $batch,
            $course,
            $courseFee,
            $admissionFee,
            $discount,
            $totalFee,
            $paidAmount,
            $student,
            $temporaryPassword
        ): array {
            if (! $student) {
                $student = Student::create([
                    'study_center_id' => $center->id,
                    'course_id' => $course->id,
                    'batch_id' => $batch->id,
                    'student_name' => $validated['student_name'],
                    'date_of_birth' => $validated['date_of_birth'],
                    'gender' => $validated['gender'],
                    'student_phone' => $validated['student_phone'],
                    'password' => Hash::make($temporaryPassword),
                    'whatsapp_phone' => $validated['whatsapp_phone'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'student_identifier' => $validated['student_identifier'] ?? null,
                    'guardian_name' => $validated['guardian_name'],
                    'guardian_phone' => $validated['guardian_phone'],
                    'guardian_relationship' => $validated['guardian_relationship'] ?? null,
                    'street_address' => $validated['street_address'] ?? null,
                    'city' => $validated['city'] ?? null,
                    'district_state' => $validated['district_state'] ?? null,
                    'pin_code' => $validated['pin_code'] ?? null,
                    'current_class' => $validated['current_class'],
                    'education_board' => $validated['education_board'] ?? null,
                    'last_exam_marks' => $validated['last_exam_marks'] ?? null,
                    'school_name' => $validated['school_name'] ?? null,
                    'admission_date' => $validated['admission_date'] ?? null,
                    'learning_mode' => $validated['learning_mode'],
                    'course_name' => $course->name,
                    'course_category' => $course->category,
                    'preferred_batch' => $batch->name,
                    'discount_amount' => $discount,
                    'course_fee' => $courseFee,
                    'admission_fee' => $admissionFee,
                    'total_fee' => $totalFee,
                    'payment_plan' => $validated['payment_plan'],
                    'paid_amount' => $paidAmount,
                    'balance_amount' => $totalFee - $paidAmount,
                    'payment_mode' => $validated['payment_mode'],
                    'transaction_reference' => $validated['transaction_reference'] ?? null,
                    'payment_remarks' => $validated['payment_remarks'] ?? null,
                ]);
                $student->student_code = sprintf('MED-%s-%04d', now()->format('Y'), $student->id);
            } else {
                $student->fill([
                    'current_class' => $validated['current_class'],
                    'education_board' => $validated['education_board'] ?? null,
                    'last_exam_marks' => $validated['last_exam_marks'] ?? null,
                    'school_name' => $validated['school_name'] ?? null,
                    'admission_date' => $validated['admission_date'] ?? null,
                ]);
            }

            $student->fill([
                'course_id' => $course->id,
                'batch_id' => $batch->id,
                'learning_mode' => $validated['learning_mode'],
                'course_name' => $course->name,
                'course_category' => $course->category,
                'preferred_batch' => $batch->name,
                'discount_amount' => $discount,
                'course_fee' => $courseFee,
                'admission_fee' => $admissionFee,
                'total_fee' => $totalFee,
                'payment_plan' => $validated['payment_plan'],
                'paid_amount' => $paidAmount,
                'balance_amount' => $totalFee - $paidAmount,
                'payment_mode' => $validated['payment_mode'],
                'transaction_reference' => $validated['transaction_reference'] ?? null,
                'payment_remarks' => $validated['payment_remarks'] ?? null,
            ]);

            foreach ([
                'student_photo' => 'photo_path',
                'aadhaar_document' => 'aadhaar_document_path',
                'marksheet_document' => 'marksheet_path',
                'signature_document' => 'signature_path',
            ] as $input => $column) {
                if (! $request->hasFile($input)) {
                    continue;
                }

                $path = $request->file($input)->store('students/'.$student->id, 'local');
                if ($path === false) {
                    throw new RuntimeException('Unable to store the uploaded student document.');
                }

                $student->{$column} = $path;
            }

            $student->save();

            $invoice = StudentInvoice::create([
                'study_center_id' => $center->id,
                'student_id' => $student->id,
                'course_id' => $course->id,
                'batch_id' => $batch->id,
                'invoice_date' => now()->toDateString(),
                'course_name' => $course->name,
                'course_category' => $course->category,
                'learning_mode' => $validated['learning_mode'],
                'preferred_batch' => $batch->name,
                'course_fee' => $courseFee,
                'admission_fee' => $admissionFee,
                'discount_amount' => $discount,
                'total_fee' => $totalFee,
                'payment_plan' => $validated['payment_plan'],
                'paid_amount' => $paidAmount,
                'balance_amount' => $totalFee - $paidAmount,
                'payment_mode' => $validated['payment_mode'],
                'transaction_reference' => $validated['transaction_reference'] ?? null,
                'payment_remarks' => $validated['payment_remarks'] ?? null,
            ]);
            $invoice->invoice_number = sprintf('INV-%s-%06d', now()->format('Y'), $invoice->id);
            $invoice->save();

            $studentTotals = StudentInvoice::query()
                ->where('student_id', $student->id)
                ->selectRaw('SUM(total_fee) as total_fee, SUM(paid_amount) as paid_amount, SUM(balance_amount) as balance_amount')
                ->first();
            $student->fill([
                'total_fee' => $studentTotals->total_fee,
                'paid_amount' => $studentTotals->paid_amount,
                'balance_amount' => $studentTotals->balance_amount,
            ]);

            $receipt = null;
            if ($paidAmount > 0) {
                $feeHead = $admissionFee > 0 && $paidAmount <= $admissionFee
                    ? 'Admission Fee'
                    : ($admissionFee > 0 ? 'Admission + Course Fee' : 'Course Fee');
                $receipt = StudentReceipt::issue([
                    'study_center_id' => $center->id,
                    'student_id' => $student->id,
                    'student_invoice_id' => $invoice->id,
                    'receipt_date' => now()->toDateString(),
                    'fee_head' => $feeHead,
                    'amount' => $paidAmount,
                    'payment_mode' => $validated['payment_mode'],
                    'transaction_reference' => $validated['transaction_reference'] ?? null,
                    'remarks' => $validated['payment_remarks'] ?? null,
                ]);
                $student->receipt_code = $receipt->receipt_number;
            }
            $student->save();

            return [$student, $invoice, $receipt];
        });

        $route = $request->routeIs('center.admissions.store') ? 'center.admissions.create' : 'center.register';

        return redirect()
            ->route($route)
            ->with('registered_student_id', $student->id)
            ->with('registered_invoice_id', $invoice->id)
            ->with('registered_receipt_id', $receipt?->id)
            ->with('generated_student_password', $temporaryPassword)
            ->with('status', $request->routeIs('center.admissions.store')
                ? 'Student admission completed successfully.'
                : 'Student registration completed successfully.');
    }

    private function enrollmentRules(): array
    {
        return [
            'current_class' => ['required', Rule::in([
                'Class XI',
                'Class XII',
                'Class XII Passed (Repeater)',
                'Class X',
                'Class IX',
                'Class VIII',
                'Class VII',
            ])],
            'education_board' => ['nullable', Rule::in(['WBCHSE / WBBSE', 'CBSE', 'ICSE / ISC', 'Other'])],
            'last_exam_marks' => ['nullable', 'string', 'max:12', 'regex:/^(?:100(?:\\.0{1,2})?|[0-9]{1,2}(?:\\.[0-9]{1,2})?)%?$/'],
            'school_name' => ['nullable', 'string', 'max:150'],
            'admission_date' => ['nullable', 'date'],
            'learning_mode' => ['required', Rule::in(['Offline Classroom', 'Online Live'])],
            'selected_course' => ['required', 'integer'],
            'batch_id' => [
                'required',
                'integer',
                Rule::exists('center_batches', 'id')
                    ->where('study_center_id', Auth::guard('center')->user()->studyCenter->id)
                    ->where('status', 'Active'),
            ],
            'discount_amount' => ['required', Rule::in([0, 5000, 10000, 15000])],
            'admission_fee' => ['required', 'integer', 'min:0', 'max:10000000'],
            'payment_plan' => ['required', Rule::in(['Full Payment', 'Partial Payment'])],
            'paying_now' => ['required', 'integer', 'min:0', 'max:10000000'],
            'payment_mode' => ['required', Rule::in(['UPI / QR', 'Cash', 'Card / POS', 'Bank / NEFT'])],
            'transaction_reference' => ['nullable', 'string', 'max:100'],
            'payment_remarks' => ['nullable', 'string', 'max:1000'],
            'declaration' => ['accepted'],
        ];
    }

    private function studentRules(): array
    {
        return [
            'student_name' => ['required', 'string', 'max:150'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', Rule::in(['Female', 'Male', 'Other'])],
            'student_phone' => ['required', 'digits:10'],
            'whatsapp_phone' => ['nullable', 'digits:10'],
            'email' => ['nullable', 'email', 'max:255'],
            'student_identifier' => ['nullable', 'string', 'max:50'],
            'guardian_name' => ['required', 'string', 'max:150'],
            'guardian_phone' => ['required', 'digits:10'],
            'guardian_relationship' => ['nullable', Rule::in(['Father', 'Mother', 'Guardian'])],
            'street_address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'district_state' => ['nullable', 'string', 'max:150'],
            'pin_code' => ['nullable', 'digits:6'],
            'student_photo' => ['nullable', 'image', 'max:2048'],
            'aadhaar_document' => ['nullable', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'marksheet_document' => ['nullable', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'signature_document' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
