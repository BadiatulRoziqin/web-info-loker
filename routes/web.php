<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\Umkm\DashboardController as UmkmDashboardController;
use App\Http\Controllers\Umkm\CompanyController;
use App\Http\Controllers\Umkm\JobController as UmkmJobController;
use App\Http\Controllers\Umkm\ApplicationController as UmkmApplicationController;
use App\Http\Controllers\Jobseeker\DashboardController as JobseekerDashboardController;
use App\Http\Controllers\Jobseeker\ApplicationController as JobseekerApplicationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->middleware('guest')->name('password.request');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('guest')->name('password.email');
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->middleware('guest')->name('password.reset');
Route::post('/reset-password', [NewPasswordController::class, 'store'])->middleware('guest')->name('password.update');

// Jobs Routes (Public)
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

// UMKM Routes
Route::middleware(['auth', 'auth.umkm'])->prefix('umkm')->name('umkm.')->group(function () {
    Route::get('/dashboard', [UmkmDashboardController::class, 'index'])->name('dashboard');
    
    // Company Profile
    Route::get('/company/create', [CompanyController::class, 'create'])->name('company.create');
    Route::post('/company', [CompanyController::class, 'store'])->name('company.store');
    Route::get('/company/edit', [CompanyController::class, 'edit'])->name('company.edit');
    Route::put('/company', [CompanyController::class, 'update'])->name('company.update');
    
    // Jobs Management
    Route::resource('jobs', UmkmJobController::class);
    
    // Applications Management
    Route::get('/applications', [UmkmApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [UmkmApplicationController::class, 'show'])->name('applications.show');
    Route::put('/applications/{application}/status', [UmkmApplicationController::class, 'updateStatus'])->name('applications.update-status');
});

// Jobseeker Routes
Route::middleware(['auth', 'auth.jobseeker'])->prefix('jobseeker')->name('jobseeker.')->group(function () {
    Route::get('/dashboard', [JobseekerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [JobseekerDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [JobseekerDashboardController::class, 'updateProfile'])->name('profile.update');
    
    // Job Applications
    Route::get('/jobs/{job}/apply', [JobseekerApplicationController::class, 'create'])->name('jobs.apply.form');
    Route::post('/jobs/{job}/apply', [JobseekerApplicationController::class, 'apply'])->name('jobs.apply');
    Route::get('/applications', [JobseekerApplicationController::class, 'index'])->name('applications.index');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'auth.admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    
    // Company Management
    Route::get('/companies', [App\Http\Controllers\Admin\CompanyController::class, 'index'])->name('companies.index');
    Route::get('/companies/{company}', [App\Http\Controllers\Admin\CompanyController::class, 'show'])->name('companies.show');
    Route::delete('/companies/{company}', [App\Http\Controllers\Admin\CompanyController::class, 'destroy'])->name('companies.destroy');
    
    // Job Management
    Route::get('/jobs', [App\Http\Controllers\Admin\JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{job}', [App\Http\Controllers\Admin\JobController::class, 'show'])->name('jobs.show');
    Route::patch('/jobs/{job}', [App\Http\Controllers\Admin\JobController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{job}', [App\Http\Controllers\Admin\JobController::class, 'destroy'])->name('jobs.destroy');
    
    // Application Management
    Route::get('/applications', [App\Http\Controllers\Admin\ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [App\Http\Controllers\Admin\ApplicationController::class, 'show'])->name('applications.show');
    Route::delete('/applications/{application}', [App\Http\Controllers\Admin\ApplicationController::class, 'destroy'])->name('applications.destroy');
});
