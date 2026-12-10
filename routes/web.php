<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\StudyCenterController;
use App\Http\Controllers\Admin\SliderSlideController;
use App\Http\Controllers\Center\AuthController as CenterAuthController;
use App\Http\Controllers\Center\ExpenseController as CenterExpenseController;
use App\Http\Controllers\Center\StudentController as CenterStudentController;
use App\Http\Controllers\CourseCatalogController;
use App\Http\Controllers\EnquirySubmissionController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courses', [CourseCatalogController::class, 'index'])->name('courses');
Route::view('/about', 'pages.about')->name('about');
Route::view('/faculty', 'pages.faculty')->name('faculty');
Route::view('/reviews', 'pages.reviews')->name('reviews');
Route::view('/scholarship', 'pages.scholarship')->name('scholarship');
Route::get('/contact', [CourseCatalogController::class, 'contact'])->name('contact');

// Student authentication pages
Route::view('/login', 'auth.login')->name('login');
Route::get('/register', [CourseCatalogController::class, 'register'])->name('register');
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
        Route::resource('centers', StudyCenterController::class)->except(['show', 'destroy']);
        Route::resource('courses', AdminCourseController::class)->except(['show']);
        Route::resource('slides', SliderSlideController::class)
            ->except(['create', 'show']);
    });
});

// Center portal
Route::prefix('center')->name('center.')->group(function () {
    Route::get('/login', [CenterAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CenterAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    Route::middleware('center')->group(function () {
        Route::post('/logout', [CenterAuthController::class, 'logout'])->name('logout');
        Route::view('/', 'center.dashboard')->name('dashboard');
        Route::get('/student-register', [CourseCatalogController::class, 'centerRegister'])->name('register');
        Route::post('/student-register', [CenterStudentController::class, 'store'])->name('register.store');
        Route::get('/students', [CenterStudentController::class, 'index'])->name('students');
        Route::get('/courses', [CourseCatalogController::class, 'centerIndex'])->name('courses');
        Route::view('/payments', 'center.payments')->name('payments');
        Route::get('/expenses', [CenterExpenseController::class, 'index'])->name('expenses');
        Route::post('/expenses', [CenterExpenseController::class, 'store'])->name('expenses.store');
        Route::view('/reports', 'center.reports')->name('reports');
    });
});
