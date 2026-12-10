<?php
namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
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
        $registeredStudentId = $request->session()->get('registered_student_id');
        $registeredStudent = $registeredStudentId
            ? Student::with('course')
                ->where('study_center_id', auth('center')->user()->studyCenter->id)
                ->find($registeredStudentId)
            : null;

        return view('center.student-register', compact('courses', 'registeredStudent'));
    }
}
