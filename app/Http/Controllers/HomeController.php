<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\SliderSlide;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $slides = SliderSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $courses = Course::available()->orderBy('name')->get();

        return view('pages.home', compact('slides', 'courses'));
    }
}
