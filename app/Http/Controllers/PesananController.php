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
        $query = Pesanan::with('user')
            ->withCount('itemPesanan');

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

        foreach ($menu as $item) {
            $item->bisa_dipesan = $item->status === 'tersedia'
                && $item->resep->isNotEmpty()
                && $item->resep->every(function ($resep) {
                    return $resep->bahan
                        && $resep->bahan->stok >= $resep->takaran;
                });
        }

        return view('kasir.pesanan.create', compact('menu'));
    }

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

        $itemsDipilih = collect($request->items)
            ->filter(fn ($jumlah) => $jumlah > 0);

        if ($itemsDipilih->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Pilih minimal satu menu dengan jumlah lebih dari 0.',
            ]);
        }

        $pesanan = DB::transaction(function () use ($request, $itemsDipilih) {
            $menu = Menu::with('resep.bahan')
                ->whereIn('id', $itemsDipilih->keys())
                ->get()
                ->keyBy('id');

            if ($menu->count() !== $itemsDipilih->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Ada menu yang tidak ditemukan.',
                ]);
            }

            $kebutuhanBahan = [];
            $subtotal = 0;

            foreach ($itemsDipilih as $menuId => $jumlah) {
                $itemMenu = $menu->get($menuId);

                if ($itemMenu->status !== 'tersedia') {
                    throw ValidationException::withMessages([
                        'items' => "Menu {$itemMenu->nama} sedang tidak tersedia.",
                    ]);
                }

                if ($itemMenu->resep->isEmpty()) {
                    throw ValidationException::withMessages([
                        'items' => "Resep menu {$itemMenu->nama} belum tersedia.",
                    ]);
                }

                foreach ($itemMenu->resep as $resep) {
                    if (!$resep->bahan) {
                        throw ValidationException::withMessages([
                            'items' => "Data bahan untuk menu {$itemMenu->nama} tidak lengkap.",
                        ]);
                    }

                    $bahanId = $resep->bahan_id;
                    $kebutuhan = $resep->takaran * $jumlah;

                    $kebutuhanBahan[$bahanId] =
                        ($kebutuhanBahan[$bahanId] ?? 0) + $kebutuhan;
                }

                $subtotal += $itemMenu->harga_jual * $jumlah;
            }

            $stokBahan = DB::table('bahan')
                ->whereIn('id', array_keys($kebutuhanBahan))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($kebutuhanBahan as $bahanId => $kebutuhan) {
                $bahan = $stokBahan->get($bahanId);

                if (!$bahan || $bahan->stok < $kebutuhan) {
                    $namaBahan = $bahan->nama ?? 'Bahan tidak ditemukan';
                    $stokTersedia = $bahan->stok ?? 0;
                    $kekurangan = max(0, $kebutuhan - $stokTersedia);

                    throw ValidationException::withMessages([
                        'items' => "Stok {$namaBahan} tidak mencukupi. Kekurangan: "
                            . number_format($kekurangan, 3, ',', '.') . ".",
                    ]);
                }
            }

            $serviceCharge = round($subtotal * 0.05, 2);
            $pajak = round($subtotal * 0.10, 2);
            $total = $subtotal + $serviceCharge + $pajak;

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

            foreach ($itemsDipilih as $menuId => $jumlah) {
                $itemMenu = $menu->get($menuId);

                $pesanan->itemPesanan()->create([
                    'menu_id' => $menuId,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $itemMenu->harga_jual,
                ]);
            }

            foreach ($kebutuhanBahan as $bahanId => $kebutuhan) {
                DB::table('bahan')
                    ->where('id', $bahanId)
                    ->decrement('stok', $kebutuhan);
            }

            return $pesanan;
        });

        return redirect()->route('kasir.pesanan.struk', $pesanan->id);
    }
    public function struk($id)
    {
        $pesanan = Pesanan::with(['itemPesanan.menu', 'user'])
            ->findOrFail($id);

        $kodePesanan = 'KS-' . str_pad($pesanan->id, 6, '0', STR_PAD_LEFT);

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

            $transisiDiizinkan = [
                'baru' => ['diproses', 'dibatalkan'],
                'diproses' => ['selesai', 'dibatalkan'],
            ];

            if (!in_array($statusBaru, $transisiDiizinkan[$statusLama] ?? [])) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status pesanan tidak diizinkan.',
                ]);
            }

            if ($statusBaru === 'dibatalkan') {
                foreach ($pesanan->itemPesanan as $item) {
                    if (!$item->menu || $item->menu->resep->isEmpty()) {
                        throw ValidationException::withMessages([
                            'status' => 'Resep menu tidak ditemukan. Stok tidak dapat dikembalikan.',
                        ]);
                    }

                    foreach ($item->menu->resep as $resep) {
                        if (!$resep->bahan) {
                            throw ValidationException::withMessages([
                                'status' => 'Data bahan tidak ditemukan. Stok tidak dapat dikembalikan.',
                            ]);
                        }

                        $jumlahKembali = $resep->takaran * $item->jumlah;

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