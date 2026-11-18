<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Bahan;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function manajer()
    {
        // Kartu ringkasan
        $totalMenu = Menu::count();
        $totalBahan = Bahan::count();

        $penjualanHariIni = Pesanan::whereDate('dibuatpada', today())
            ->where('status', '!=', 'dibatalkan')
            ->sum('total');

        // Stok bahan menipis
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

        $totalPesanan = (clone $pesananHariIni)->count();

        $totalPenjualan = (clone $pesananHariIni)
            ->where('status', '!=', 'dibatalkan')
            ->sum('total');

        $pesananDibatalkan = (clone $pesananHariIni)
            ->where('status', 'dibatalkan')
            ->count();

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