<?php

use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\TestimoniController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman Guest / Landing Page
Route::get('/', [GuestController::class, 'home'])->name('home');
Route::get('/guest', [GuestController::class, 'home'])->name('guest.home');

// Authentication (Login, Register, Lupa Password, Logout)
Route::get('/auth', [AuthController::class, 'index'])->name('auth');
Route::post('/auth', [AuthController::class, 'prosesLogin'])->name('auth.proses');
Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])->name('redirect.google');
Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');

Route::get('/forgot-password', [AuthController::class, 'forgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('checkislogin')
    ->name('auth.logout');

Route::middleware('checkislogin')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Halaman Khusus Admin (Wajib Login & Role Admin)
Route::middleware(['checkislogin', 'checkrole:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        Route::delete('layanan/{layanan}/images/{image}', [LayananController::class, 'destroyImage'])
            ->scopeBindings()
            ->name('layanan.images.destroy');
        Route::resource('pelanggan', PelangganController::class)->except('show');
        Route::resource('layanan', LayananController::class)->except('show');
        Route::resource('promo', PromoController::class)->except('show');
        Route::resource('testimoni', TestimoniController::class)->except('show');
        Route::resource('pesanan', PesananController::class)->except('show');
    });
