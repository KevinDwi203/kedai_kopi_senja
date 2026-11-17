<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Filter Periode Tanggal (Default: Awal bulan ini sampai hari ini)
        $dariTanggal = $request->input('dari_tanggal', date('Y-m-01'));
        $sampaiTanggal = $request->input('sampai_tanggal', date('Y-m-d'));

        // 1. Laporan Penjualan per Menu per Periode (Sesuai ERD: item_pesanan & pesanan)
        $laporanPenjualan = DB::table('item_pesanan')
            ->join('pesanan', 'item_pesanan.pesanan_id', '=', 'pesanan.id')
            ->join('menu', 'item_pesanan.menu_id', '=', 'menu.id')
            ->where('pesanan.status', 'selesai')
            ->whereDate('pesanan.dibuatpada', '>=', $dariTanggal)
            ->whereDate('pesanan.dibuatpada', '<=', $sampaiTanggal)
            ->select(
                'menu.nama as nama_menu',
                DB::raw('SUM(item_pesanan.jumlah) as total_terjual'),
                DB::raw('SUM(item_pesanan.jumlah * item_pesanan.harga_satuan) as total_pendapatan')
            )
            ->groupBy('menu.id', 'menu.nama')
            ->orderByDesc('total_terjual')
            ->get();

        // 2. Daftar Bahan Menipis (Sesuai ERD: stok <= batas_minimum)
        $bahanMenipis = DB::table('bahan')
            ->whereColumn('stok', '<=', 'batas_minimum')
            ->orderBy('nama')
            ->get();

        // 3. HPP dan Margin per Menu (Sesuai ERD: resep.takaran * bahan.harga_per_satuan)
        $menus = DB::table('menu')->orderBy('nama')->get();
        $resepPerMenu = DB::table('resep')
            ->join('bahan', 'resep.bahan_id', '=', 'bahan.id')
            ->select(
                'resep.menu_id',
                'resep.takaran',
                'bahan.harga_per_satuan'
            )
            ->get()
            ->groupBy('menu_id');

        $menuMargins = $menus->map(function ($menu) use ($resepPerMenu) {
            $komposisi = $resepPerMenu->get($menu->id, collect());
            $hpp = $komposisi->sum(function ($item) {
                return $item->takaran * ($item->harga_per_satuan ?? 0);
            });

            return [
                'nama_menu' => $menu->nama,
                'kategori' => $menu->kategori,
                'harga_jual' => $menu->harga_jual,
                'hpp' => $hpp,
                'margin' => $menu->harga_jual - $hpp,
            ];
        });

        return view('manajer.laporan.index', compact(
            'laporanPenjualan',
            'bahanMenipis',
            'menuMargins',
            'dariTanggal',
            'sampaiTanggal'
        ));
    }
}