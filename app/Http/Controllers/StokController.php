<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StokController extends Controller
{
    // Menampilkan halaman stok
    public function index()
    {
        // Mengambil daftar seluruh bahan baku untuk pilihan form stok masuk
        $bahan = DB::table('bahan')->orderBy('nama')->get();

        // Mengambil riwayat stok masuk (pembelian bahan)
        $pembelian = DB::table('pembelian_bahan')
            ->join('bahan', 'pembelian_bahan.bahan_id', '=', 'bahan.id')
            ->join('users', 'pembelian_bahan.user_id', '=', 'users.id')
            ->select(
                'pembelian_bahan.*',
                'bahan.nama as nama_bahan',
                'bahan.satuan_dasar',
                'users.nama as nama_user'
            )
            ->orderByDesc('pembelian_bahan.tanggal')
            ->orderByDesc('pembelian_bahan.id')
            ->get();
        
        return view('manajer.stok.index', compact('bahan', 'pembelian'));
    }

    // Menyimpan pencatatan stok masuk dan menambah stok bahan
    public function store(Request $request)
    {
        // Validasi form pencatatan stok masuk
        $request->validate([
            'tanggal' => 'required|date',
            'bahan_id' => 'required|exists:bahan,id',
            'jumlah' => 'required|numeric|gt:0',
        ], [
            'tanggal.required' => 'Tanggal stok masuk wajib diisi.',
            'bahan_id.required' => 'Bahan wajib dipilih.',
            'bahan_id.exists' => 'Bahan yang dipilih tidak ditemukan.',
            'jumlah.required' => 'Jumlah stok wajib diisi.',
            'jumlah.numeric' => 'Jumlah stok harus berupa angka.',
            'jumlah.gt' => 'Jumlah stok harus lebih dari 0.',
        ]);

        //simpan riwayat pembelian dan tambah stok bahan
        DB::transaction(function () use ($request) {
            // Mencatat log pembelian bahan ke tabel pembelian_bahan
            DB::table('pembelian_bahan')->insert([
                'bahan_id' => $request->bahan_id,
                'user_id' => Auth::id(),
                'tanggal' => $request->tanggal,
                'jumlah' => $request->jumlah,
            ]);

            // Menambahkan jumlah stok pada tabel bahan (stok bertambah)
            DB::table('bahan')
                ->where('id', $request->bahan_id)
                ->increment('stok', $request->jumlah);
        });

        return redirect()
            ->route('manajer.stok.index')
            ->with('success', 'Stok bahan berhasil ditambahkan');
    }
}
