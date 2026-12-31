<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CenterRecordsController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\SliderSlideController;
use App\Http\Controllers\Admin\StudyCenterController;
use App\Http\Controllers\Center\AuthController as CenterAuthController;
use App\Http\Controllers\Center\BatchController as CenterBatchController;
use App\Http\Controllers\Center\ExpenseController as CenterExpenseController;
use App\Http\Controllers\Center\PaymentController as CenterPaymentController;
use App\Http\Controllers\Center\StudentController as CenterStudentController;
use App\Http\Controllers\CourseCatalogController;
use App\Http\Controllers\EnquirySubmissionController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentPortalController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courses', [CourseCatalogController::class, 'index'])->name('courses');
Route::view('/about', 'pages.about')->name('about');
Route::view('/faculty', 'pages.faculty')->name('faculty');
Route::view('/reviews', 'pages.reviews')->name('reviews');
Route::view('/scholarship', 'pages.scholarship')->name('scholarship');
Route::view('/terms-and-conditions', 'pages.terms')->name('terms');
Route::get('/contact', [CourseCatalogController::class, 'contact'])->name('contact');

// Student authentication pages
Route::get('/login', [StudentPortalController::class, 'showLogin'])->name('login');
Route::post('/login', [StudentPortalController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('student.login.submit');
Route::middleware('auth:student')->group(function () {
    Route::get('/student/dashboard', [StudentPortalController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/student/exam', [StudentPortalController::class, 'exam'])->name('student.exam');
    Route::get('/student/results', [StudentPortalController::class, 'results'])->name('student.results');
    Route::get('/student/profile', [StudentPortalController::class, 'profile'])->name('student.profile');
    Route::get('/student/settings', [StudentPortalController::class, 'settings'])->name('student.settings');
    Route::post('/student/settings/password', [StudentPortalController::class, 'updatePassword'])->name('student.settings.password');
    Route::get('/my-account', [StudentPortalController::class, 'account'])->name('student.account');
    Route::get('/my-account/invoices/{invoice}', [StudentPortalController::class, 'invoice'])->name('student.invoices.show');
    Route::get('/my-account/receipts/{receipt}', [StudentPortalController::class, 'receipt'])->name('student.receipts.show');
    Route::post('/student/logout', [StudentPortalController::class, 'logout'])->name('student.logout');
});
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
        Route::get('/admissions', [CenterRecordsController::class, 'admissions'])->name('admissions.index');
        Route::get('/students', [CenterRecordsController::class, 'students'])->name('students.index');
        Route::get('/expenses', [CenterRecordsController::class, 'expenses'])->name('expenses.index');
        Route::get('/receipts', [CenterRecordsController::class, 'receipts'])->name('receipts.index');
        Route::get('/receipts/{receipt}', [CenterRecordsController::class, 'receipt'])->name('receipts.show');
        Route::get('/invoices/{invoice}', [CenterRecordsController::class, 'invoice'])->name('invoices.show');
        Route::get('/reports', [FinancialReportController::class, 'index'])->name('reports');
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
        Route::get('/admissions/create', [CourseCatalogController::class, 'centerAdmission'])->name('admissions.create');
        Route::post('/admissions', [CenterStudentController::class, 'storeAdmission'])->name('admissions.store');
        Route::get('/invoices/{invoice}', [CenterStudentController::class, 'invoice'])->name('invoices.show');
        Route::get('/students', [CenterStudentController::class, 'index'])->name('students');
        Route::get('/courses', [CourseCatalogController::class, 'centerIndex'])->name('courses');
        Route::get('/batches', [CenterBatchController::class, 'index'])->name('batches');
        Route::post('/batches', [CenterBatchController::class, 'store'])->name('batches.store');
        Route::get('/batches/{batch}/edit', [CenterBatchController::class, 'edit'])->name('batches.edit');
        Route::put('/batches/{batch}', [CenterBatchController::class, 'update'])->name('batches.update');
        Route::get('/payments', [CenterPaymentController::class, 'index'])->name('payments');
        Route::post('/payments', [CenterPaymentController::class, 'store'])->name('payments.store');
        Route::get('/receipts/{receipt}', [CenterPaymentController::class, 'receipt'])->name('receipts.show');
        Route::get('/expenses', [CenterExpenseController::class, 'index'])->name('expenses');
        Route::post('/expenses', [CenterExpenseController::class, 'store'])->name('expenses.store');
        Route::get('/reports', [FinancialReportController::class, 'index'])->name('reports');
    });
});
