<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Menu;

class MenuController extends Controller
{
    // Menampilkan daftar menu untuk manajer
    public function index()
    {
        // Mengambil seluruh data menu beserta relasi resep dan bahan bakunya
        $menu = Menu::with('resep.bahan')->get();

        // Menghitung HPP (Harga Pokok Penjualan) per menu: takaran resep x harga bahan per satuan
        foreach ($menu as $m){
            $hpp = 0;
            foreach($m->resep as $r){
                if($r->bahan){
                    $hpp += $r->takaran * $r->bahan->harga_per_satuan;
                }
            }
            $m->hpp_calculated = $hpp;
        }
        return view('manajer.menu.index', compact('menu'));
    }

    // Menampilkan daftar menu untuk Kasir
    public function kasirIndex(Request $request)
    {
        // Query menu beserta relasi resep dan bahan untuk cek ketersediaan stok
        $query = Menu::with('resep.bahan');

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Urutkan menu berdasarkan nama secara alfabetis
        $menu = $query->orderBy('nama')->get();

        // Penentuan otomatis status menu bisa dipesan / habis
        foreach ($menu as $m) {
            $m->bisa_dipesan = $m->status === 'tersedia'
                && $m->resep->isNotEmpty()
                && $m->resep->every(function ($resep) {
                    return $resep->bahan
                        && $resep->bahan->stok >= $resep->takaran;
                });
        }
        return view('kasir.menu.index', compact('menu'));
    }

    // Menyimpan data menu baru oleh Manajer
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:makanan,minuman',
            'harga_jual' => 'required|numeric|min:0',
        ]);

        $nama = trim(preg_replace('/\s+/', ' ', $request->input('nama')));

        // Validasi nama menu tidak boleh ganda 
        $menu_lama = Menu::whereRaw('LOWER(nama) = ?', [$nama])->exists();

        if ($menu_lama) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['nama' => 'Nama menu sudah ada di daftar. Silakan gunakan nama lain.']);
        }

        // Simpan data menu baru ke database
        Menu::create([
            'nama' => $nama,
            'kategori' => $request->input('kategori'),
            'harga_jual' => $request->input('harga_jual'),
            'status' => 'tersedia',
        ]);

        return redirect()->route('manajer.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    // Memperbarui data menu
    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:kopi,non-kopi,makanan',
            'harga_jual' => 'required|numeric|min:0',
        ]);

        // Normalisasi nama menu
        $nama = trim(preg_replace('/\s+/', ' ', $request->input('nama')));
        $nama_normal = Str::lower($nama);

        // Cek duplikasi nama dengan menu lain
        $duplikat = Menu::whereRaw('LOWER(nama) = ?', [$nama_normal])
                        ->where('id', '!=', $id)
                        ->exists();

        if ($duplikat) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['nama' => 'Nama menu sudah ada. Silakan gunakan nama lain.'])
                ->with('edit_id', $id); 
        }

        // Simpan pembaruan menu ke database
        $menu->update([
            'nama' => $nama,
            'kategori' => $request->input('kategori'),
            'harga_jual' => $request->input('harga_jual'),
        ]);

        return redirect()->route('manajer.menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    // Mengubah status aktif / nonaktif menu oleh Manajer
    public function status($id)
    {
        $menu = Menu::findOrFail($id);
        
        $status = ($menu->status === 'tersedia') ? 'tidak tersedia' : 'tersedia';
        $menu->update(['status' => $status]);
        return redirect()->route('manajer.menu.index')->with('success', 'Status menu berhasil diperbarui.');
    }
}