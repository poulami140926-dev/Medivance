<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\SliderSlide;
use App\Models\VisitorCounter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $sessionKey = 'medivance_visitor_counted';

        if (! $request->session()->has($sessionKey)) {
            VisitorCounter::main()->increment('total_visits');
            $request->session()->put($sessionKey, true);
        }

        $slides = SliderSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $courses = Course::available()->orderBy('name')->get();

        return view('pages.home', compact('slides', 'courses'));
    }
}
