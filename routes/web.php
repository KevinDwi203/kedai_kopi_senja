<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahanController;
use App\Http\Controllers\MenuController;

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

    //bahan
    Route::get('/manajer/bahan', function(){
        return view('manajer.bahan.index');
    })->name('manajer.bahan.index');
    Route::get('/manajer/bahan', [BahanController::class, 'index'])->name('manajer.bahan.index');
    Route::post('/manajer/bahan', [BahanController::class, 'store'])->name('manajer.bahan.store');
    Route::put('/manajer/bahan/{id}', [BahanController::class, 'update'])->name('manajer.bahan.update');

    //menu
    Route::get('/manajer/menu', function(){
        return view('manajer.menu.index');
    })->name('manajer.menu.index');
    Route::get('/manajer/menu',[MenuController::class, 'index'])->name('manajer.menu.index');
    Route::post('/manajer/menu',[MenuController::class, 'store'])->name('manajer.menu.store');
    Route::put('/manajer/menu/{id}', [MenuController::class, 'update'])->name('manajer.menu.update');
    Route::patch('/manajer/menu/{id}/status', [MenuController::class, 'status'])->name('manajer.menu.status');


    //resep
    Route::get('/manajer/resep', function(){
        return view('manajer.resep.index');
    })->name('manajer.resep.index');

    //laporan
    Route::get('/manajer/laporan', function(){
        return view('manajer.laporan.index');
    })->name('manajer.laporan.index');
});
// mengelompokkan route kasir
Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir/dashboard', function () {
        return view('kasir.dashboard');
    })->name('kasir.dashboard');
});


