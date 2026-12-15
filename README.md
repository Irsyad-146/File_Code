# Sistem Informasi Manajemen Inventaris & Prediksi Kebutuhan Stok — Gudang XYZ

Platform manajemen inventaris gudang makanan dan minuman berbasis web yang dibangun menggunakan **Laravel 13**, **MySQL/MariaDB**, **Bootstrap 5**, dan **Chart.js**. Aplikasi ini mengintegrasikan pengelolaan data master produk, pencatatan serta verifikasi transaksi lintas peran, dashboard analitik bisnis, peramalan permintaan metode **Simple Moving Average (SMA)** beserta evaluasi galat (**MAD** & **MAPE**), hingga pelaporan resmi siap cetak PDF dan ekspor CSV dalam satu basis data terpadu.

Proyek ini disusun untuk memenuhi Tugas Akhir Mata Kuliah **Praktikum Pemrograman Web (SIM124302)**, Program Studi S1 Sistem Informasi, Fakultas Ilmu Komputer, Universitas Pembangunan Nasional "Veteran" Jakarta (2026).

---

## Tim Pengembang — Kelompok 4 (Kelas A)

| No | Nama Lengkap | NIM | Fokus Kontribusi |
| :-: | :--- | :--- | :--- |
| 1 | Andika Alif Rachmanto | 2510512002 | Basis Data (ERD, Migration, Seeder), Autentikasi & Middleware, Modul Admin (CRUD, Verifikasi, AJAX) |
| 2 | Sastia Rahmadani Azzahra | 2510512018 | Query Agregasi Model, Dashboard Analitik Chart.js, Prediksi SMA (MAD/MAPE), Laporan PDF & CSV |
| 3 | Muhammad Irsyad Athala Pasya | 2510512024 | Layout Antarmuka Bersama, Portal Supplier, Portal Distributor (Lacak Paket), Pengujian & Dokumentasi |

**Dosen Pengampu:** Dr. Susanto, M.Kom.

---

## Teknologi & Standar Implementasi

- **Backend & Framework:** PHP 8.4 (kompatibel PHP >= 8.2), Laravel 13 (arsitektur MVC murni, Eloquent ORM, Migration, Seeder, Blade, Validation, CSRF, Pagination)
- **Basis Data:** MySQL / MariaDB (`gudang_xyz`)
- **Frontend & Visualisasi:** Bootstrap 5, Bootstrap Icons, Chart.js, JavaScript Fetch API (AJAX Live Search)
- **Pelaporan:** Cetak PDF resmi melalui CSS `@media print` & `@page` (*Inventory Summary*), serta ekspor CSV native PHP (`fputcsv` + UTF-8 BOM)
- **Kebijakan Implementasi:** Seluruh modul CRUD, kueri agregasi, perhitungan prediksi SMA/MAD/MAPE, dan pelaporan dibangun secara manual tanpa generator CRUD otomatis maupun pustaka *machine learning* pihak ketiga.

---

## Fitur Utama per Peran (4 Role — Closed System)

Aplikasi menerapkan mekanisme **sistem tertutup (*closed system*)** tanpa registrasi publik. Akses masuk mewajibkan 4 kredensial (**Email**, **Username**, **Password**, dan **Kode Akses Peran**) serta dibatasi menggunakan `RoleMiddleware` (mengembalikan HTTP `403 Forbidden` jika mencoba mengakses rute lintas peran).

1. **Admin Gudang (`/admin/*`)**
   - Dashboard ringkasan operasional gudang.
   - CRUD Data Master Barang (kategori Makanan & Minuman beserta 6 sub-kategori, penanda stok menipis, validasi server-side termasuk keunikan nama barang).
   - Pencatatan transaksi masuk/keluar manual, verifikasi (*Setujui* / *Tolak*) antrean pengajuan mitra dengan pembaruan stok otomatis, pembaruan status pengiriman keluar (`Diverifikasi` → `Dikirim` → `Diterima`), AJAX Live Search, dan paginasi Bootstrap 5.
2. **Manajer Operasional (`/manajer/*`)**
   - **Dashboard Analitik Bisnis:** 4 kartu indikator agregasi dari Model (`COUNT`, `SUM`, `AVG`, `GROUP BY`), 3 grafik interaktif Chart.js, filter rentang tanggal penuh (`Dari Tanggal` – `Sampai Tanggal`), serta penanganan pesan apabila data pada periode terpilih kosong.
   - **Prediksi Stok SMA:** Peramalan kebutuhan stok bulan berikutnya untuk seluruh produk maupun per produk ($n = 2, 3, 4$), grafik perbandingan Aktual vs Prediksi, metrik evaluasi **MAD** dan **MAPE**, serta rekomendasi pengadaan (*Stok Aman* / *Saran Restok*).
   - **Laporan Resmi & Ekspor CSV:** Filter multi-kriteria, cetak PDF **Inventory Summary** (grid 2×2 + blok tanda tangan Manajer Operasional di pojok kanan bawah setiap halaman), dan ekspor berkas `.csv`.
3. **Supplier / Pihak Pabrik (`/supplier/*`)**
   - Pemantauan sisa stok khusus produk milik perusahaan Supplier terkait.
   - Pengajuan **Pasok Stok Baru** (dengan tanggal kedaluwarsa) dan **Tarik Stok / Retur** (dengan validasi batas stok) ke antrean verifikasi Admin beserta riwayat status berpaginasi.
4. **Distributor (`/distributor/*`)**
   - Katalog ketersediaan stok gudang secara *real-time* dan formulir **Request Pesanan** dengan validasi kecukupan stok.
   - Halaman **Lacak Paket** dengan indikator progres 4 tahap (`Menunggu` → `Diverifikasi` → `Dikirim` → `Diterima`) dan filter status.

---

## Struktur Basis Data & Folder MVC

Basis data `gudang_xyz` terdiri dari 5 tabel relasional yang saling terhubung melalui *foreign key*: `users`, `kategori_barang`, `sub_kategori_barang`, `barang`, dan `transaksi`.

```text
app/
├── Http/
│   ├── Controllers/        # AuthController, AdminController, BarangController,
│   │                       # TransaksiController, ManajerController,
│   │                       # SupplierController, DistributorController
│   └── Middleware/         # RoleMiddleware.php (pembatasan 4 peran)
├── Models/                 # User, KategoriBarang, SubKategoriBarang, Barang, Transaksi
database/
├── migrations/             # Skema 5 tabel relasional & foreign key
├── seeders/                # 11 akun, 2 kategori, 6 sub-kategori, 10 produk, 46 transaksi (6 bulan)
└── gudang_xyz.sql          # Berkas dump SQL cadangan (opsional)
resources/views/
├── layouts/app.blade.php   # Template antarmuka bersama
├── auth/                   # Halaman login 4 kredensial
├── admin/                  # Dashboard, CRUD barang, transaksi & tabel parsial AJAX
├── manajer/                # Dashboard analitik, prediksi SMA, laporan cetak & CSV
├── supplier/               # Dashboard & riwayat pengajuan stok
└── distributor/            # Dashboard katalog, request pesanan & lacak paket
routes/web.php              # Pengelompokan rute per middleware peran
```

---

## Prasyarat Sistem

- **PHP** >= 8.2 *(dikembangkan pada PHP 8.4)* dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`
- **Composer** >= 2.x
- **MySQL / MariaDB** (melalui Laragon atau XAMPP)
- **Git** *(opsional, jika mengunduh lewat `git clone`)*

---

## Panduan Instalasi & Menjalankan Aplikasi

1. **Unduh kode sumber** (melalui Git atau ekstrak berkas ZIP):
   ```bash
   git clone [https://github.com/Irsyad-146/UAS_PEMWEB2026.git](https://github.com/Irsyad-146/UAS_PEMWEB2026.git)
   cd UAS_PEMWEB2026
   ```

2. **Pasang seluruh dependensi PHP melalui Composer:**
   ```bash
   composer install
   ```

3. **Salin berkas konfigurasi lingkungan dan buat *application key*:**
   - Windows (Command Prompt / PowerShell):
     ```powershell
     copy .env.example .env
     php artisan key:generate
     ```
   - Linux / macOS / Git Bash:
     ```bash
     cp .env.example .env
     php artisan key:generate
     ```

4. **Buat basis data MySQL dan sesuaikan `.env`:**
   - Nyalakan layanan MySQL (Laragon/XAMPP) lalu buat basis data kosong bernama **`gudang_xyz`**.
   - Pastikan konfigurasi koneksi pada `.env` sudah sesuai:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=gudang_xyz
     DB_USERNAME=root
     DB_PASSWORD=
     ```

5. **Inisialisasi tabel dan data awal** *(pilih salah satu metode)*:
   - **Metode A — Migration & Seeder (Disarankan):**
     ```bash
     php artisan migrate:fresh --seed
     ```
   - **Metode B — Impor SQL Cadangan:**
     Impor berkas `database/gudang_xyz.sql` ke dalam database `gudang_xyz` melalui phpMyAdmin atau HeidiSQL.

6. **Jalankan server pengembangan lokal:**
   ```bash
   php artisan serve
   ```
   Buka peramban web dan akses **`http://127.0.0.1:8000`**.

---

## Akun Pengujian (4 Peran)

Seluruh daftar 11 akun pengguna lengkap tersimpan pada berkas `database/seeders/UserSeeder.php`. Berikut akun utama untuk pengujian tiap peran:

| Peran | Username | Email | Password | Kode Akses |
| :--- | :--- | :--- | :--- | :--- |
| **Admin Gudang** | `andika_admin` | `DikaAlif@gmail.com` | `admin123` | `ADM-XYZ-2026` |
| **Manajer Operasional** | `manajerara091`| `rarawr@gmail.com` | `manajer123` | `MJR-XYZ-2026` |
| **Supplier (PT Indofood)** | `indofoodmaster1` | `indofoodcbpsuksesmakmur@yahoo.com` | `supplier123` | `SUP-INDF-2026` |
| **Distributor (PT Enseval)** | `ensevalmaster01` | `ensevalputeramegatrading@gmail.com` | `distributor123` | `DST-ENSV-2026` |

---

## Pemeliharaan & Troubleshooting Singkat

- **Mengembalikan data ke kondisi awal yang bersih** (menghapus data uji coba agar kembali ke 46 transaksi awal):
  ```bash
  php artisan migrate:fresh --seed
  ```
- **Membersihkan cache rute, konfigurasi, atau view** jika perubahan tampilan tidak langsung muncul:
  ```bash
  php artisan optimize:clear
  ```
