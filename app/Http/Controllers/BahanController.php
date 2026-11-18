<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\Bahan;

class BahanController extends Controller
{
    public function index()
    {
        $bahan = Bahan::all();
        return view('manajer.bahan.index', compact('bahan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'satuan_dasar' => 'required|in:g,ml,pcs',
            'stok' => 'required|numeric|min:0',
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
            $response = Http::withHeaders([
                'X-API-Key' => env('SUPPLIER_API_KEY')
            ])->timeout(5)->get(env('SUPPLIER_URL'));

            if (!$response->successful()) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['nama' => 'Gagal mengambil harga dari supplier. Silakan coba lagi.']);
            }

            $result = $response->json();
            $dataBahan = $result['data'] ?? [];
            $bahanSupplier = null;

            foreach ($dataBahan as $item) {
                $namaSupplier = Str::lower(trim(preg_replace('/\s+/', ' ', $item['nama'] ?? '')));

                if ($namaSupplier === $nama_normal) {
                    $bahanSupplier = $item;
                    break;
                }
            }

            if (!$bahanSupplier || !isset($bahanSupplier['harga_per_satuan']) || !is_numeric($bahanSupplier['harga_per_satuan'])) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['nama' => 'Bahan tidak ditemukan di data supplier atau harga belum tersedia.']);
            }

            Bahan::create([
                'nama' => $nama,
                'nama_normal' => $nama_normal,
                'satuan_dasar' => $request->input('satuan_dasar'),
                'stok' => $request->input('stok'),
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

        $request->validate([
            'nama' => 'required|string|max:255',
            'satuan_dasar' => 'required|in:g,ml,pcs',
            'stok' => 'required|numeric|min:0',
        ]);

        $nama = trim(preg_replace('/\s+/', ' ', $request->input('nama')));
        $nama_normal = Str::lower($nama);

        if($bahan->nama_normal !== $nama_normal) {
            $bahan_lama = Bahan::where('nama_normal', $nama_normal)->first();
            if ($bahan_lama) {
               return redirect()->back()
                    ->withErrors(['nama' => 'Nama bahan sudah ada. Silakan gunakan nama lain.'])
                    ->with('edit_id', $id)
                    ->withInput();
            }
        }   

        $bahan->update([
            'nama' => $nama,
            'nama_normal' => $nama_normal,
            'satuan_dasar' => $request->input('satuan_dasar'),
            'stok' => $request->input('stok'),
        ]);

        return redirect()->route('manajer.bahan.index')->with('success', 'Bahan berhasil diperbarui.');
    }

        public function sinkronisasiSupplier()
        {
            $url = env('SUPPLIER_URL');
            $apiKey = env('SUPPLIER_API_KEY');

            try {
                $response = Http::withHeaders([
                    'X-API-Key' => $apiKey
                ])->timeout(5)->get($url);

                if ($response->successful()) {
                    $result = $response->json();
                    $dataBahan = $result['data'] ?? [];
                    $tanggalPembaruan = $result['diperbarui'] ?? date('Y-m-d');

                    foreach ($dataBahan as $item) {
                        $namaBahanSupplier = strtolower(trim($item['nama']));
                        
                        DB::table('bahan')
                            ->where('nama_normal', $namaBahanSupplier)
                            ->update([
                                'harga_per_satuan' => $item['harga_per_satuan'],
                                'tanggal_harga' => $tanggalPembaruan
                            ]);
                    }

                    return back()->with('success', 'Harga bahan berhasil disinkronkan dari supplier!');
                } else {
                    return back()->with('warning', 'Layanan supplier menolak akses (API Key salah) atau error. Sistem menggunakan harga terakhir yang tersimpan.');
                }
            } catch (\Exception $e) {
                return back()->with('warning', 'Gagal terhubung ke layanan supplier. Sistem tetap menggunakan harga terakhir yang tersimpan.');
            }
        }
}