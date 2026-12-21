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
        Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
    });

    // ======================================================
    // BLOK 3: DAFTAR & CRUD LOWONGAN (RIFA - feat/lowongan-crud)
    // ======================================================
    Route::get('/lowongan', [LowonganController::class, 'index'])->name('lowongan.index');
    // Rifa tambahkan route create, store, show, edit, update, destroy di bawah baris ini
    // (pastikan /lowongan/create diletakkan SEBELUM /lowongan/{id})

    // ======================================================
    // BLOK 4: TRANSAKSI & RIWAYAT LAMARAN (KAIRA - feat/lamaran-riwayat)
    // ======================================================
    Route::get('/lamaran/create', [LamaranController::class, 'create'])->name('lamaran.create');
    Route::get('/lamaran/riwayat', [LamaranController::class, 'riwayat'])->name('lamaran.riwayat');
    // Kaira tambahkan route store, terima, tolak, selesai di bawah baris ini
});