<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahanController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ImporController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\DashboardController;

// Pengalihan halaman utama langsung ke form login
Route::redirect('/', '/login');

// Autentikasi Pengguna (Login & Logout)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Dashboard Manajer
Route::get('/manajer/dashboard', [DashboardController::class, 'manajer'])->name('manajer.dashboard');

// Kelola Bahan Baku
Route::get('/manajer/bahan', [BahanController::class, 'index'])->name('manajer.bahan.index');
Route::post('/manajer/bahan', [BahanController::class, 'store'])->name('manajer.bahan.store');
Route::put('/manajer/bahan/{id}', [BahanController::class, 'update'])->name('manajer.bahan.update');
Route::post('/manajer/bahan/sinkronisasi', [BahanController::class, 'sinkronisasiSupplier'])->name('manajer.bahan.sinkronisasi')->middleware(['auth', 'role:manajer']);

// Kelola Menu Kafe
Route::get('/manajer/menu', [MenuController::class, 'index'])->name('manajer.menu.index');
Route::post('/manajer/menu', [MenuController::class, 'store'])->name('manajer.menu.store');
Route::put('/manajer/menu/{id}', [MenuController::class, 'update'])->name('manajer.menu.update');
Route::patch('/manajer/menu/{id}/status', [MenuController::class, 'status'])->name('manajer.menu.status');

// Kelola Resep Menu
Route::get('/manajer/resep', [ResepController::class, 'index'])->name('manajer.resep.index');
Route::post('/manajer/resep', [ResepController::class, 'store'])->name('manajer.resep.store');
Route::put('/manajer/resep/{menuId}', [ResepController::class, 'update'])->name('manajer.resep.update');

// Laporan Manajer
Route::get('/manajer/laporan', [LaporanController::class, 'index'])->name('manajer.laporan.index');

// Impor Data Awal CSV
Route::get('/manajer/impor', [ImporController::class, 'index'])->name('manajer.impor.index');
Route::post('/manajer/impor', [ImporController::class, 'proses'])->name('manajer.impor.proses');

// Pencatatan Stok Masuk
Route::get('/manajer/index', [StokController::class, 'index'])->name('manajer.stok.index');
Route::post('/manajer/index', [StokController::class, 'store'])->name('manajer.stok.store');

// Dashboard Kasir
Route::get('/kasir/dashboard', [DashboardController::class, 'kasir'])->name('kasir.dashboard');

// Kelola Transaksi Pesanan Kasir
Route::get('/kasir/pesanan', [PesananController::class, 'index'])->name('kasir.pesanan.index');
Route::get('/kasir/pesanan/buat', [PesananController::class, 'create'])->name('kasir.pesanan.create');
Route::post('/kasir/pesanan', [PesananController::class, 'store'])->name('kasir.pesanan.store');
Route::get('/kasir/pesanan/{id}/struk', [PesananController::class, 'struk'])->name('kasir.pesanan.struk');
Route::patch('/kasir/pesanan/{id}/status', [PesananController::class, 'updateStatus'])->name('kasir.pesanan.status');

// Daftar Menu untuk Kasir
Route::get('/kasir/menu', [MenuController::class, 'kasirIndex'])->name('kasir.menu.index');

// Pengaturan Akun & Ganti Password Mandiri Staf
Route::middleware('auth')->group(function () {
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan/password', [PengaturanController::class, 'updatePassword'])->name('pengaturan.password');
});

