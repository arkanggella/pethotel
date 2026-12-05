<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Route;

// Halaman utama: arahkan ke dashboard jika sudah login, atau ke login jika belum
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
})->name('home');

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');
});

// Route untuk pengguna yang sudah login (admin dan pengasuh)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Fitur utama (hapus data dipisah khusus admin di grup bawah)
    Route::resource('pemilik', PemilikController::class)->except(['show', 'destroy']);
    Route::resource('hewan', HewanController::class)->except(['show', 'destroy']);
    Route::resource('reservasi', ReservasiController::class)->except(['show', 'destroy']);

    // Aksi cepat check-out / selesaikan reservasi
    Route::patch('/reservasi/{reservasi}/checkout', [ReservasiController::class, 'checkout'])
        ->name('reservasi.checkout');

    // Hak akses hapus data hanya untuk role admin
    Route::middleware('role:admin')->group(function () {
        Route::delete('/pemilik/{pemilik}', [PemilikController::class, 'destroy'])->name('pemilik.destroy');
        Route::delete('/hewan/{hewan}', [HewanController::class, 'destroy'])->name('hewan.destroy');
        Route::delete('/reservasi/{reservasi}', [ReservasiController::class, 'destroy'])->name('reservasi.destroy');
    });
});