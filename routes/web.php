<?php

use Illuminate\Support\Facades\Route;

// Public pages
Route::view('/', 'pages.home')->name('home');
Route::view('/courses', 'pages.courses')->name('courses');
Route::view('/about', 'pages.about')->name('about');
Route::view('/faculty', 'pages.faculty')->name('faculty');
Route::view('/reviews', 'pages.reviews')->name('reviews');
Route::view('/scholarship', 'pages.scholarship')->name('scholarship');
Route::view('/contact', 'pages.contact')->name('contact');

// Student authentication pages
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// Admin portal
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.dashboard')->name('dashboard');
    Route::view('/login', 'admin.login')->name('login');
});
