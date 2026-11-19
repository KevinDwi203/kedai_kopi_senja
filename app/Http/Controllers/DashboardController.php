<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Bahan;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function manajer()
    {
        // Menghitung total menu dan bahan baku
        $totalMenu = Menu::count();
        $totalBahan = Bahan::count();

        // Menghitung omset penjualan hari ini
        $penjualanHariIni = Pesanan::whereDate('dibuatpada', today())
            ->where('status', '!=', 'dibatalkan')
            ->sum('total');

        // Menampilkan 5 bahan yang stoknya menipis
        $bahanMenipis = Bahan::whereColumn('stok', '<=', 'batas_minimum')
            ->orderBy('stok')
            ->take(5)
            ->get();


        return view('manajer.dashboard', compact(
            'totalMenu',
            'totalBahan',
            'penjualanHariIni',
            'bahanMenipis',
        ));
    }

    public function kasir()
    {
        $pesananHariIni = Pesanan::whereDate('dibuatpada', today());

        // Menghitung jumlah total pesanan hari ini
        $totalPesanan = (clone $pesananHariIni)->count();

        // Menghitung total pendapatan hari ini
        $totalPenjualan = (clone $pesananHariIni)
            ->where('status', '!=', 'dibatalkan')
            ->sum('total');

        // Menghitung jumlah pesanan yang dibatalkan hari ini
        $pesananDibatalkan = (clone $pesananHariIni)
            ->where('status', 'dibatalkan')
            ->count();

        // Mengambil 5 pesanan terbaru yang dibuat
        $pesananTerbaru = Pesanan::orderByDesc('dibuatpada')
            ->take(5)
            ->get();

        return view('kasir.dashboard', compact(
            'totalPesanan',
            'totalPenjualan',
            'pesananDibatalkan',
            'pesananTerbaru'
        ));
    }
}