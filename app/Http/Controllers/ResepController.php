<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\MessageBag;

class ResepController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil seluruh menu yang ada untuk pilihan resep
        $menu = DB::table('menu')
            ->orderBy('nama')
            ->get();

        // Mengambil seluruh bahan baku yang ada
        $bahan = DB::table('bahan')
            ->orderBy('nama')
            ->get();

        // Mengambil seluruh data resep yang berelasi dengan menu dan bahan
        $resep = DB::table('resep')
            ->join('menu', 'resep.menu_id', '=', 'menu.id')
            ->join('bahan', 'resep.bahan_id', '=', 'bahan.id')
            ->select(
                'resep.menu_id',
                'menu.nama as nama_menu',
                'resep.bahan_id',
                'bahan.nama as nama_bahan',
                'resep.takaran',
                'bahan.satuan_dasar'
            )
            ->orderBy('menu.nama')
            ->orderBy('bahan.nama')
            ->get()
            ->groupBy('menu_id');

        // Memfilter menu yang belum memiliki resep sama sekali
        $menuTanpaResep = $menu->filter(function ($item) use ($resep) {
            return !$resep->has($item->id);
        });

        $editMenu = null;
        $formRows = [];

        if ($request->filled('edit')) {
            $editMenu = $menu->firstWhere('id', $request->edit);

            if ($editMenu) {
                $formRows = DB::table('resep')
                    ->where('menu_id', $editMenu->id)
                    ->get()
                    ->map(function ($item) {
                        return [
                            'bahan_id' => $item->bahan_id,
                            'takaran' => $item->takaran,
                        ];
                    })
                    ->toArray();
            }
        }

        // Penanda apakah modal/form resep ditampilkan
        $formTampil = $request->query('aksi') === 'tambah' || $editMenu !== null;

        // Memastikan baris isian form minimal tersedia 5 baris
        if (count($formRows) < 5) {
            $formRows = array_pad($formRows, 5, [
                'bahan_id' => '',
                'takaran' => '',
            ]);
        }

        return view('manajer.resep.index', compact(
            'menu',
            'bahan',
            'resep',
            'menuTanpaResep',
            'editMenu',
            'formRows',
            'formTampil'
        ));
    }

    // Menyimpan resep baru (multi bahan dan takaran) untuk menu tertentu
    public function store(Request $request)
    {
        // Validasi input form resep
        $validated = $request->validate([
            'menu_id' => 'required|exists:menu,id',
            'bahan_id' => 'required|array',
            'bahan_id.*' => 'nullable|exists:bahan,id',
            'takaran' => 'required|array',
            'takaran.*' => 'nullable|numeric|gt:0',
        ]);

        // Cek apakah menu sudah memiliki resep sebelumnya
        if (DB::table('resep')->where('menu_id', $validated['menu_id'])->exists()) {
            return back()
                ->withErrors(['menu_id' => 'Menu tersebut sudah memiliki resep.'])
                ->withInput();
        }

        // Parsing dan validasi komposisi bahan yang diinputkan
        $komposisi = $this->ambilKomposisi($validated);

        if ($komposisi instanceof MessageBag) {
            return back()->withErrors($komposisi)->withInput();
        }

        // Menyimpan komposisi resep ke database secara atomik
        DB::transaction(function () use ($validated, $komposisi) {
            foreach ($komposisi as $item) {
                DB::table('resep')->insert([
                    'menu_id' => $validated['menu_id'],
                    'bahan_id' => $item['bahan_id'],
                    'takaran' => $item['takaran'],
                ]);
            }
        });

        return redirect()
            ->route('manajer.resep.index')
            ->with('success', 'Resep berhasil ditambahkan.');
    }

    // Memperbarui komposisi resep suatu menu
    public function update(Request $request, $menuId)
    {
        // Validasi input data resep yang diedit
        $validated = $request->validate([
            'bahan_id' => 'required|array',
            'bahan_id.*' => 'nullable|exists:bahan,id',
            'takaran' => 'required|array',
            'takaran.*' => 'nullable|numeric|gt:0',
        ]);

        // Pastikan menu ada
        if (!DB::table('menu')->where('id', $menuId)->exists()) {
            abort(404);
        }

        // Pastikan resep menu sudah pernah ada sebelumnya
        if (!DB::table('resep')->where('menu_id', $menuId)->exists()) {
            abort(404);
        }

        // Parsing dan validasi komposisi bahan yang diedit
        $komposisi = $this->ambilKomposisi($validated);

        if ($komposisi instanceof MessageBag) {
            return back()->withErrors($komposisi)->withInput();
        }

        // Menghapus komposisi lama dan menyisipkan komposisi baru secara atomik
        DB::transaction(function () use ($menuId, $komposisi) {
            DB::table('resep')
                ->where('menu_id', $menuId)
                ->delete();

            foreach ($komposisi as $item) {
                DB::table('resep')->insert([
                    'menu_id' => $menuId,
                    'bahan_id' => $item['bahan_id'],
                    'takaran' => $item['takaran'],
                ]);
            }
        });

        return redirect()
            ->route('manajer.resep.index')
            ->with('success', 'Resep berhasil diperbarui.');
    }

    // Mengambil dan memvalidasi komposisi bahan dari input array form
    private function ambilKomposisi(array $validated)
    {
        $komposisi = [];
        $bahanTerpilih = [];

        // Looping setiap baris input bahan dan takaran
        foreach ($validated['bahan_id'] as $index => $bahanId) {
            $takaran = $validated['takaran'][$index] ?? null;

            // Lewati baris yang kosong keduanya
            if (blank($bahanId) && blank($takaran)) {
                continue;
            }

            // Validasi jika hanya bahan atau hanya takaran yang diisi
            if (blank($bahanId) || blank($takaran)) {
                return new MessageBag([
                    'komposisi' => 'Setiap bahan yang dipilih harus memiliki takaran.',
                ]);
            }

            // Validasi bahan tidak boleh dipilih lebih dari sekali dalam satu resep
            if (in_array($bahanId, $bahanTerpilih)) {
                return new MessageBag([
                    'komposisi' => 'Bahan yang sama tidak boleh dipilih lebih dari satu kali.',
                ]);
            }

            $bahanTerpilih[] = $bahanId;

            $komposisi[] = [
                'bahan_id' => $bahanId,
                'takaran' => $takaran,
            ];
        }

        // Validasi minimal ada satu bahan dalam resep
        if (count($komposisi) < 1) {
            return new MessageBag([
                'komposisi' => 'Resep minimal harus memiliki satu bahan.',
            ]);
        }

        return $komposisi;
    }
}