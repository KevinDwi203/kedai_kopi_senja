<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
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

        $bahan_lama = Bahan::where('nama_normal', $nama_normal)->first();
        if ($bahan_lama) {
            $bahan_lama->update([
                'stok' => $bahan_lama->stok + $request->input('stok'),
            ]);
            return redirect()->route('manajer.bahan.index')->with('success', 'Stok bahan berhasil diperbarui.');
        }

        Bahan::create([
            'nama' => $nama,
            'nama_normal' => $nama_normal,
            'satuan_dasar' => $request->input('satuan_dasar'),
            'stok' => $request->input('stok'),
        ]);
        return redirect()->route('manajer.bahan.index')->with('success', 'Bahan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $bahan = Bahan::findOrFail($id);

        $validated = $request->validate([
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
}
