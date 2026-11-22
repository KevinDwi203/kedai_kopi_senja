<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class BahanController extends Controller
{
    public function index()
    {
        $bahan = Bahan::all();

        return view('manajer.bahan.index', compact('bahan'));
    }

    public function store(Request $request)
    {
        // Validasi input data bahan baru
        $request->validate([
            'nama' => 'required|string|max:255',
            'satuan_dasar' => 'required|in:g,ml,pcs',
            'stok' => 'required|numeric|min:0',
            'batas_minimum' => 'nullable|numeric|min:0',
        ]);

        $nama = trim(preg_replace('/\s+/', ' ', $request->input('nama')));
        $nama_normal = Str::lower($nama);

        $bahan_lama = Bahan::where('nama_normal', $nama_normal)->exists();
        if ($bahan_lama) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['nama' => 'Nama bahan sudah ada di daftar. Silakan gunakan nama lain.']);
        }

        try {
            // Mengambil data harga bahan terbaru dari API Supplier
            $response = Http::withHeaders([
                'X-API-Key' => env('SUPPLIER_API_KEY'),
            ])->timeout(5)->get(env('SUPPLIER_URL'));

            // Validasi apakah respon dari supplier berhasil
            if (! $response->successful()) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['nama' => 'Gagal mengambil harga dari supplier. Silakan coba lagi.']);
            }

            // Parsing data JSON respon supplier
            $result = $response->json();
            $dataBahan = $result['data'] ?? [];
            $bahanSupplier = null;

            // Mencari bahan yang cocok berdasarkan nama normal di data supplier
            foreach ($dataBahan as $item) {
                $namaSupplier = Str::lower(trim(preg_replace('/\s+/', ' ', $item['nama'] ?? '')));
                if ($namaSupplier === $nama_normal) {
                    $bahanSupplier = $item;
                    break;
                }
            }

            // Validasi ketersediaan data harga bahan pada supplier
            if (! $bahanSupplier || ! isset($bahanSupplier['harga_per_satuan']) || ! is_numeric($bahanSupplier['harga_per_satuan'])) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['nama' => 'Bahan tidak ditemukan di data supplier atau harga belum tersedia.']);
            }

            // Menyimpan bahan baru ke database
            Bahan::create([
                'nama' => $nama,
                'nama_normal' => $nama_normal,
                'satuan_dasar' => $request->input('satuan_dasar'),
                'stok' => $request->input('stok'),
                'batas_minimum' => $request->input('batas_minimum', 0) ?? 0,
                'harga_per_satuan' => $bahanSupplier['harga_per_satuan'],
                'tanggal_harga' => $result['diperbarui'] ?? date('Y-m-d'),
            ]);

            return redirect()->route('manajer.bahan.index')
                ->with('success', 'Bahan berhasil ditambahkan.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['nama' => 'Tidak dapat terhubung ke supplier. Silakan coba lagi.']);
        }
    }

    public function update(Request $request, $id)
    {
        $bahan = Bahan::findOrFail($id);

        // Validasi input data perubahan bahan
        $request->validate([
            'nama' => 'required|string|max:255',
            'satuan_dasar' => 'required|in:g,ml,pcs',
            'stok' => 'required|numeric|min:0',
            'batas_minimum' => 'required|numeric|min:0',
        ]);

        $nama = trim(preg_replace('/\s+/', ' ', $request->input('nama')));
        $nama_normal = Str::lower($nama);

        if ($bahan->nama_normal !== $nama_normal) {
            $bahan_lama = Bahan::where('nama_normal', $nama_normal)->first();
            if ($bahan_lama) {
                return redirect()->back()
                    ->withErrors(['nama' => 'Nama bahan sudah ada. Silakan gunakan nama lain.'])
                    ->with('edit_id', $id)
                    ->withInput();
            }
        }

        // Update data bahan
        $bahan->update([
            'nama' => $nama,
            'nama_normal' => $nama_normal,
            'satuan_dasar' => $request->input('satuan_dasar'),
            'stok' => $request->input('stok'),
            'batas_minimum' => $request->input('batas_minimum'),
        ]);

        return redirect()->route('manajer.bahan.index')->with('success', 'Bahan berhasil diperbarui.');
    }

    
    public function sinkronisasiSupplier()
    {
        try {
            // Memanggil API Supplier dengan header autentikasi X-API-Key
            $response = Http::withHeaders([
                'X-API-Key' => env('SUPPLIER_API_KEY'),
            ])->timeout(5)->get(env('SUPPLIER_URL'));

            // Fallback: Jika API Key salah atau akses ditolak (401/403), tetap gunakan harga terakhir
            if ($response->status() === 401 || $response->status() === 403) {
                return back()->with('warning', 'API Key supplier salah atau akses ditolak. Harga terakhir tetap digunakan.');
            }

            // Fallback: Jika respon server supplier error, tetap gunakan harga terakhir
            if (! $response->successful()) {
                return back()->with('warning', 'Supplier mengalami error. Harga terakhir tetap digunakan.');
            }

            // Parsing hasil respon JSON
            $result = $response->json();

            // Validasi struktur data supplier
            if (! isset($result['data']) || ! is_array($result['data'])) {
                return back()->with('warning', 'Data supplier tidak valid. Harga terakhir tetap digunakan.');
            }

            $dataBahan = $result['data'];
            $tanggalPembaruan = $result['diperbarui'] ?? date('Y-m-d');

            // Validasi integritas harga pada setiap item bahan
            foreach ($dataBahan as $item) {
                if (
                    ! isset($item['nama'], $item['harga_per_satuan']) ||
                    ! is_numeric($item['harga_per_satuan']) ||
                    $item['harga_per_satuan'] < 0
                ) {
                    return back()->with('warning', 'Data harga supplier tidak valid. Harga terakhir tetap digunakan.');
                }
            }

            // Memperbarui harga bahan dan tanggal pembaruan dalam database transaction
            DB::transaction(function () use ($dataBahan, $tanggalPembaruan) {
                foreach ($dataBahan as $item) {
                    $namaBahanSupplier = strtolower(trim($item['nama']));

                    DB::table('bahan')
                        ->where('nama_normal', $namaBahanSupplier)
                        ->update([
                            'harga_per_satuan' => $item['harga_per_satuan'],
                            'tanggal_harga' => $tanggalPembaruan,
                        ]);
                }
            });

            return back()->with('success', 'Harga bahan berhasil disinkronkan dari supplier!');

        } catch (\Exception $e) {
            // Fallback: Jika koneksi gagal/mati, sistem tetap berjalan menggunakan harga terakhir
            return back()->with('warning', 'Supplier tidak dapat dihubungi. Harga terakhir tetap digunakan.');
        }
    }
}
