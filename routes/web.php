<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

// ==========================================
// LOGIN
// ==========================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// ==========================================
// DASHBOARD ADMIN DAN KASIR
// ==========================================

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// ==========================================
// ADMIN: PRODUK, KATEGORI, DAN LAPORAN
// KHUSUS ROLE ADMIN
// ==========================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Manajemen Produk
        Route::resource('products', ProductController::class);

        // Manajemen Kategori
        Route::resource('categories', CategoryController::class);

        // Manajemen Pengguna
        Route::resource('users', UserController::class);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('users.toggleStatus');

        // Laporan Penjualan
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])
            ->name('reports.export');

    });

// ==========================================
// POS KASIR DAN CHECKOUT
// ADMIN DAN KASIR
// ==========================================

Route::middleware(['auth'])->group(function () {

    Route::get('/cashier/pos', [SaleController::class, 'index'])
        ->name('cashier.pos');

    Route::post('/cashier/checkout', [SaleController::class, 'checkout'])
        ->name('cashier.checkout');

});

// ==========================================
// RIWAYAT DAN DETAIL TRANSAKSI
// ADMIN DAN KASIR
// ==========================================

Route::middleware(['auth'])->group(function () {

    Route::get('/transactions', [TransactionController::class, 'index'])
        ->name('transactions.index');

    Route::get('/transactions/{id}', [TransactionController::class, 'show'])
        ->name('transactions.show');

});

// ==========================================
// LOGOUT
// ==========================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {
    return redirect()->route('login');
});
