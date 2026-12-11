<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Owner\DashboardController;
// use App\Http\Controllers\Customer\BookingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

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
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])
        ->middleware('throttle:register')
        ->name('register.store');

    // Password reset (add these if you haven't already)
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:password-reset')
        ->name('password.email');
});

Route::middleware(['auth', 'role:owner,branch-manager'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
    });

Route::get('/csrf-debug', function (Request $request) {
    return response()->json([
        'session_token'     => $request->session()->token(),
        'csrf_token_helper' => csrf_token(),
        'session_id'        => $request->session()->getId(),
        'cookies_received'  => $request->cookies->all(),
    ]);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Public booking
Route::get('/api/public/available-slots', [PublicBookingController::class, 'availableSlots'])
    ->middleware('throttle:slots')
    ->name('slots');

Route::post('/appointments/book', [PublicBookingController::class, 'book'])
    ->middleware('throttle:book')
    ->name('book');