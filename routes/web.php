<?php

use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\TestimoniController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// admin
Route::get('/admin', [AdminController::class, 'index']);

Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('pelanggan', PelangganController::class)->except('show');
    Route::resource('layanan', LayananController::class)->except('show');
    Route::resource('promo', PromoController::class)->except('show');
});

// guest
Route::get('/guest', [GuestController::class, 'home'])->name('guest.home');

Route::get('/', [GuestController::class, 'home'])->name('home');
Route::get('/auth', [GuestController::class, 'login'])->name('auth');
Route::get('/register', [GuestController::class, 'register'])->name('register');

Route::post('/auth', [AuthController::class, 'prosesLogin'])->name('auth.proses');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('pelanggan', PelangganController::class)->except('show');
    Route::resource('layanan', LayananController::class)->except('show');
    Route::resource('promo', PromoController::class)->except('show');

    // Tambahkan dua baris ini di dalam grup admin
    Route::resource('testimoni', TestimoniController::class)->except('show');
    Route::resource('pesanan', PesananController::class)->except('show');

});
