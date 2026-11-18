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

    public function proses(Request $request)
    {
        //proses parsing, normalisasi, dan validasi data csv
        $request->validate([
            'bahan_csv' => 'required|file|mimes:csv,txt',
            'menu_csv' => 'required|file|mimes:csv,txt',
            'resep_csv' => 'required|file|mimes:csv,txt',
        ]);

        DB::transaction(function() use($request){
            DB::table('pembelian_bahan')->delete();
            DB::table('resep')->delete();
            DB::table('menu')->delete();
            DB::table('bahan')->delete();
        });

        //proses impor bahan
        $bahan_file = fopen($request->file('bahan_csv')->getRealPath(), 'r');
        $header = true;

        while(($row = fgetcsv($bahan_file,1000,',')) !== false){
            if($header) {
                $header = false; 
                continue;
            }

            [$kode, $nama, $stok, $satuan, $harga] = $row;

            $satuan_lower = strtolower(trim($satuan));
            $satuan_dasar = 'g';

            //konversi satuan dasar
            if(in_array($satuan_lower, ['kg', 'kilogram'])) {
                $satuan_dasar = 'g';
                $harga = $harga / 1000;
                $stok = $stok * 1000;
            }elseif(in_array($satuan_lower, ['liter', 'l'])) {
                $satuan_dasar = 'ml';
                $harga = $harga / 1000;
                $stok = $stok * 1000;
            }elseif($satuan_lower == 'ml') {
                $satuan_dasar = 'ml';
            }else {
                $satuan_dasar = 'pcs';
            }

            $nama_normal = strtolower(trim(preg_replace('/\s+/', ' ', $nama)));

            DB::table('bahan')->insert([
                'nama' => trim($nama),
                'nama_normal' => $nama_normal,
                'satuan_dasar' => $satuan_dasar,
                'stok' => $stok,
                'batas_minimum' => 0,
                'harga_per_satuan' => $harga,
                'tanggal_harga' => date('Y-m-d'),
            ]);
        }
        fclose($bahan_file);

        //proses impor menu
        $menu_file = fopen($request->file('menu_csv')->getRealPath(), 'r');
        $header = true;
        $map_kode_menu = [];

        while(($row = fgetcsv($menu_file,1000,',')) !== false){
            if($header) {
                $header = false; 
                continue;
            }
        
            [$kode_menu, $nama_menu, $kategori, $harga_jual] = $row;

            $trim_nama_menu = trim($nama_menu);
            $map_kode_menu[trim($kode_menu)] = $trim_nama_menu;

            DB::table('menu')->insert([
                'nama' => trim($nama_menu),
                'kategori' => $kategori,
                'harga_jual' => $harga_jual,
                'status' => 'tersedia',
            ]);
        }
        fclose($menu_file);

        //proses impor resep
        $resep_file = fopen($request->file('resep_csv')->getRealPath(), 'r');
        $header = true;

        $daftar_bahan = DB::table('bahan')->get()->keyBy('nama_normal');
        $daftar_menu = DB::table('menu')->get()->keyBy('nama');

        while(($row = fgetcsv($resep_file, 1000, ',')) !== false){
            if($header){
                $header = false;
                continue;
            }

            [$kode_menu, $namaBahanMentah, $takaran, $satuanResep] = $row;

            $nama_menu = $map_kode_menu[trim($kode_menu)] ?? null;
            if(!$nama_menu) 
                continue;

            $menu = $daftar_menu->get(trim($nama_menu));
            if (!$menu) 
                continue;

            $bahanNormal = strtolower(trim(preg_replace('/\s+/', ' ', $namaBahanMentah)));
            $bahan = $daftar_bahan->get($bahanNormal);

            //penanganan typo menggunakan levenshtein / pencarian fleksibel
            if(!$bahan){
                foreach($daftar_bahan as $key => $b){
                    if(levenshtein($bahanNormal, $key) <= 3|| str_contains($key,$bahanNormal)) {
                        $bahan = $b;
                        break;
                    }
                }
            }

            //jika bahan tidak dikenali
            if(!$bahan) continue;

            $exists = DB::table('resep')->where('menu_id', $menu->id)->where('bahan_id', $bahan->id)->exists();

            if(!$exists){
                DB::table('resep')->insert([
                    'menu_id' => $menu->id,
                    'bahan_id' => $bahan->id,
                    'takaran' => $takaran,
                ]);
            }
        }
        fclose($resep_file);

        //cek menu jika tidak memiliki resep akan otomatis nonaktif
        $semua_menu = DB::table('menu')->get();
        foreach($semua_menu as $m){
            $ada_resep = DB::table('resep')->where('menu_id', $m->id)->exists();
            if(!$ada_resep) {
                DB::table('menu')->where('id', $m->id)->update(['status' => 'tidak tersedia']);
            }
        }

        return redirect()->route('manajer.laporan.index')->with('success', 'data CSV berhasil diimpor');

    }
}
