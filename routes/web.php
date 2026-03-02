<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;

Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/result', [PageController::class, 'result'])->name('result');
Route::post('/result/login', [PageController::class, 'login'])->name('result.login');

// upload results (admin or authenticated users)
Route::post('/result/upload', [PageController::class, 'uploadResult'])->name('result.upload');

// provide a simple sample template (CSV) for admins to download
Route::get('/result/template', [PageController::class, 'downloadTemplate'])->name('result.template');

// Admin routes
Route::prefix('admin')->group(function () {
    Route::get('login', [AdminController::class, 'showLogin'])->name('admin.login');
    Route::post('login', [AdminController::class, 'store'])->name('admin.login.store');
    
    Route::middleware('auth')->group(function () {
        Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('logout', [AdminController::class, 'logout'])->name('admin.logout');
        
        // Student management
        Route::post('students/store', [StudentController::class, 'store'])->name('admin.students.store');
        
        // Subject management
        Route::post('subjects/store', [SubjectController::class, 'store'])->name('admin.subjects.store');
    });
});

// Student authentication + area
Route::prefix('student')->group(function () {
    Route::get('login', [\App\Http\Controllers\StudentAuthController::class, 'showLogin'])->name('student.login');
    Route::post('login', [\App\Http\Controllers\StudentAuthController::class, 'store'])->name('student.login.store');

    Route::middleware('auth')->group(function () {
        Route::get('dashboard', [\App\Http\Controllers\StudentAuthController::class, 'dashboard'])->name('student.dashboard');
        Route::post('logout', [\App\Http\Controllers\StudentAuthController::class, 'logout'])->name('student.logout');
    });
});
