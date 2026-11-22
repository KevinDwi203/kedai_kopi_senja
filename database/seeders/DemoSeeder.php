<?php

namespace Database\Seeders;

use App\Models\Bahan;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds for demo preparation.
     */
    public function run(): void
    {
        $filePath = database_path('seeders/data/seed_stok_demo.csv');

        if (! file_exists($filePath)) {
            $filePath = base_path('../Varian_C_Kafe/Data_Seeder_CSV/seed_stok_demo.csv');
        }
        if (file_exists($filePath)) {
            if (($handle = fopen($filePath, 'r')) !== false) {
                $header = fgetcsv($handle);

                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) >= 3 && ! empty(trim($row[0]))) {
                        $namaBahan = trim($row[0]);
                        $jumlah = (float) trim($row[1]);
                        $satuan = strtolower(trim($row[2]));
                        $namaNormal = strtolower($namaBahan);

                        // Konversi jumlah stok sesuai satuan dasar sistem (liter ke ml, kg ke g)
                        $stokKonversi = $jumlah;
                        $satuanDasar = $satuan;

                        if (in_array($satuan, ['liter', 'l'])) {
                            $stokKonversi = $jumlah * 1000;
                            $satuanDasar = 'ml';
                        } elseif (in_array($satuan, ['kg', 'kilogram'])) {
                            $stokKonversi = $jumlah * 1000;
                            $satuanDasar = 'g';
                        }
                        
                        $bahan = Bahan::where('nama_normal', $namaNormal)->first();
                        if ($bahan) {
                            $bahan->update(['stok' => $stokKonversi]);
                        } else {
                            Bahan::create([
                                'nama' => $namaBahan,
                                'nama_normal' => $namaNormal,
                                'satuan_dasar' => $satuanDasar,
                                'stok' => $stokKonversi,
                                'batas_minimum' => 0,
                                'harga_per_satuan' => 0,
                                'tanggal_harga' => now()->toDateString(),
                            ]);
                        }

                        if ($this->command) {
                            $this->command->info("Seeder Demo: Stok bahan '{$namaBahan}' berhasil diatur menjadi {$jumlah} {$satuan} ({$stokKonversi} {$satuanDasar}).");
                        }
                    }
                }

                fclose($handle);
            }
        } else {
            // Fallback langsung memperbarui Susu UHT menjadi 300 ml
            $bahan = Bahan::where('nama_normal', 'susu uht')->first();
            if ($bahan) {
                $bahan->update(['stok' => 300]);
            }

            if ($this->command) {
                $this->command->info('Seeder Demo: Stok Susu UHT berhasil diatur menjadi 0.3 liter (300 ml).');
            }
        }
    }
}
