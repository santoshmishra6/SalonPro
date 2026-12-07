<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
// use App\Http\Controllers\Customer\BookingController;
// use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.home', [
        'company'       => null,
        'salon'         => null,
        'salons'        => collect(),
        'services'      => collect(),
        'employees'     => collect(),
        'products'      => collect(),
        'productsCount' => 15,
    ]);
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.store');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    // Route::post('/register', [RegisterController::class, 'register'])
    //     ->middleware('throttle:10,1')
    //     ->name('register.store');
});

// Route::post('/appointments/book', [BookingController::class, 'store'])
//     ->middleware('throttle:20,1')
//     ->name('appointments.book');

// Route::middleware('auth')->group(function () {
//     Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
//     Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
// });