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

// Autentikasi Pengguna 
Route::get('/login',[AuthController::class, 'showLoginForm'])->name('login'); // Menampilkan form login
Route::post('/login',[AuthController::class, 'login'])->name('login.process'); // Memproses verifikasi login
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout'); // Memproses logout akun


    // Rute untuk Peran Manajer
    Route::get('/manajer/dashboard', [DashboardController::class, 'manajer'])->name('manajer.dashboard'); // Dashboard ringkasan manajer
    
    // Kelola Bahan Baku
    Route::get('/manajer/bahan', [BahanController::class, 'index'])->name('manajer.bahan.index'); // Menampilkan daftar bahan
    Route::post('/manajer/bahan', [BahanController::class, 'store'])->name('manajer.bahan.store'); // Menambah bahan baru
    Route::put('/manajer/bahan/{id}', [BahanController::class, 'update'])->name('manajer.bahan.update'); // Mengedit bahan
    Route::post('/manajer/bahan/sinkronisasi', [BahanController::class, 'sinkronisasiSupplier'])->name('manajer.bahan.sinkronisasi') // Sinkronisasi harga supplier
    ->middleware(['auth', 'role:manajer']);

    // Kelola Menu Kafe
    Route::get('/manajer/menu', [MenuController::class, 'index'])->name('manajer.menu.index'); // Menampilkan daftar menu & HPP
    Route::post('/manajer/menu', [MenuController::class, 'store'])->name('manajer.menu.store'); // Menambah menu baru
    Route::put('/manajer/menu/{id}', [MenuController::class, 'update'])->name('manajer.menu.update'); // Mengedit menu
    Route::patch('/manajer/menu/{id}/status', [MenuController::class, 'status'])->name('manajer.menu.status'); // Mengubah status aktif/nonaktif menu

    // Kelola Resep Menu
    Route::get('/manajer/resep', [ResepController::class, 'index'])->name('manajer.resep.index'); // Menampilkan daftar & form resep
    Route::post('/manajer/resep', [ResepController::class, 'store'])->name('manajer.resep.store'); // Menambah resep baru
    Route::put('/manajer/resep/{menuId}', [ResepController::class, 'update'])->name('manajer.resep.update'); // Mengubah resep yang ada

    // Laporan Manajer
    Route::get('/manajer/laporan', [LaporanController::class, 'index'])->name('manajer.laporan.index'); // Laporan penjualan, bahan menipis, HPP & margin

    // Impor Data Awal CSV
    Route::get('/manajer/impor', [ImporController::class, 'index'])->name('manajer.impor.index'); // Form upload CSV
    Route::post('/manajer/impor', [ImporController::class, 'proses'])->name('manajer.impor.proses'); // Memproses impor bahan, menu, dan resep

    // Pencatatan Stok Masuk
    Route::get('/manajer/index', [StokController::class, 'index'])->name('manajer.stok.index'); // Daftar stok masuk & form pembelian
    Route::post('/manajer/index', [StokController::class, 'store'])->name('manajer.stok.store'); // Simpan pencatatan stok masuk


    // Rute untuk Peran Kasir
    Route::get('/kasir/dashboard', [DashboardController::class, 'kasir'])->name('kasir.dashboard'); // Dashboard ringkasan kasir

    // Kelola Transaksi Pesanan
    Route::get('/kasir/pesanan', [PesananController::class, 'index'])->name('kasir.pesanan.index'); // Riwayat dan daftar pesanan kasir
    Route::get('/kasir/pesanan/buat', [PesananController::class, 'create'])->name('kasir.pesanan.create'); // Form buat transaksi pesanan
    Route::post('/kasir/pesanan', [PesananController::class, 'store'])->name('kasir.pesanan.store'); // Simpan transaksi pesanan & potong stok
    Route::get('/kasir/pesanan/{id}/struk', [PesananController::class, 'struk'])->name('kasir.pesanan.struk'); // Cetak dan tampilkan struk pesanan
    Route::patch('/kasir/pesanan/{id}/status', [PesananController::class, 'updateStatus'])->name('kasir.pesanan.status'); // Update status pesanan / batalkan pesanan

    // Menu untuk Kasir
    Route::get('/kasir/menu', [MenuController::class, 'kasirIndex'])->name('kasir.menu.index'); // Daftar menu kasir tanpa HPP/resep


// Pengaturan Akun & Ganti Password Mandiri Staf
Route::middleware('auth')->group(function () {
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index'); // Form profil & ganti password
    Route::put('/pengaturan/password', [PengaturanController::class, 'updatePassword'])->name('pengaturan.password'); // Proses ganti password
});


