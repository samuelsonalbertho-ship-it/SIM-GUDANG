# SIM Gudang — Sistem Informasi Inventory Gudang

Aplikasi manajemen inventaris gudang berbasis **Laravel 11 + PostgreSQL + Blade + Tailwind CSS + Alpine.js**.

## Fitur Utama (16 Modul)
1. **Autentikasi & Keamanan**: Login (rate limiting 5x gagal), Logout dengan modal konfirmasi, Lupa Password via SMTP Gmail (masa berlaku link 60 menit), Ganti Password mandiri, pengecekan status user `Aktif`, serta middleware hak akses 3 aktor (`Admin`, `Staf`, `Manager`).
2. **Dashboard**: 4 kartu statistik, grafik batang Barang Masuk vs Keluar 6 bulan terakhir, widget Stok Menipis, dan tabel Transaksi Terbaru.
3. **Manajemen Pengguna** *(Admin)*: CRUD user, role, status `Aktif`/`Nonaktif`, pencatatan `last_login_at`.
4. **Master Data Barang**: Kode otomatis (`BRG-001`), upload foto + fallback gambar lokal default, modal detail & kartu stok.
5. **Kategori Barang**: Kode otomatis (`KTG-001`) + jumlah barang.
6. **Satuan Barang**: Kode otomatis (`SAT-001`) + jumlah barang.
7. **Data Supplier**: Kode otomatis (`SUP-001`) & kontak lengkap.
8. **Data Lokasi / Gudang**: Kode otomatis (`LOK-001`), rak, kapasitas, dan progress bar kapasitas terpakai.
9. **Transaksi Barang Masuk**: Nomor otomatis (`BM-YYYY-001`), stok otomatis bertambah, mutasi kartu stok tercatat, cetak bukti.
10. **Transaksi Barang Keluar**: Nomor otomatis (`BK-YYYY-001`), pengajuan oleh Staf (`Menunggu`), persetujuan (`Disetujui`/`Ditolak`) oleh Manager, validasi stok efektif anti-minus, transaksi diproses terkunci, cetak bukti.
11. **Manajemen Stok**: Pantau stok sistem vs minimum, status Aman/Menipis, atur stok minimum, kartu stok.
12. **Stock Opname**: Nomor otomatis (`SO-YYYY-001`), lembar opname per lokasi, hitung selisih otomatis, konfirmasi penyesuaian stok.
13. **Laporan**: Laporan Stok, Barang Masuk, Barang Keluar, dan Mutasi Kartu Stok; Export PDF (`barryvdh/laravel-dompdf`), Export Excel (`.xls`), dan Print.
14. **Notifikasi**: Otomatis saat stok menipis, transaksi baru, dan hasil approval Manager.
15. **Audit Log** *(Admin, Read-Only)*: Pencatatan otomatis aktivitas penting beserta data lama/baru JSON dan IP Address.
16. **Pengaturan Sistem** *(Admin)*: 4 Tab (Umum, Stok & Notifikasi, Keamanan, Backup Database).

---

## Panduan Instalasi

### Prasyarat
- PHP >= 8.2 (ekstensi `pdo_pgsql`, `pgsql`, `gd`, `fileinfo`, `mbstring`, `openssl`, `zip` aktif)
- Composer
- PostgreSQL >= 14
- Node.js & npm (opsional jika ingin compile ulang aset Vite)

### Langkah Instalasi
```bash
# 1. Ekstrak project dan masuk ke direktori
cd sim-gudang

# 2. Install dependensi PHP
composer install

# 3. Salin file environment
cp .env.example .env

# 4. Generate application key
php artisan key:generate
```

### Konfigurasi Database PostgreSQL
Buat database kosong di PostgreSQL bernama `sim_gudang`, lalu sesuaikan kredensial di `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sim_gudang
DB_USERNAME=postgres
DB_PASSWORD=password_postgres_anda
```

### Migrasi, Seeder, Storage Link, & Menjalankan Server
```bash
# Jalankan migrasi dan data dummy seeder
php artisan migrate --seed

# Buat symbolic link untuk foto barang
php artisan storage:link

# Jalankan server lokal
php artisan serve
```
Buka browser di `http://127.0.0.1:8000`.

### Akun Demo Default
| Role | Email | Kata Sandi |
|------|-------|------------|
| **Admin** | `admin@gudang.com` | `admin123` |
| **Staf** | `staf@gudang.com` | `staf123` |
| **Manager** | `manager@gudang.com` | `manager123` |

---

## Cara Membuat App Password Google untuk Fitur Lupa Password
Gmail tidak lagi mengizinkan login SMTP menggunakan kata sandi akun biasa. Ikuti langkah berikut untuk membuat **App Password**:
1. Buka [Google Account Security](https://myaccount.google.com/security).
2. Aktifkan **2-Step Verification (Verifikasi 2 Langkah)** jika belum aktif.
3. Setelah aktif, buka halaman **App Passwords** (bisa dicari di kolom pencarian Akun Google: *"App passwords"* / *"Sandi aplikasi"*).
4. Beri nama aplikasi, misalnya `SIM Gudang`, lalu klik **Create**.
5. Salin 16 karakter sandi aplikasi yang muncul (tanpa spasi).
6. Masukkan ke file `.env`:
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=emailanda@gmail.com
   MAIL_PASSWORD=16_karakter_app_password
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS="emailanda@gmail.com"
   MAIL_FROM_NAME="SIM Gudang"
   ```
7. Jalankan `php artisan config:clear` agar konfigurasi terbaru terbaca.
