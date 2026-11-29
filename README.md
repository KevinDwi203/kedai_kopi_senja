## 1. Ringkasan Sistem
Sistem Informasi Kedai Kopi Senja dibangun untuk membantu Kak Rani (pemilik kafe) mendigitalisasi operasional kedai kopinya yang sebelumnya masih manual menggunakan kertas. Sistem ini menghubungkan peran **Manajer** dan **Kasir** dalam satu aplikasi terintegrasi. Kasir dapat melayani pemesanan pelanggan dengan perhitungan otomatis biaya layanan service charge 5% dan pajak 10%, sementara sistem secara otomatis memotong stok bahan berdasarkan takaran resep. Jika stok tidak mencukupi, pesanan otomatis ditolak dan menu berstatus habis. Manajer memiliki hak akses khusus untuk mengelola katalog menu, bahan, batas minimum stok, pencatatan stok masuk, pembaruan harga dari pemasok (*Supplier*), serta memantau laporan pendapatan, HPP, margin laba, dan daftar bahan yang menipis.

---

## 2. Teknologi yang Digunakan
* **Bahasa Pemrograman:** PHP (v8.4+)
* **Framework Web:** [Laravel](https://laravel.com) — *Dipilih karena arsitektur MVC yang rapi, keamanan bawaan (CSRF, sanitasi SQL, hashing password), serta manajemen database yang tangguh melalui migrasi dan Eloquent ORM.*
* **Database:** MySQL / SQLite — *Mendukung transaksi basis data atomik (`DB::transaction`) untuk memastikan pemotongan stok bahan konsisten dan tidak terjadi race condition.*
* **Frontend:** Blade Templating Engine & Tailwind CSS (Vite) — *Untuk antarmuka desktop Kasir dan Manajer yang modern, cepat, dan responsif.*
* **Arsitektur API:** REST API — *Disiapkan untuk pertukaran data dengan modul aplikasi pelanggan.*

---

## 3. Cara Menjalankan Server
### Langkah Instalasi:
1. **Clone Repositori dan Masuk ke Direktori Proyek:**
   ```bash
   git clone <https://github.com/KevinDwi203/kedai_kopi_senja.git>
   cd kedai_kopi_senja
   ```

2. **Pasang Dependensi PHP dan Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Berkas (`.env`):**
   Salin berkas `.env.example` menjadi `.env`, lalu buat *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Sesuaikan pengaturan database pada `.env` (misal: `DB_DATABASE=kedai_kopi_senja`, `DB_USERNAME=root`, `DB_PASSWORD=`).*

4. **Jalankan Migrasi dan Master Seeder:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
   *(Perintah ini membuat tabel database, mengisi akun staf default Manajer & Kasir, dan mengisi master kategori menu).*

5. **Kompilasi Aset Frontend:**
   ```bash
   npm run build
   ```

6. **Jalankan Server Lokal:**
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui peramban web di: `http://127.0.0.1:8000`

7. **Impor Data Awal CSV (Melalui Web):**
   * Login sebagai **Manajer** (`manajer` / `manajer123`).
   * Buka menu **Impor Data**, lalu unggah 3 berkas dari folder `Data_Awal/`: `bahan.csv`, `menu.csv`, dan `resep.csv`.

8. **Jalankan Seeder Data Demo:**
   ```bash
   php artisan db:seed --class=DemoSeeder
   ```


## 5. Akun Uji Coba

Akun staf disiapkan melalui seeder bawaan (`UserSeeder`):

| Peran | Username / No. HP | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Manajer** | `manajer` | `manajer123` | Kelola menu, bahan, resep, stok masuk, batas minimum, integrasi supplier, & laporan |
| **Kasir** | `kasir` | `kasir123` | Membuat pesanan, memproses status pesanan, membatalkan pesanan baru, reset password pelanggan |

---

## 6. Letak Berkas
* **Migrasi Database:** `database/migrations/`
* **Master Seeder:** `database/seeders/DatabaseSeeder.php`, `UserSeeder.php`
`KategoriMenuSeeder.php`
* **Seeder Data Demo:** `database/seeders/DemoSeeder.php` (dapat juga dipanggil via `StokDemoSeeder.php`)
* **Arsip Data CSV Seeder:** `database/seeders/data/` dan `../Varian_C_Kafe/Data_Seeder_CSV/`
* **Logika Impor CSV & Normalisasi:** `app/Http/Controllers/ImporController.php`
* **Diagram ERD:** 
  - Dokumen: `docs/ERD_Kedai_Kopi_Senja.png`

---

## 7. Keputusan Saya

1. **Penanganan Data Awal CSV yang Tidak Rapi :**
   * **Satuan Tidak Seragam:** Satuan `kg`, `liter`, `g`, `ml`, dan `pcs` pada `bahan.csv` otomatis dikonversi ke satuan dasar sistem (`g`, `ml`, `pcs`). Harga per satuan dan stok awal disesuaikan secara proporsional (misalnya: Rp180.000/kg dikonversi menjadi Rp180/g; 5 kg menjadi 5.000 g).
   * **Duplikasi Nama Bahan:** Normalisasi teks menggunakan `strtolower(trim($nama))` sehingga perbedaan huruf kapital/kecil dan spasi berlebih dianggap sebagai bahan yang sama.
   * **Koreksi Typo pada `resep.csv`:** Menggunakan algoritma pencocokan kemiripan teks (*similarity matching*) untuk memetakan nama bahan yang salah ketik ke nama bahan resmi di database.
   * **Bahan Tidak Dikenal:** Bahan yang tidak terdaftar di `bahan.csv` otomatis diabaikan atau di skip agar tidak mengotori integritas data menu.
   * **Batas Minimum Awal:** Ditetapkan default `0` saat pertama kali diimpor.

2. **Penyimpanan Harga Struk Lama:**
   * Harga jual menu dibekukan pada kolom `harga_satuan` di tabel `item_pesanan` pada saat pesanan dibuat. Dengan demikian, jika manajer mengubah harga jual menu di kemudian hari, nilai subtotal, pajak, dan total pada struk lama tetap tidak berubah.

3. **Struktur Relasi Kode Menu dan Bahan:**
   * Kolom kode pada CSV (`BHN-xxx`, `MNU-xxx`) digunakan sebagai jembatan pencocokan saat impor data awal, kemudian dikaitkan secara relasional menggunakan Foreign Key standar (`menu_id`, `bahan_id`) pada tabel `resep` untuk menjamin integritas relasi RDBMS.

---

## 8. Lembar Self-Check (14 Butir Wajib & Fitur Opsional)

### A. 14 Butir Penerimaan Wajib
| No | Butir Penerimaan | Klaim | Langkah Uji Singkat |
| :---: | :--- | :---: | :--- |
| **1** | Kelola bahan (satuan dasar, nama tidak ganda), menu (bisa dinonaktifkan), dan resep (multi bahan, takaran) | **Ya** | Login Manajer ➔ Tambah/edit bahan (cek duplikasi nama ditolak) ➔ Tambah menu dan racik resep multi-bahan ➔ Nonaktifkan menu. |
| **2** | Pencatatan stok masuk; batas minimum per bahan diatur Manajer dan daftar bahan menipis langsung mengikutinya | **Ya** | Buka menu Stok ➔ Catat pembelian bahan (stok bertambah) ➔ Ubah batas minimum ➔ Periksa tabel bahan menipis otomatis memperbarui barisnya. |
| **3** | Pesanan dengan beberapa item; stok bahan berkurang sesuai resep × jumlah porsi; menu tanpa resep atau nonaktif tidak dapat dipesan | **Ya** | Login Kasir ➔ Buat pesanan multi-item ➔ Cek menu nonaktif tidak muncul ➔ Konfirmasi pesanan dan periksa pengurangan stok bahan di Manajer. |
| **4** | **(Butir Inti)** Pesanan ditolak bila bahan tidak cukup, kebutuhan gabungan antar item dihitung benar | **Ya** | Pesan menu Latte dan Cappuccino secara bersamaan saat stok Susu UHT tinggal 300 ml ➔ Sistem menghitung total kebutuhan susu gabungan dan menolak transaksi dengan pesan bahan tidak cukup. |
| **5** | Menu otomatis berstatus Habis bila bahan tidak cukup untuk 1 porsi | **Ya** | Buat stok salah satu bahan resep menjadi 0 atau di bawah 1 takaran porsi ➔ Menu otomatis tampil dengan label "Habis" dan tombol pesan dinonaktifkan. |
| **6** | Status pesanan berjenjang (Baru ➔ Diproses ➔ Selesai), loncat ditolak; batal hanya saat Baru oleh Kasir & stok kembali | **Ya** | Buat pesanan baru ➔ Coba langsung klik Selesai (ditolak/wajib Diproses dulu) ➔ Batalkan pesanan Baru (stok bahan otomatis kembali utuh). |
| **7** | **(Butir Inti)** Struk: subtotal, service 5%, pajak 10% (urutan benar), total; struk lama tidak berubah bila harga menu diubah | **Ya** | Buat pesanan Rp100.000 ➔ Cek struk: Service Rp5.000, Pajak 10% dari Rp105.000 = Rp10.500, Total Rp115.500 ➔ Ubah harga menu di Manajer ➔ Buka kembali struk lama (angka tetap sama). |
| **8** | HPP dan margin per menu dari resep | **Ya** | Buka menu Laporan/Menu di Manajer ➔ Cek HPP dihitung otomatis dari `Σ(takaran × harga bahan)` dan Margin dihitung dari `Harga Jual − HPP`. |
| **9** | Laporan penjualan per menu, bahan menipis, margin per menu; hak akses ketat (hanya Manajer; Kasir dilarang) | **Ya** | Login Manajer untuk melihat semua laporan ➔ Coba akses URL `/manajer/laporan` menggunakan akun Kasir (sistem me-redirect atau menolak akses dengan status 403). |
| **10** | Data awal CSV: satuan dinormalkan, nama bahan salah ketik di resep dicocokkan, bahan tidak dikenal tidak diimpor, batas minimum awal 0 | **Ya** | Unggah `bahan.csv`, `menu.csv`, `resep.csv` di menu Impor ➔ Cek stok Susu UHT jadi 20.000 ml, typo bahan berhasil dicocokkan, bahan tidak dikenal di-skip. |
| **11** | Integrasi Supplier (dengan API key), fallback harga terakhir + tanggal | **Ya** | Buka menu Pengaturan/Supplier ➔ Masukkan API key ➔ Jalankan sinkronisasi harga ➔ Simulasikan layanan mati (sistem tetap berjalan memakai harga terakhir dan menampilkan tanggal pembaruan). |
| **12** | Akun pelanggan lengkap (APK): registrasi nomor HP unik, login, ganti password, lupa password direset Kasir | **Tidak** |
| **13** | Pelanggan (APK) memesan meja 1–10; satu pesanan Baru pada satu waktu | **Tidak** |
| **14** | Pelanggan (APK) memantau status dan struk sendiri; pesanan orang lain tidak bisa dibuka | **Tidak** |

### B. Fitur Opsional (Nilai Tambah)
* tidak ada yang dikerjakan

## 9. Belum selesai / keterbatasan
* Aplikasi mobile : saya tidak menyelesaikan sistem APK 


---

## 10. Referensi dan Bantuan
* **Dokumentasi Resmi:**
  - Dokumentasi Framework [Laravel 11.x / 12.x](https://laravel.com/docs) (Routing, Eloquent, Transactions, Migrations, Seeders).
  - Dokumentasi [Tailwind CSS](https://tailwindcss.com/docs) untuk styling komponen UI antarmuka web.
* **Penggunaan AI Assistant:**
  - Dalam proses pengembangan, saya menggunakan ChatGPT sebagai asisten untuk:
      Memahami konsep Laravel dan struktur database.
      Mendiskusikan pembuatan migration dan relasi antartabel.
      Memahami proses login dan autentikasi berdasarkan role.
      Membantu menemukan dan memperbaiki kesalahan kode.
      Mendiskusikan struktur middleware dan pengaturan route.
      Memberikan saran dalam penyusunan tampilan login dan dashboard.
Saran dan penjelasan yang diberikan kemudian saya pelajari, sesuaikan, dan terapkan berdasarkan kebutuhan sistem yang dibuat.
  - Antigravity (Google DeepMind): Digunakan sebagai asisten diskusi dan peninjauan logika alur bisnis, pembuatan seeder demo (`DemoSeeder`), serta penyusunan draf dokumentasi README ini.
  - Seluruh kode yang dihasilkan telah dipelajari, dipahami alur logikanya, dirapikan baris dan konvensinya secara manual, serta diverifikasi fungsinya melalui pengujian langsung (`php artisan test`).

## Penggunaan AI
Bantuan AI digunakan sebagai referensi selama proses pengerjaan. Kode yang diperoleh disesuaikan kembali dengan struktur projek, kebutuhan database, dan alur sistem. Pembuatan website ini juga bisa dibilang full pembuatan AI

  ## beberapa hal yang diubah

  Saya tidak mengubah code yang diberi AI namun saya mengubah fitur fitur yang disesuaikan dengan soal nya

  ## Hal yang di revisi
  - Tanggal saat sinkron harga dari supplier asalnya tidak berubah, Sekarang sudah bisa berubah jika di klik sinkron
  - Status pesanan awalnya saat pesanan di proses masih bisa di batalkan, Sekarang sudah tidak bisa di batalkan      
