<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::redirect('/', '/login');

//menampilkan form login
Route::get('/login',[AuthController::class, 'showLoginForm'])->name('login');
//memproses login
Route::post('/login',[AuthController::class, 'login'])->name('login.process');
//memproses logout untuk yang sudah login
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');


// mengelompokkan route yang hanya bisa di akses oleh user dengan role "manajer"
Route::middleware(['auth', 'role:manajer'])->group(function () {
    //menampilkan dashboard manajer
    Route::get('/manajer/dashboard', function () {
        return view('manajer.dashboard');
    })->name('manajer.dashboard');
});
// mengelompokkan route yang hanya bisa di akses oleh user dengan role "kasir"
Route::middleware(['auth', 'role:kasir'])->group(function () {
    //menampilkan dashboard kasir
    Route::get('/kasir/dashboard', function () {
        return view('kasir.dashboard');
    })->name('kasir.dashboard');
});

