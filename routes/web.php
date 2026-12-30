<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ReservasiController;

// --- HALAMAN PUBLIK (PELANGGAN - TANPA LOGIN) ---
Route::get('/', [BookingController::class, 'index'])->name('home');
Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking/konfirmasi', [BookingController::class, 'konfirmasi'])->name('booking.konfirmasi');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/{reservasi}/sukses', [BookingController::class, 'sukses'])->name('booking.sukses');
Route::get('/booking/{reservasi}/cetak', [BookingController::class, 'cetakPdf'])->name('booking.cetak');

// --- LOGIN / LOGOUT ADMIN ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- HALAMAN ADMIN (WAJIB LOGIN) ---
Route::middleware('auth')->group(function () {
    Route::resource('studios', StudioController::class);
    Route::resource('pelanggans', PelangganController::class);
    Route::resource('reservasis', ReservasiController::class);
    Route::patch('reservasis/{reservasi}/selesai', [ReservasiController::class, 'selesai'])->name('reservasis.selesai');
});