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

    // Normalisasi teks
    private function normalisasi($nama)
    {
        return strtolower(trim(preg_replace('/\s+/', ' ', $nama)));
    }

    // Membaca file CSV dan mengubah baris data menjadi array asosiatif
    private function bacaCsv($file)
    {
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle, 1000, ',');

        if (!$header) {
            fclose($handle);
            throw new \Exception('File CSV kosong.');
        }

        // Menghapus UTF-8 BOM pada header pertama jika ada
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        $header = array_map('trim', $header);

        $data = [];

        // Looping setiap baris data CSV
        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            if (count($row) !== count($header)) {
                throw new \Exception('Ada baris CSV dengan jumlah kolom tidak sesuai.');
            }
            $data[] = array_combine($header, $row);
        }
        fclose($handle);
        return $data;
    }

    // Pencocokan nama bahan resep
    private function cariBahan($nama, $daftarBahan)
    {
        $normal = $this->normalisasi($nama);

        //Pencocokan langsung dengan nama normal
        if (isset($daftarBahan[$normal])) {
            return $daftarBahan[$normal];
        }

        $hasil = [];

        //Pencocokan dengan algoritma Levenshtein
        foreach ($daftarBahan as $key => $bahan) {
            if (levenshtein($normal, $key) <= 1) {
                $hasil[] = $bahan;
            }
        }
        // Jika ditemukan tepat satu kecocokan nama bahan yang mendekati
        return count($hasil) === 1 ? $hasil[0] : null;
    }

    //proses impor file
    public function proses(Request $request)
    {
        // Validasi ketiga file CSV wajib diunggah
        $request->validate([
            'bahan_csv' => 'required|file|mimes:csv,txt',
            'menu_csv' => 'required|file|mimes:csv,txt',
            'resep_csv' => 'required|file|mimes:csv,txt',
        ]);

        try {
            // Membaca konten ketiga berkas CSV
            $dataBahan = $this->bacaCsv($request->file('bahan_csv'));
            $dataMenu = $this->bacaCsv($request->file('menu_csv'));
            $dataResep = $this->bacaCsv($request->file('resep_csv'));

            // Memproses impor ke dalam database secara atomik (database transaction)
            DB::transaction(function () use ($dataBahan, $dataMenu, $dataResep) {
                $daftarBahan = [];
                //Proses Data Bahan
                foreach ($dataBahan as $row) {
                    $nama = trim($row['nama_bahan']);
                    $normal = $this->normalisasi($nama);
                    $satuan = strtolower(trim($row['satuan']));

                    // Konversi satuan tidak seragam ke satuan dasar (g, ml, pcs) serta kalkulasi stok & harga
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

                    // Cek apakah bahan sudah ada di database sebelumnya
                    $bahanLama = DB::table('bahan')
                        ->where('nama_normal', $normal)
                        ->lockForUpdate()
                        ->first();

                    if ($bahanLama) {
                        // Perbarui data bahan lama tanpa menghapus stok dan transaksi yang ada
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
                        // Tambahkan bahan baru dengan batas_minimum awal 0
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

                //Proses Data Menu
                foreach ($dataMenu as $row) {
                    $kode = trim($row['kode']);
                    $nama = trim($row['nama_menu']);
                    $normal = $this->normalisasi($nama);

                    // Cek menu lama di database
                    $menuLama = DB::table('menu')
                        ->whereRaw('LOWER(TRIM(nama)) = ?', [$normal])
                        ->first();

                    if ($menuLama) {
                        // Perbarui data menu
                        DB::table('menu')
                            ->where('id', $menuLama->id)
                            ->update([
                                'nama' => $nama,
                                'kategori' => trim($row['kategori']),
                                'harga_jual' => $row['harga_jual'],
                            ]);

                        $menuId = $menuLama->id;
                    } else {
                        // Sisipkan menu baru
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

                //Proses Data Resep
                foreach ($dataResep as $row) {
                    $kodeMenu = trim($row['kode_menu']);
                    $namaBahan = trim($row['nama_bahan']);

                    if (!isset($mapKodeMenu[$kodeMenu])) {
                        throw new \Exception("Kode menu {$kodeMenu} pada resep tidak ditemukan di menu.csv.");
                    }

                    $menuId = $mapKodeMenu[$kodeMenu];
                    // Pencocokan bahan
                    $bahan = $this->cariBahan($namaBahan, $daftarBahan);

                    if (!$bahan) {
                        $resepDilewati[] = "{$kodeMenu}: {$namaBahan}";
                        continue;
                    }

                    $takaran = (float) $row['takaran'];
                    $satuanResep = strtolower(trim($row['satuan']));

                    // Validasi kecocokan satuan resep dengan satuan dasar bahan
                    if (
                        ($bahan->satuan_dasar === 'g' && !in_array($satuanResep, ['g', 'gram'])) ||
                        ($bahan->satuan_dasar === 'ml' && !in_array($satuanResep, ['ml', 'mililiter'])) ||
                        ($bahan->satuan_dasar === 'pcs' && $satuanResep !== 'pcs')
                    ) {
                        throw new \Exception("Satuan resep {$namaBahan} tidak sesuai dengan satuan dasar bahan.");
                    }

                    // Simpan atau perbarui takaran resep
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

                //Menonaktifkan menu yang belum memiliki resep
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

                // Simpan rangkuman hasil impor ke sesi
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