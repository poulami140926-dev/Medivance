<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enquiry;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $enquiries = Enquiry::query()
            ->latest()
            ->limit(5)
            ->get();
        $activeCourseCount = Course::query()->where('status', 'Active')->count();
        $activeCourseCategoryCount = Course::query()
            ->where('status', 'Active')
            ->distinct('category')
            ->count('category');

        return view('admin.dashboard', compact('enquiries', 'activeCourseCount', 'activeCourseCategoryCount'));
    }
}
