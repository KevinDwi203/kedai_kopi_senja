<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use Illuminate\Database\Seeder;

class KategoriMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filePath = database_path('seeders/data/master_kategori_menu.csv');
        if (! file_exists($filePath)) {
            $filePath = base_path('../Varian_C_Kafe/Data_Seeder_CSV/master_kategori_menu.csv');
        }

        if (file_exists($filePath)) {
            if (($handle = fopen($filePath, 'r')) !== false) {
                $header = fgetcsv($handle);

                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) >= 2 && ! empty(trim($row[0]))) {
                        KategoriMenu::updateOrCreate(
                            ['kode_kategori' => trim($row[0])],
                            ['nama_kategori' => trim($row[1])]
                        );
                    }
                }

                fclose($handle);
            }
        } else {
            KategoriMenu::updateOrCreate(['kode_kategori' => 'DRINK'], ['nama_kategori' => 'Minuman']);
            KategoriMenu::updateOrCreate(['kode_kategori' => 'FOOD'], ['nama_kategori' => 'Makanan']);
        }
    }
}
