<?php

use App\Http\Controllers\Auth\OtpLoginController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicStorageController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index'])->name('website');

Route::middleware(['web'])->group(function () {
    Route::get('/login', function () {
        if (Auth::check()) {
            return redirect(Auth::user()->dashboardUrl());
        }

        return view('auth.login');
    })->middleware('guest')->name('login');

    Route::post('/login', [OtpLoginController::class, 'sendOtp'])->name('login.store');
    Route::post('/login/otp/send', [OtpLoginController::class, 'sendOtp'])->name('login.otp.send');
    Route::post('/login/otp/verify', [OtpLoginController::class, 'verifyOtp'])->name('login.otp.verify');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/my-profile', [ProfileController::class, 'index'])->name('my-profile');
    Route::put('/my-profile', [ProfileController::class, 'update'])->name('my-profile.update');
    Route::put('/my-profile/password', [ProfileController::class, 'updatePassword'])->name('my-profile.password');
});

require __DIR__.'/supeadmin.php';
require __DIR__.'/settings.php';
require __DIR__.'/institute.php';

Route::get('/storage/{path}', [PublicStorageController::class, 'show'])
    ->where('path', '.*')
    ->name('storage.public');

Route::get('/{slug}', [PageController::class, 'index'])->where('slug', '([A-Za-z0-9\-]+)')->name('page');
