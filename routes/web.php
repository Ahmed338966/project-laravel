<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\CheckRole;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Applications
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('applications.store');

    // Employer routes
    Route::middleware([CheckRole::class . ':employer'])->prefix('employer')->name('employer.')->group(function () {
        Route::get('/dashboard', [EmployerController::class, 'dashboard'])->name('dashboard');
        
        // Changed: Added back the show route
        Route::resource('jobs', EmployerController::class);
        
        Route::get('/applications', [EmployerController::class, 'applications'])->name('applications');
        Route::patch('/applications/{application}', [EmployerController::class, 'updateApplication'])->name('applications.update');
    });

    // Admin routes
    Route::middleware([CheckRole::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/jobs', [AdminController::class, 'jobs'])->name('jobs');
        Route::patch('/jobs/{job}/approve', [AdminController::class, 'approveJob'])->name('jobs.approve');
        Route::delete('/jobs/{job}', [AdminController::class, 'deleteJob'])->name('jobs.delete');
    });
});