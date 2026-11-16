<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahanController;

Route::redirect('/', '/login');

//menampilkan form login
Route::get('/login',[AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login',[AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');


// mengelompokkan route manajer
Route::middleware(['auth', 'role:manajer'])->group(function () {
    Route::get('/manajer/dashboard', function () {
        return view('manajer.dashboard');
    })->name('manajer.dashboard');
    Route::get('/manajer/bahan', function(){
        return view('manajer.bahan.index');
    })->name('manajer.bahan.index');

    Route::get('/manajer/bahan', [BahanController::class, 'index'])->name('manajer.bahan.index');
    Route::post('/manajer/bahan', [BahanController::class, 'store'])->name('manajer.bahan.store');
    Route::put('/manajer/bahan/{id}', [BahanController::class, 'update'])->name('manajer.bahan.update');
});
// mengelompokkan route kasir
Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir/dashboard', function () {
        return view('kasir.dashboard');
    })->name('kasir.dashboard');
});

