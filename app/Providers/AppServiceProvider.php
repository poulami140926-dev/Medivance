<?php

namespace App\Providers;

use App\Models\Course;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.admin', function ($view): void {
            $availableCourses = Course::available()->orderBy('name')->get();

            $view->with('availableCourses', $availableCourses);
        });

        View::composer('layouts.center', function ($view): void {
            $view->with('availableCourseCount', Course::available()->count());
        });
    }
}
