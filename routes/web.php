<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\TechnicianRegisterController;
use App\Http\Controllers\TechnicianDashboardController;
use App\Http\Controllers\TechnicianAcceptController;
use App\Http\Controllers\CustomerRequestController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Technician registration routes
Route::get('/technician/register', [TechnicianRegisterController::class, 'create'])->name('technician.register');
Route::post('/technician/register', [TechnicianRegisterController::class, 'store'])->name('technician.register.store');

Route::get('/emergency', function () {
    return view('emergency');
})->name('emergency');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

// Technician Dashboard
Route::get('/technician/dashboard', [TechnicianDashboardController::class, 'index'])->middleware('auth')->name('technician.dashboard');

Route::get('/profile', [ProfileController::class, 'show'])->middleware('auth')->name('profile');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->middleware('auth')->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->middleware('auth')->name('profile.update');

// Protected routes for authenticated users
Route::middleware('auth')->group(function () {
    // Service Request routes
    Route::get('/service-requests/create', [ServiceRequestController::class, 'create'])->name('service-requests.create');
    Route::post('/service-requests', [ServiceRequestController::class, 'store'])->name('service-requests.store');
    Route::get('/service-requests/{serviceRequest}', [ServiceRequestController::class, 'show'])->name('service-requests.show');
    Route::get('/service-requests/{serviceRequest}/edit', [ServiceRequestController::class, 'edit'])->name('service-requests.edit');
    Route::put('/service-requests/{serviceRequest}', [ServiceRequestController::class, 'update'])->name('service-requests.update');
    Route::post('/service-requests/{serviceRequest}/cancel', [ServiceRequestController::class, 'cancel'])->name('service-requests.cancel');

    // Review routes
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Photo routes
    Route::post('/photos', [PhotoController::class, 'store'])->name('photos.store');
    Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');

    // Technician Accept Request routes
    Route::get('/service-requests/{serviceRequest}/accept', [TechnicianAcceptController::class, 'create'])->name('technician.accept.create');
    Route::post('/service-requests/{serviceRequest}/accept', [TechnicianAcceptController::class, 'store'])->name('technician.accept.store');
    Route::post('/service-requests/{serviceRequest}/reject-proposal', [TechnicianAcceptController::class, 'reject'])->name('technician.reject-proposal');

    // Customer Proposal Response routes
    Route::post('/service-requests/{serviceRequest}/accept-proposal', [CustomerRequestController::class, 'acceptProposal'])->name('customer.accept-proposal');
    Route::post('/service-requests/{serviceRequest}/reject-proposal-customer', [CustomerRequestController::class, 'rejectProposal'])->name('customer.reject-proposal');
});
