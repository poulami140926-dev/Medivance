<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $courses = Course::query()->orderBy('category')->orderBy('name')->get();

        return view('admin.courses.index', compact('courses'));
    }

    public function create(): View
    {
        return view('admin.courses.create', [
            'course' => new Course(['code' => $this->generateCourseCode()]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Course::create($this->validatedData($request));

        return redirect()
            ->route('admin.courses.index')
            ->with('status', 'Course added.');
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.create', compact('course'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $course->update($this->validatedData($request, $course));

        return redirect()
            ->route('admin.courses.index')
            ->with('status', 'Course updated.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()
            ->route('admin.courses.index')
            ->with('status', 'Course deleted.');
    }

    private function validatedData(Request $request, ?Course $course = null): array
    {
        if ($course) {
            $request->merge(['code' => $course->code]);
        }

        if (is_string($request->input('code'))) {
            $request->merge(['code' => strtoupper(trim($request->input('code')))]);
        }

        $codeRules = [
            'required',
            'string',
            'max:50',
            Rule::unique('courses', 'code')->ignore($course?->id),
        ];

        if (!$course) {
            $codeRules[] = 'regex:/^MV-\d{2}-\d{4}$/';
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => $codeRules,
            'category' => ['required', 'string', 'max:80'],
            'target_class' => ['required', 'string', 'max:100'],
            'duration' => ['required', Rule::in(['6 Months', '1 Year', '1.5 Years', '2 Years', '2.5 Years', '3 Years'])],
            'delivery_mode' => ['required', 'in:Both Offline & Online,Offline Classroom Only,Online Live Only'],
            'description' => ['nullable', 'string', 'max:2000'],
            'offline_fee' => ['nullable', 'integer', 'min:0'],
            'online_fee' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['Active', 'Upcoming', 'Inactive'])],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $requiredFees = match ($validated['delivery_mode']) {
            'Both Offline & Online' => ['offline_fee', 'online_fee'],
            'Offline Classroom Only' => ['offline_fee'],
            'Online Live Only' => ['online_fee'],
        };

        foreach ($requiredFees as $feeField) {
            if (!array_key_exists($feeField, $validated) || $validated[$feeField] === null) {
                throw ValidationException::withMessages([
                    $feeField => 'Enter the fee for the selected delivery mode.',
                ]);
            }
        }

        $validated['is_published'] = $request->boolean('is_published');
        $validated['icon'] = $course?->icon ?? 'bi-book';
        $validated['enrolled_seats'] = $course?->enrolled_seats ?? 0;

        return $validated;
    }

    private function generateCourseCode(): string
    {
        do {
            $code = sprintf('MV-%s-%04d', now()->format('y'), random_int(0, 9999));
        } while (Course::query()->where('code', $code)->exists());

        return $code;
    }
}
