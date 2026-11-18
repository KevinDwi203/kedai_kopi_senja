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
        // Pesanan hari ini
        $pesananHariIni = Pesanan::whereDate('dibuatpada', today());

        $totalPesanan = (clone $pesananHariIni)->count();

        $pesananBaru = (clone $pesananHariIni)
            ->where('status', 'baru')
            ->count();

        $pesananDiproses = (clone $pesananHariIni)
            ->where('status', 'diproses')
            ->count();

        $pesananSelesai = (clone $pesananHariIni)
            ->where('status', 'selesai')
            ->count();

        // Lima pesanan terbaru
        $pesananTerbaru = Pesanan::with('user')
            ->orderByDesc('dibuatpada')
            ->take(5)
            ->get();

        return view('kasir.dashboard', compact(
            'totalPesanan',
            'pesananBaru',
            'pesananDiproses',
            'pesananSelesai',
            'pesananTerbaru'
        ));
    }
}