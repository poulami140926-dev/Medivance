<?php

namespace App\Http\Controllers;

use App\Models\CenterBatch;
use App\Models\Course;
use App\Models\Student;
use App\Models\StudentInvoice;
use App\Models\StudentReceipt;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseCatalogController extends Controller
{
    public function index(): View
    {
        $courses = Course::available()->orderBy('category')->orderBy('name')->get();

        return view('pages.courses', compact('courses'));
    }

    public function contact(): View
    {
        $courses = Course::available()->orderBy('name')->get();

        return view('pages.contact', compact('courses'));
    }

    public function register(): View
    {
        $courses = Course::available()->orderBy('name')->get();

        return view('auth.register', compact('courses'));
    }

    public function centerIndex(): View
    {
        $courses = Course::available()->orderBy('category')->orderBy('name')->get();

        return view('center.courses', compact('courses'));
    }

    public function centerRegister(Request $request): View
    {
        $courses = Course::available()->orderBy('name')->get();
        $centerId = auth('center')->user()->studyCenter->id;
        $batches = CenterBatch::where('study_center_id', $centerId)
            ->where('status', 'Active')
            ->orderBy('name')
            ->get();
        $registeredStudent = Student::with('course')
            ->where('study_center_id', $centerId)
            ->find($request->session()->get('registered_student_id'));
        $registeredInvoice = StudentInvoice::where('study_center_id', $centerId)
            ->find($request->session()->get('registered_invoice_id'));
        $registeredReceipt = StudentReceipt::where('study_center_id', $centerId)
            ->find($request->session()->get('registered_receipt_id'));
        $isAdmission = false;
        $students = collect();

        return view('center.student-register', compact('courses', 'registeredStudent', 'registeredInvoice', 'registeredReceipt', 'isAdmission', 'students', 'batches'));
    }

    public function centerAdmission(Request $request): View
    {
        $centerId = auth('center')->user()->studyCenter->id;
        $courses = Course::available()->orderBy('name')->get();
        $batches = CenterBatch::where('study_center_id', $centerId)
            ->where('status', 'Active')
            ->orderBy('name')
            ->get();
        $students = Student::where('study_center_id', $centerId)
            ->orderBy('student_name')
            ->get(['id', 'student_code', 'student_name', 'student_phone']);
        $registeredStudent = Student::with('course')
            ->where('study_center_id', $centerId)
            ->find($request->session()->get('registered_student_id'));
        $registeredInvoice = StudentInvoice::where('study_center_id', $centerId)
            ->find($request->session()->get('registered_invoice_id'));
        $registeredReceipt = StudentReceipt::where('study_center_id', $centerId)
            ->find($request->session()->get('registered_receipt_id'));
        $isAdmission = true;

        return view('center.student-register', compact('courses', 'registeredStudent', 'registeredInvoice', 'registeredReceipt', 'isAdmission', 'students', 'batches'));
    }
}
