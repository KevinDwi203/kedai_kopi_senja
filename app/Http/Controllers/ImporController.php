<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ImporController extends Controller
{
    public function index()
    {
        return view('manajer.impor.index');
    }

    private function normalisasi($nama)
    {
        return strtolower(trim(preg_replace('/\s+/', ' ', $nama)));
    }

    private function bacaCsv($file)
    {
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle, 1000, ',');

        if (!$header) {
            fclose($handle);
            throw new \Exception('File CSV kosong.');
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        $header = array_map('trim', $header);

        $data = [];

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            if (count($row) !== count($header)) {
                throw new \Exception('Ada baris CSV dengan jumlah kolom tidak sesuai.');
            }

            $data[] = array_combine($header, $row);
        }

        fclose($handle);

        return $data;
    }

    private function cariBahan($nama, $daftarBahan)
    {
        $normal = $this->normalisasi($nama);

        if (isset($daftarBahan[$normal])) {
            return $daftarBahan[$normal];
        }

        $hasil = [];

        foreach ($daftarBahan as $key => $bahan) {
            if (levenshtein($normal, $key) <= 1) {
                $hasil[] = $bahan;
            }
        }

        return count($hasil) === 1 ? $hasil[0] : null;
    }

    public function proses(Request $request)
    {
        $request->validate([
            'bahan_csv' => 'required|file|mimes:csv,txt',
            'menu_csv' => 'required|file|mimes:csv,txt',
            'resep_csv' => 'required|file|mimes:csv,txt',
        ]);

        try {
            $dataBahan = $this->bacaCsv($request->file('bahan_csv'));
            $dataMenu = $this->bacaCsv($request->file('menu_csv'));
            $dataResep = $this->bacaCsv($request->file('resep_csv'));

            DB::transaction(function () use ($dataBahan, $dataMenu, $dataResep) {

                $daftarBahan = [];

                foreach ($dataBahan as $row) {
                    $nama = trim($row['nama_bahan']);
                    $normal = $this->normalisasi($nama);
                    $satuan = strtolower(trim($row['satuan']));

                    if (in_array($satuan, ['kg', 'kilogram'])) {
                        $satuanDasar = 'g';
                        $stokAwal = (float) $row['stok_awal'] * 1000;
                        $harga = (float) $row['harga_per_satuan'] / 1000;
                    } elseif (in_array($satuan, ['liter', 'l'])) {
                        $satuanDasar = 'ml';
                        $stokAwal = (float) $row['stok_awal'] * 1000;
                        $harga = (float) $row['harga_per_satuan'] / 1000;
                    } elseif (in_array($satuan, ['g', 'gram'])) {
                        $satuanDasar = 'g';
                        $stokAwal = (float) $row['stok_awal'];
                        $harga = (float) $row['harga_per_satuan'];
                    } elseif (in_array($satuan, ['ml', 'mililiter'])) {
                        $satuanDasar = 'ml';
                        $stokAwal = (float) $row['stok_awal'];
                        $harga = (float) $row['harga_per_satuan'];
                    } elseif ($satuan === 'pcs') {
                        $satuanDasar = 'pcs';
                        $stokAwal = (float) $row['stok_awal'];
                        $harga = (float) $row['harga_per_satuan'];
                    } else {
                        throw new \Exception("Satuan {$satuan} pada bahan {$nama} tidak dikenali.");
                    }

                    $bahanLama = DB::table('bahan')
                        ->where('nama_normal', $normal)
                        ->lockForUpdate()
                        ->first();

                    if ($bahanLama) {
                        DB::table('bahan')
                            ->where('id', $bahanLama->id)
                            ->update([
                                'nama' => $nama,
                                'nama_normal' => $normal,
                                'satuan_dasar' => $satuanDasar,
                                'harga_per_satuan' => $harga,
                                'tanggal_harga' => now()->toDateString(),
                            ]);

                        $bahanLama = DB::table('bahan')
                            ->where('id', $bahanLama->id)
                            ->first();
                    } else {
                        $id = DB::table('bahan')->insertGetId([
                            'nama' => $nama,
                            'nama_normal' => $normal,
                            'satuan_dasar' => $satuanDasar,
                            'stok' => $stokAwal,
                            'batas_minimum' => 0,
                            'harga_per_satuan' => $harga,
                            'tanggal_harga' => now()->toDateString(),
                        ]);

                        $bahanLama = DB::table('bahan')->where('id', $id)->first();
                    }

                    $daftarBahan[$normal] = $bahanLama;
                }

                $daftarMenu = [];
                $mapKodeMenu = [];

                foreach ($dataMenu as $row) {
                    $kode = trim($row['kode']);
                    $nama = trim($row['nama_menu']);
                    $normal = $this->normalisasi($nama);

                    $menuLama = DB::table('menu')
                        ->whereRaw('LOWER(TRIM(nama)) = ?', [$normal])
                        ->first();

                    if ($menuLama) {
                        DB::table('menu')
                            ->where('id', $menuLama->id)
                            ->update([
                                'nama' => $nama,
                                'kategori' => trim($row['kategori']),
                                'harga_jual' => $row['harga_jual'],
                            ]);

                        $menuId = $menuLama->id;
                    } else {
                        $menuId = DB::table('menu')->insertGetId([
                            'nama' => $nama,
                            'kategori' => trim($row['kategori']),
                            'harga_jual' => $row['harga_jual'],
                            'status' => 'tersedia',
                        ]);
                    }

                    $mapKodeMenu[$kode] = $menuId;
                    $daftarMenu[$menuId] = $nama;
                }

                $resepMasuk = 0;
                $resepDilewati = [];

                foreach ($dataResep as $row) {
                    $kodeMenu = trim($row['kode_menu']);
                    $namaBahan = trim($row['nama_bahan']);

                    if (!isset($mapKodeMenu[$kodeMenu])) {
                        throw new \Exception("Kode menu {$kodeMenu} pada resep tidak ditemukan di menu.csv.");
                    }

                    $menuId = $mapKodeMenu[$kodeMenu];
                    $bahan = $this->cariBahan($namaBahan, $daftarBahan);

                    if (!$bahan) {
                        $resepDilewati[] = "{$kodeMenu}: {$namaBahan}";
                        continue;
                    }

                    $takaran = (float) $row['takaran'];
                    $satuanResep = strtolower(trim($row['satuan']));

                    if (
                        ($bahan->satuan_dasar === 'g' && !in_array($satuanResep, ['g', 'gram'])) ||
                        ($bahan->satuan_dasar === 'ml' && !in_array($satuanResep, ['ml', 'mililiter'])) ||
                        ($bahan->satuan_dasar === 'pcs' && $satuanResep !== 'pcs')
                    ) {
                        throw new \Exception("Satuan resep {$namaBahan} tidak sesuai dengan satuan dasar bahan.");
                    }

                    DB::table('resep')->updateOrInsert(
                        [
                            'menu_id' => $menuId,
                            'bahan_id' => $bahan->id,
                        ],
                        [
                            'takaran' => $takaran,
                        ]
                    );

                    $resepMasuk++;
                }

                foreach ($mapKodeMenu as $menuId) {
                    $adaResep = DB::table('resep')
                        ->where('menu_id', $menuId)
                        ->exists();

                    if (!$adaResep) {
                        DB::table('menu')
                            ->where('id', $menuId)
                            ->update(['status' => 'tidak tersedia']);
                    }
                }

                session([
                    'hasil_impor' => [
                        'bahan' => count($dataBahan),
                        'menu' => count($dataMenu),
                        'resep_masuk' => $resepMasuk,
                        'resep_dilewati' => $resepDilewati,
                    ],
                ]);
            });

            return redirect()
                ->route('manajer.laporan.index')
                ->with('success', 'Data CSV berhasil diimpor. Stok lama dan riwayat transaksi tetap dipertahankan.');

        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}