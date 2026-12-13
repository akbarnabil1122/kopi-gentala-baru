<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\AdminPesananController;

// ==========================================
// LOGIN ADMIN
// ==========================================

Route::get('/login', [AdminAuthController::class, 'formLogin'])
    ->name('login');

Route::post('/login', [AdminAuthController::class, 'login'])
    ->name('login.submit');

// ==========================================
// VERIFIKASI MFA
// ==========================================

Route::post('/verifikasi-mfa', [AdminAuthController::class, 'verifyMFA'])
    ->name('mfa.verify');

// ==========================================
// HALAMAN ADMIN (WAJIB LOGIN)
// ==========================================

Route::middleware('auth:admin')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    // MANAJEMEN PRODUK
    Route::get('/produk', [AdminProdukController::class, 'index'])
        ->name('produk.index');

    Route::post('/produk', [AdminProdukController::class, 'store'])
        ->name('produk.store');

    Route::put('/produk/{produk}', [AdminProdukController::class, 'update'])
        ->name('produk.update');

    Route::delete('/produk/{produk}', [AdminProdukController::class, 'destroy'])
        ->name('produk.destroy');

    Route::get('/produk/laporan-stok', [AdminProdukController::class, 'exportStok'])
        ->name('produk.export');

    // MANAJEMEN PESANAN
    Route::get('/pesanan', [AdminPesananController::class, 'index'])
        ->name('pesanan.index');

    Route::put('/pesanan/{id}/status', [AdminPesananController::class, 'update'])
        ->name('pesanan.update-status');

    Route::put('/pesanan/{id}/verifikasi', [AdminPesananController::class, 'verifikasi'])
        ->name('pesanan.verifikasi');

    // LOGOUT
    Route::post('/logout', function () {
        Auth::guard('admin')->logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('admin.login');
    })->name('logout');

});