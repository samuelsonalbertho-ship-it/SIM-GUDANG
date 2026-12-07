<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth', 'role:Admin,Staf,Manager'])->group(function () {
    // 2. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 1. Profil & Ganti Password Mandiri
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Detail barang (JSON untuk modal Detail Barang + Kartu Stok, bisa diakses semua role dari Manajemen Stok)
    Route::get('/barang/{barang}/detail', [BarangController::class, 'detail'])->name('barang.detail');

    // 11. Manajemen Stok (Read-only untuk Manager, edit min stok hanya Admin & Staf)
    Route::get('/stok', [StokController::class, 'index'])->name('stok.index');

    // 10. Transaksi Barang Keluar (Index & Cetak untuk semua role)
    Route::get('/barang-keluar', [BarangKeluarController::class, 'index'])->name('barang-keluar.index');
    Route::get('/barang-keluar/{barangKeluar}/cetak', [BarangKeluarController::class, 'cetak'])->name('barang-keluar.cetak');

    // 13. Laporan (Index, PDF, Excel)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');

    // 14. Notifikasi
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/{notifikasi}/read', [NotifikasiController::class, 'markRead'])->name('notifikasi.read');
    Route::post('/notifikasi/read-all', [NotifikasiController::class, 'markAllRead'])->name('notifikasi.read-all');

    // === HAK AKSES ADMIN & STAF (CRUD Master, Masuk, Keluar pengajuan, Stok Min, Opname) ===
    Route::middleware('role:Admin,Staf')->group(function () {
        // 4. Master Data Barang
        Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
        Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
        Route::put('/barang/{barang}', [BarangController::class, 'update'])->name('barang.update');
        Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])->name('barang.destroy');

        // 5. Kategori Barang
        Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
        Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

        // 6. Satuan Barang
        Route::get('/satuan', [SatuanController::class, 'index'])->name('satuan.index');
        Route::post('/satuan', [SatuanController::class, 'store'])->name('satuan.store');
        Route::put('/satuan/{satuan}', [SatuanController::class, 'update'])->name('satuan.update');
        Route::delete('/satuan/{satuan}', [SatuanController::class, 'destroy'])->name('satuan.destroy');

        // 7. Data Supplier
        Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
        Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');
        Route::put('/supplier/{supplier}', [SupplierController::class, 'update'])->name('supplier.update');
        Route::delete('/supplier/{supplier}', [SupplierController::class, 'destroy'])->name('supplier.destroy');

        // 8. Data Lokasi / Gudang
        Route::get('/lokasi', [LokasiController::class, 'index'])->name('lokasi.index');
        Route::post('/lokasi', [LokasiController::class, 'store'])->name('lokasi.store');
        Route::put('/lokasi/{lokasi}', [LokasiController::class, 'update'])->name('lokasi.update');
        Route::delete('/lokasi/{lokasi}', [LokasiController::class, 'destroy'])->name('lokasi.destroy');

        // 9. Transaksi Barang Masuk
        Route::get('/barang-masuk', [BarangMasukController::class, 'index'])->name('barang-masuk.index');
        Route::post('/barang-masuk', [BarangMasukController::class, 'store'])->name('barang-masuk.store');
        Route::put('/barang-masuk/{barangMasuk}', [BarangMasukController::class, 'update'])->name('barang-masuk.update');
        Route::delete('/barang-masuk/{barangMasuk}', [BarangMasukController::class, 'destroy'])->name('barang-masuk.destroy');
        Route::get('/barang-masuk/{barangMasuk}/cetak', [BarangMasukController::class, 'cetak'])->name('barang-masuk.cetak');

        // 10. Pengajuan Barang Keluar (Tambah/Edit/Hapus)
        Route::post('/barang-keluar', [BarangKeluarController::class, 'store'])->name('barang-keluar.store');
        Route::put('/barang-keluar/{barangKeluar}', [BarangKeluarController::class, 'update'])->name('barang-keluar.update');
        Route::delete('/barang-keluar/{barangKeluar}', [BarangKeluarController::class, 'destroy'])->name('barang-keluar.destroy');

        // 11. Atur Stok Minimum
        Route::patch('/stok/{barang}/minimum', [StokController::class, 'updateMinimum'])->name('stok.minimum');

        // 12. Stock Opname
        Route::get('/stock-opname', [StockOpnameController::class, 'index'])->name('stock-opname.index');
        Route::post('/stock-opname', [StockOpnameController::class, 'store'])->name('stock-opname.store');
        Route::get('/stock-opname/{stockOpname}', [StockOpnameController::class, 'show'])->name('stock-opname.show');
        Route::post('/stock-opname/{stockOpname}/details', [StockOpnameController::class, 'saveDetails'])->name('stock-opname.save-details');
        Route::post('/stock-opname/{stockOpname}/confirm', [StockOpnameController::class, 'confirm'])->name('stock-opname.confirm');
        Route::delete('/stock-opname/{stockOpname}', [StockOpnameController::class, 'destroy'])->name('stock-opname.destroy');
    });

    // === HAK AKSES APPROVAL BARANG KELUAR (Hanya Manager & Admin) ===
    Route::middleware('role:Admin,Manager')->group(function () {
        Route::post('/barang-keluar/{barangKeluar}/approve', [BarangKeluarController::class, 'approve'])->name('barang-keluar.approve');
        Route::post('/barang-keluar/{barangKeluar}/reject', [BarangKeluarController::class, 'reject'])->name('barang-keluar.reject');
    });

    // === HAK AKSES KHUSUS ADMIN ===
    Route::middleware('role:Admin')->group(function () {
        // 3. Manajemen Pengguna
        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
        Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
        Route::put('/pengguna/{pengguna}', [PenggunaController::class, 'update'])->name('pengguna.update');
        Route::delete('/pengguna/{pengguna}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');

        // 15. Audit Log (Read-Only)
        Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit-log.index');

        // 16. Pengaturan Sistem
        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
        Route::get('/pengaturan/backup', [PengaturanController::class, 'backup'])->name('pengaturan.backup');
    });
});

require __DIR__.'/auth.php';
