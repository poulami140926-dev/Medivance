<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\SliderSlideController;
use App\Http\Controllers\EnquirySubmissionController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/courses', 'pages.courses')->name('courses');
Route::view('/about', 'pages.about')->name('about');
Route::view('/faculty', 'pages.faculty')->name('faculty');
Route::view('/reviews', 'pages.reviews')->name('reviews');
Route::view('/scholarship', 'pages.scholarship')->name('scholarship');
Route::view('/contact', 'pages.contact')->name('contact');

// Student authentication pages
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::post('/enquiries/home-popup', [EnquirySubmissionController::class, 'homePopup'])
    ->middleware('throttle:5,1')
    ->name('enquiries.home-popup');
Route::post('/enquiries/home-bottom', [EnquirySubmissionController::class, 'homeBottom'])
    ->middleware('throttle:5,1')
    ->name('enquiries.home-bottom');
Route::post('/enquiries/contact', [EnquirySubmissionController::class, 'contact'])
    ->middleware('throttle:5,1')
    ->name('enquiries.contact');

// Admin portal
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
        Route::resource('slides', SliderSlideController::class)
            ->except(['create', 'show']);
    });
});
