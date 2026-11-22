<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        // Query pesanan beserta relasi kasir pembuat dan hitungan item menu
        $query = Pesanan::with('user')
            ->withCount('itemPesanan');

        // Filter pencarian berdasarkan kode transaksi
        if ($request->filled('search')) {
            $search = preg_replace('/^KS-/i', '', $request->search);

            if (is_numeric($search)) {
                $query->where('id', $search);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('dibuatpada', $request->tanggal);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pesanan = $query
            ->orderByDesc('dibuatpada')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $daftarStatus = Pesanan::select('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');

        return view('kasir.pesanan.index', compact(
            'pesanan',
            'daftarStatus'
        ));
    }

    public function create()
    {
        $menu = Menu::with('resep.bahan')
            ->orderBy('nama')
            ->get();

        // Pengecekan otomatis ketersediaan menu
        foreach ($menu as $item) {
            $item->bisa_dipesan = $item->status === 'tersedia'
                && $item->resep->isNotEmpty()
                && $item->resep->every(function ($resep) {
                    return $resep->bahan
                        && $resep->bahan->stok >= $resep->takaran;
                });
        }

        $mejaTerisi = Pesanan::whereIn('status', ['baru', 'diproses'])
            ->pluck('nomor_meja')
            ->unique()
            ->toArray();

        return view('kasir.pesanan.create', compact('menu', 'mejaTerisi'));
    }

    // Memproses pesanan baru
    public function store(Request $request)
    {
        $request->validate([
            'nomor_meja' => 'required|integer|between:1,10',
            'metode_bayar' => 'required|in:tunai,qris',
            'items' => 'required|array',
            'items.*' => 'required|integer|min:0',
        ], [
            'nomor_meja.required' => 'Nomor meja wajib diisi.',
            'nomor_meja.integer' => 'Nomor meja harus berupa angka.',
            'nomor_meja.min' => 'Nomor meja minimal 1.',
            'nomor_meja.between' => 'Nomor meja hanya tersedia dari 1 sampai 10.',
            'metode_bayar.required' => 'Metode pembayaran wajib dipilih.',
            'metode_bayar.in' => 'Metode pembayaran tidak valid.',
            'items.required' => 'Pilih minimal satu menu.',
            'items.*.integer' => 'Jumlah menu harus berupa angka.',
            'items.*.min' => 'Jumlah menu tidak boleh negatif.',
        ]);

        $mejaSedangDigunakan = Pesanan::where('nomor_meja', $request->nomor_meja)
            ->whereIn('status', ['baru', 'diproses'])
            ->exists();

        if ($mejaSedangDigunakan) {
            throw ValidationException::withMessages([
                'nomor_meja' => "Meja {$request->nomor_meja} sedang digunakan oleh pesanan lain yang belum selesai.",
            ]);
        }

        // Menyaring hanya menu yang jumlah porsinya lebih dari 0
        $itemsDipilih = collect($request->items)
            ->filter(fn ($jumlah) => $jumlah > 0);

        if ($itemsDipilih->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Pilih minimal satu menu dengan jumlah lebih dari 0.',
            ]);
        }

        // Eksekusi transaksi database untuk menjamin integritas data dan stok
        $pesanan = DB::transaction(function () use ($request, $itemsDipilih) {
            $menu = Menu::with('resep.bahan')
                ->whereIn('id', $itemsDipilih->keys())
                ->get()
                ->keyBy('id');

            // Validasi keberadaan seluruh menu yang dipilih
            if ($menu->count() !== $itemsDipilih->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Ada menu yang tidak ditemukan.',
                ]);
            }

            $kebutuhanBahan = [];
            $subtotal = 0;

            // Perhitungan kebutuhan bahan gabungan antar seluruh menu dalam pesanan
            foreach ($itemsDipilih as $menuId => $jumlah) {
                $itemMenu = $menu->get($menuId);

                // Menu yang tidak aktif tidak dapat dipesan
                if ($itemMenu->status !== 'tersedia') {
                    throw ValidationException::withMessages([
                        'items' => "Menu {$itemMenu->nama} sedang tidak tersedia.",
                    ]);
                }

                // Menu tanpa resep tidak dapat dipesan
                if ($itemMenu->resep->isEmpty()) {
                    throw ValidationException::withMessages([
                        'items' => "Resep menu {$itemMenu->nama} belum tersedia.",
                    ]);
                }

                // Menghitung total kebutuhan setiap bahan: takaran x porsi pesanan
                foreach ($itemMenu->resep as $resep) {
                    if (! $resep->bahan) {
                        throw ValidationException::withMessages([
                            'items' => "Data bahan untuk menu {$itemMenu->nama} tidak lengkap.",
                        ]);
                    }

                    $bahanId = $resep->bahan_id;
                    $kebutuhan = $resep->takaran * $jumlah;

                    // Mengakumulasikan kebutuhan jika bahan yang sama digunakan di beberapa menu
                    $kebutuhanBahan[$bahanId] =
                        ($kebutuhanBahan[$bahanId] ?? 0) + $kebutuhan;
                }

                // Akumulasi harga jual subtotal pesanan
                $subtotal += $itemMenu->harga_jual * $jumlah;
            }

            // Kunci baris data bahan di database
            $stokBahan = DB::table('bahan')
                ->whereIn('id', array_keys($kebutuhanBahan))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Validasi kecukupan stok: jika stok kurang, pesanan ditolak
            foreach ($kebutuhanBahan as $bahanId => $kebutuhan) {
                $bahan = $stokBahan->get($bahanId);

                if (! $bahan || $bahan->stok < $kebutuhan) {
                    $namaBahan = $bahan->nama ?? 'Bahan tidak ditemukan';
                    $stokTersedia = $bahan->stok ?? 0;
                    $kekurangan = max(0, $kebutuhan - $stokTersedia);

                    throw ValidationException::withMessages([
                        'items' => "Stok {$namaBahan} tidak mencukupi. Kekurangan: "
                            .number_format($kekurangan, 3, ',', '.').'.',
                    ]);
                }
            }

            // Perhitungan biaya: service charge 5% dan pajak 10%
            $serviceCharge = round($subtotal * 0.05, 2);
            $pajak = round($subtotal * 0.10, 2);
            $total = $subtotal + $serviceCharge + $pajak;

            // Menyimpan data utama pesanan ke tabel pesanan
            $pesanan = Pesanan::create([
                'user_id' => Auth::id(),
                'nomor_meja' => $request->nomor_meja,
                'metode_bayar' => $request->metode_bayar,
                'status' => 'baru',
                'subtotal' => $subtotal,
                'service_charge' => $serviceCharge,
                'pajak' => $pajak,
                'total' => $total,
                'dibuatpada' => now(),
            ]);

            // Menyimpan rincian item pesanan
            foreach ($itemsDipilih as $menuId => $jumlah) {
                $itemMenu = $menu->get($menuId);

                $pesanan->itemPesanan()->create([
                    'menu_id' => $menuId,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $itemMenu->harga_jual,
                ]);
            }

            // Pemotongan stok bahan otomatis sesuai kebutuhan resep pesanan
            foreach ($kebutuhanBahan as $bahanId => $kebutuhan) {
                DB::table('bahan')
                    ->where('id', $bahanId)
                    ->decrement('stok', $kebutuhan);
            }

            return $pesanan;
        });

        return redirect()->route('kasir.pesanan.struk', $pesanan->id);
    }

    // Menampilkan struk pesanan yang memuat rincian pesanan
    public function struk($id)
    {
        $pesanan = Pesanan::with(['itemPesanan.menu', 'user'])
            ->findOrFail($id);

        $kodePesanan = 'KS-'.str_pad($pesanan->id, 6, '0', STR_PAD_LEFT);

        return view('kasir.pesanan.struk', compact('pesanan', 'kodePesanan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diproses,selesai,dibatalkan',
        ]);

        DB::transaction(function () use ($request, $id) {
            $pesanan = Pesanan::with('itemPesanan.menu.resep.bahan')
                ->lockForUpdate()
                ->findOrFail($id);

            $statusLama = $pesanan->status;
            $statusBaru = $request->status;

            // Aturan alur transisi status
            $transisiDiizinkan = [
                'baru' => ['diproses', 'dibatalkan'],
                'diproses' => ['selesai', 'dibatalkan'],
            ];

            // Validasi apakah transisi status diizinkan
            if (! in_array($statusBaru, $transisiDiizinkan[$statusLama] ?? [])) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status pesanan tidak diizinkan.',
                ]);
            }

            // Logika pengembalian stok jika pesanan dibatalkan
            if ($statusBaru === 'dibatalkan') {
                foreach ($pesanan->itemPesanan as $item) {
                    if (! $item->menu || $item->menu->resep->isEmpty()) {
                        throw ValidationException::withMessages([
                            'status' => 'Resep menu tidak ditemukan. Stok tidak dapat dikembalikan.',
                        ]);
                    }

                    // Menghitung jumlah bahan yang dikembalikan ke stok
                    foreach ($item->menu->resep as $resep) {
                        if (! $resep->bahan) {
                            throw ValidationException::withMessages([
                                'status' => 'Data bahan tidak ditemukan. Stok tidak dapat dikembalikan.',
                            ]);
                        }

                        $jumlahKembali = $resep->takaran * $item->jumlah;

                        // Tambahkan kembali stok bahan ke database
                        DB::table('bahan')
                            ->where('id', $resep->bahan_id)
                            ->increment('stok', $jumlahKembali);
                    }
                }
            }

            $pesanan->update([
                'status' => $statusBaru,
            ]);
        });

        return redirect()->route('kasir.pesanan.index')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
