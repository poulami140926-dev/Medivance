<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enquiry;
use App\Models\Student;
use App\Models\StudyCenter;
use App\Models\VisitorCounter;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $enquiries = Enquiry::query()
            ->latest()
            ->limit(5)
            ->get();
        $recentStudents = Student::query()
            ->with('studyCenter:id,name')
            ->latest()
            ->limit(5)
            ->get();
        $recentCenters = StudyCenter::query()
            ->latest()
            ->limit(5)
            ->get();
        $totalStudentCount = Student::query()->count();
        $totalCenterCount = StudyCenter::query()->count();
        $activeCenterCount = StudyCenter::query()->where('status', 'Active')->count();
        $totalCourseCount = Course::query()->count();
        $activeCourseCount = Course::query()->where('status', 'Active')->count();
        $totalEnquiryCount = Enquiry::query()->count();
        $visitorCount = VisitorCounter::main()->total_visits;

        $periodStart = now()->startOfMonth()->subMonths(11);
        $periodEnd = now()->endOfMonth();
        $monthRows = collect(range(0, 11))->map(function (int $offset) use ($periodStart): array {
            $month = $periodStart->copy()->addMonths($offset);

            return [
                'key' => $month->format('Y-m'),
                'label' => $month->format('M'),
            ];
        });

        $driver = DB::connection()->getDriverName();
        $monthExpr = $driver === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";

        $studentCountsByMonth = Student::query()
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->selectRaw("{$monthExpr} as month_key, COUNT(*) as total")
            ->groupBy('month_key')
            ->pluck('total', 'month_key');
        $enquiryCountsByMonth = Enquiry::query()
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->selectRaw("{$monthExpr} as month_key, COUNT(*) as total")
            ->groupBy('month_key')
            ->pluck('total', 'month_key');

        $monthlyAdmissions = $monthRows->map(fn (array $month): array => [
            'label' => $month['label'],
            'students' => $studentCountsByMonth->get($month['key'], 0),
            'enquiries' => $enquiryCountsByMonth->get($month['key'], 0),
        ]);
        $monthlyMaximum = max(1, (int) $monthlyAdmissions->max(
            fn (array $month): int => max($month['students'], $month['enquiries'])
        ));
        $monthlyAdmissions = $monthlyAdmissions->map(function (array $month) use ($monthlyMaximum): array {
            $month['studentHeight'] = $month['students'] / $monthlyMaximum * 100;
            $month['enquiryHeight'] = $month['enquiries'] / $monthlyMaximum * 100;

            return $month;
        });

        $courseCategoryCounts = Student::query()
            ->selectRaw('course_category, COUNT(*) as student_count')
            ->groupBy('course_category')
            ->orderByDesc('student_count')
            ->get();
        $courseEnrollmentTotal = (int) $courseCategoryCounts->sum('student_count');
        $courseColors = ['#0b2347', '#f8c832', '#4d91bc', '#7c3aed', '#16a34a', '#db2777'];
        $courseEnrollment = $courseCategoryCounts->values()->map(
            function ($category, int $index) use ($courseEnrollmentTotal, $courseColors): array {
                return [
                    'category' => $category->course_category,
                    'count' => (int) $category->student_count,
                    'percentage' => $courseEnrollmentTotal > 0
                        ? round($category->student_count / $courseEnrollmentTotal * 100)
                        : 0,
                    'color' => $courseColors[$index % count($courseColors)],
                ];
            }
        );
        $donutStops = [];
        $donutOffset = 0;
        foreach ($courseEnrollment as $category) {
            $nextOffset = $donutOffset + ($category['count'] / $courseEnrollmentTotal * 100);
            $donutStops[] = "{$category['color']} {$donutOffset}% {$nextOffset}%";
            $donutOffset = $nextOffset;
        }
        $courseEnrollmentGradient = $donutStops
            ? 'conic-gradient('.implode(',', $donutStops).')'
            : '#e1e7ef';

        return view('admin.dashboard', compact(
            'enquiries',
            'recentStudents',
            'recentCenters',
            'totalStudentCount',
            'totalCenterCount',
            'activeCenterCount',
            'totalCourseCount',
            'activeCourseCount',
            'totalEnquiryCount',
            'visitorCount',
            'monthlyAdmissions',
            'monthlyMaximum',
            'courseEnrollment',
            'courseEnrollmentTotal',
            'courseEnrollmentGradient'
        ));
    }
}
