<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\OrderVerificationController;
use App\Http\Controllers\Admin\PaymentVerificationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserVerificationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureApproved;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Otentikasi
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Profil (admin dan pelanggan)
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');
});

// Pelanggan
Route::middleware(['auth', EnsureRole::class.':pelanggan'])->group(function () {
    Route::get('/akun/status', [CustomerController::class, 'status'])->name('akun.status');
    Route::get('/pengumuman', [CustomerController::class, 'announcements'])->name('pengumuman');

    // Hanya pelanggan yang akunnya sudah diterima admin
    Route::middleware(EnsureApproved::class)->group(function () {
        Route::get('/pesanan', [OrderController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/buat', [OrderController::class, 'create'])->name('pesanan.create');
        Route::post('/pesanan', [OrderController::class, 'store'])->name('pesanan.store');
        Route::get('/pesanan/{order}/bayar', [PaymentController::class, 'create'])->name('pembayaran.create');
        Route::post('/pesanan/{order}/bayar', [PaymentController::class, 'store'])->name('pembayaran.store');
        Route::patch('/pesanan/{order}/selesai', [OrderController::class, 'complete'])->name('pesanan.selesai');
        Route::delete('/pesanan/{order}', [OrderController::class, 'cancel'])->name('pesanan.batal');
    });
});

// Admin
Route::middleware(['auth', EnsureRole::class.':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');

    Route::get('/pendaftaran', [UserVerificationController::class, 'index'])->name('users.index');
    Route::patch('/pendaftaran/{user}', [UserVerificationController::class, 'update'])->name('users.update');
    Route::delete('/pendaftaran/{user}', [UserVerificationController::class, 'destroy'])->name('users.destroy');

    Route::get('/pesanan', [OrderVerificationController::class, 'index'])->name('orders.index');
    Route::patch('/pesanan/{order}', [OrderVerificationController::class, 'update'])->name('orders.update');
    Route::delete('/pesanan/{order}', [OrderVerificationController::class, 'destroy'])->name('orders.destroy');

    Route::get('/pembayaran', [PaymentVerificationController::class, 'index'])->name('payments.index');
    Route::patch('/pembayaran/{payment}', [PaymentVerificationController::class, 'update'])->name('payments.update');

    Route::resource('pengumuman', AnnouncementController::class)->except('show');
});