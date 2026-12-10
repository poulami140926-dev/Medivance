<?php

namespace App\Http\Controllers\Center;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
            ->with('course')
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
        $validated = $request->validate([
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
            'preferred_batch' => ['required', Rule::in([
                'Morning Batch (07:30 AM – 10:30 AM)',
                'Afternoon Batch (02:00 PM – 05:00 PM)',
                'Evening Batch (05:30 PM – 08:30 PM)',
                'Weekend Batch (Sat & Sun)',
            ])],
            'discount_amount' => ['required', Rule::in([0, 5000, 10000, 15000])],
            'student_photo' => ['nullable', 'image', 'max:2048'],
            'aadhaar_document' => ['nullable', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'marksheet_document' => ['nullable', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'signature_document' => ['nullable', 'image', 'max:2048'],
            'admission_fee' => ['required', 'integer', 'min:0', 'max:10000000'],
            'payment_plan' => ['required', Rule::in(['Full Payment', '2 Installments', '3 Installments'])],
            'paying_now' => ['required', 'integer', 'min:0', 'max:10000000'],
            'payment_mode' => ['required', Rule::in(['UPI / QR', 'Cash', 'Card / POS', 'Bank / NEFT'])],
            'transaction_reference' => ['nullable', 'string', 'max:100'],
            'payment_remarks' => ['nullable', 'string', 'max:1000'],
            'declaration' => ['accepted'],
        ]);

        $course = Course::available()->find($validated['selected_course']);
        if (!$course) {
            throw ValidationException::withMessages([
                'selected_course' => 'Select a currently available course.',
            ]);
        }

        $isOnline = $validated['learning_mode'] === 'Online Live';
        if (
            ($isOnline && $course->delivery_mode === 'Offline Classroom Only')
            || (!$isOnline && $course->delivery_mode === 'Online Live Only')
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

        if ($paidAmount > $totalFee) {
            throw ValidationException::withMessages([
                'paying_now' => 'The amount paid cannot exceed the net fee.',
            ]);
        }

        $center = Auth::guard('center')->user()->studyCenter;
        $student = DB::transaction(function () use (
            $request,
            $validated,
            $center,
            $course,
            $courseFee,
            $admissionFee,
            $discount,
            $totalFee,
            $paidAmount
        ): Student {
            $student = Student::create([
                'study_center_id' => $center->id,
                'course_id' => $course->id,
                'student_name' => $validated['student_name'],
                'date_of_birth' => $validated['date_of_birth'],
                'gender' => $validated['gender'],
                'student_phone' => $validated['student_phone'],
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
                'preferred_batch' => $validated['preferred_batch'],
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
            $student->receipt_code = sprintf('RCP-%s-%04d', now()->format('Y'), $student->id);

            foreach ([
                'student_photo' => 'photo_path',
                'aadhaar_document' => 'aadhaar_document_path',
                'marksheet_document' => 'marksheet_path',
                'signature_document' => 'signature_path',
            ] as $input => $column) {
                if (!$request->hasFile($input)) {
                    continue;
                }

                $path = $request->file($input)->store('students/' . $student->id, 'local');
                if ($path === false) {
                    throw new RuntimeException('Unable to store the uploaded student document.');
                }

                $student->{$column} = $path;
            }

            $student->save();

            return $student;
        });

        return redirect()
            ->route('center.register')
            ->with('registered_student_id', $student->id)
            ->with('status', 'Student registration completed successfully.');
    }
}
