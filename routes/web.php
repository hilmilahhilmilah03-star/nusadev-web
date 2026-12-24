<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LamaranController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// ======================================================
// BLOK 1: AUTH & DASHBOARD (HILMI)
// ======================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ======================================================
    // BLOK 2: MASTER DATA KHUSUS ADMIN (HILMI - feat/auth-master)
    // ======================================================
    Route::middleware('role:admin')->group(function () {
        Route::resource('kategori', KategoriController::class)->except(['show']);
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::resource('users', UserController::class)->except(['show']);
    });

    // ======================================================
    // BLOK 3: DAFTAR & CRUD LOWONGAN (RIFA - fitur-transaksi)
    // ======================================================
    Route::get('/lowongan', [LowonganController::class, 'index'])->name('lowongan.index');
    Route::get('/lowongan/create', [LowonganController::class, 'create'])->name('lowongan.create');
    Route::post('/lowongan', [LowonganController::class, 'store'])->name('lowongan.store');
    Route::get('/lowongan/{id}', [LowonganController::class, 'show'])->name('lowongan.show');
    Route::get('/lowongan/{id}/edit', [LowonganController::class, 'edit'])->name('lowongan.edit');
    Route::put('/lowongan/{id}', [LowonganController::class, 'update'])->name('lowongan.update');
    Route::delete('/lowongan/{id}', [LowonganController::class, 'destroy'])->name('lowongan.destroy');

    // ======================================================
    // BLOK 4: TRANSAKSI & RIWAYAT LAMARAN (KAIRA - feat/lamaran-riwayat)
    // ======================================================
    Route::get('/lamaran/create', [LamaranController::class, 'create'])->name('lamaran.create');
    Route::get('/lamaran/riwayat', [LamaranController::class, 'riwayat'])->name('lamaran.riwayat');
    Route::post('/lamaran', [LamaranController::class, 'store'])->name('lamaran.store');
    Route::patch('/lamaran/{id}/terima', [LamaranController::class, 'terima'])->name('lamaran.terima');
    Route::patch('/lamaran/{id}/tolak', [LamaranController::class, 'tolak'])->name('lamaran.tolak');
    Route::patch('/lamaran/{id}/selesai', [LamaranController::class, 'selesai'])->name('lamaran.selesai');

});