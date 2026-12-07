<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\KartuStok;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Notifikasi;
use App\Models\Pengaturan;
use App\Models\Satuan;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pengaturan Sistem Default
        $pengaturans = [
            ['key' => 'nama_perusahaan', 'value' => 'PT Nusantara Logistik Gudang', 'group' => 'umum'],
            ['key' => 'alamat_perusahaan', 'value' => 'Jl. Raya Industri No. 88, Kawasan Pergudangan Terpadu, Jakarta Utara 14350', 'group' => 'umum'],
            ['key' => 'telepon_perusahaan', 'value' => '(021) 555-0188', 'group' => 'umum'],
            ['key' => 'zona_waktu', 'value' => 'Asia/Jakarta', 'group' => 'umum'],
            ['key' => 'format_tanggal', 'value' => 'd/m/Y', 'group' => 'umum'],
            ['key' => 'stok_minimum_default', 'value' => '10', 'group' => 'stok'],
            ['key' => 'notifikasi_aktif', 'value' => '1', 'group' => 'stok'],
            ['key' => 'session_timeout', 'value' => '120', 'group' => 'keamanan'],
        ];
        foreach ($pengaturans as $p) {
            Pengaturan::updateOrCreate(['key' => $p['key']], $p);
        }

        // 2. 3 Akun Utama (Admin, Staf, Manager)
        $admin = User::create([
            'name' => 'Samuel',
            'email' => 'admin@gudang.com',
            'role' => 'Admin',
            'status' => 'Aktif',
            'no_hp' => '081234567890',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);

        $staf = User::create([
            'name' => 'Enjel',
            'email' => 'staf@gudang.com',
            'role' => 'Staf',
            'status' => 'Aktif',
            'no_hp' => '081298765432',
            'password' => Hash::make('staf123'),
            'email_verified_at' => now(),
        ]);

        $manager = User::create([
            'name' => 'Cintia',
            'email' => 'manager@gudang.com',
            'role' => 'Manager',
            'status' => 'Aktif',
            'no_hp' => '081355667788',
            'password' => Hash::make('manager123'),
            'email_verified_at' => now(),
        ]);

        // 3. 5 Kategori Barang
        $kategoris = collect([
            ['kode' => 'KTG-001', 'nama' => 'Elektronik & IT', 'deskripsi' => 'Perangkat komputer, jaringan, dan aksesoris elektronik'],
            ['kode' => 'KTG-002', 'nama' => 'Alat Tulis Kantor', 'deskripsi' => 'Perlengkapan administrasi, kertas, dan alat tulis'],
            ['kode' => 'KTG-003', 'nama' => 'Perlengkapan Gudang', 'deskripsi' => 'Pallet, lakban, plastik wrapping, dan alat bantu angkut'],
            ['kode' => 'KTG-004', 'nama' => 'Keselamatan Kerja (K3)', 'deskripsi' => 'Helm proyek, rompi safety, sarung tangan, dan sepatu boot'],
            ['kode' => 'KTG-005', 'nama' => 'Suku Cadang & Perkakas', 'deskripsi' => 'Sparepart mesin, kunci perkakas, dan komponen teknis'],
        ])->map(fn ($item) => Kategori::create($item));

        // 4. 4 Satuan Barang
        $satuans = collect([
            ['kode' => 'SAT-001', 'nama' => 'Unit', 'singkatan' => 'Unit'],
            ['kode' => 'SAT-002', 'nama' => 'Pieces', 'singkatan' => 'Pcs'],
            ['kode' => 'SAT-003', 'nama' => 'Box / Kardus', 'singkatan' => 'Box'],
            ['kode' => 'SAT-004', 'nama' => 'Roll / Gulung', 'singkatan' => 'Roll'],
        ])->map(fn ($item) => Satuan::create($item));

        // 5. 5 Supplier
        $suppliers = collect([
            ['kode' => 'SUP-001', 'nama' => 'PT Mitra Teknologi Jaya', 'kontak_person' => 'Hendra Wijaya', 'telepon' => '021-5432100', 'email' => 'sales@mitrateknologi.co.id', 'alamat' => 'Jl. Mangga Dua Raya No. 12, Jakarta'],
            ['kode' => 'SUP-002', 'nama' => 'CV Sinar Kertas Abadi', 'kontak_person' => 'Dewi Lestari', 'telepon' => '021-6789012', 'email' => 'order@sinarkertas.id', 'alamat' => 'Jl. Bekasi Timur No. 45, Bekasi'],
            ['kode' => 'SUP-003', 'nama' => 'PT Prima Packaging Indo', 'kontak_person' => 'Agus Pratama', 'telepon' => '021-8899776', 'email' => 'info@primapack.co.id', 'alamat' => 'Kawasan Industri Jababeka Blok C-5'],
            ['kode' => 'SUP-004', 'nama' => 'PT Garda Safety Mandiri', 'kontak_person' => 'Rina Kusuma', 'telepon' => '021-7766554', 'email' => 'cs@gardasafety.co.id', 'alamat' => 'Jl. Daan Mogot KM 14, Tangerang'],
            ['kode' => 'SUP-005', 'nama' => 'UD Teknik Perkasa', 'kontak_person' => 'Joko Susilo', 'telepon' => '021-4455667', 'email' => 'ud.perkasa@gmail.com', 'alamat' => 'Jl. Glodok Jaya No. 99, Jakarta Barat'],
        ])->map(fn ($item) => Supplier::create($item));

        // 6. 3 Gudang / Lokasi
        $lokasis = collect([
            ['kode' => 'LOK-001', 'nama_gudang' => 'Gudang Utama A', 'rak' => 'Rak A1 - Elektronik & ATK', 'kapasitas' => 1000, 'keterangan' => 'Gudang ber-AC untuk barang sensitif'],
            ['kode' => 'LOK-002', 'nama_gudang' => 'Gudang Utama B', 'rak' => 'Rak B2 - Packaging & K3', 'kapasitas' => 1500, 'keterangan' => 'Area penyimpanan perlengkapan operasional'],
            ['kode' => 'LOK-003', 'nama_gudang' => 'Gudang Transit C', 'rak' => 'Rak C1 - Perkakas & Sparepart', 'kapasitas' => 800, 'keterangan' => 'Area komponen berat dan perkakas'],
        ])->map(fn ($item) => Lokasi::create($item));

        // 7. 20 Barang
        $barangData = [
            ['BRG-001', 'Scanner Barcode Wireless 2D', 0, 0, 0, 28, 10, 650000],
            ['BRG-002', 'Printer Thermal Resi 80mm', 0, 0, 0, 14, 5, 890000],
            ['BRG-003', 'Laptop Operasional Gudang 14"', 0, 0, 0, 6, 5, 7250000],
            ['BRG-004', 'Mouse Wireless Ergonomis', 0, 1, 0, 35, 10, 145000],
            ['BRG-005', 'Kertas HVS A4 80gr (Rim)', 1, 2, 0, 85, 20, 52000],
            ['BRG-006', 'Spidol Permanen Hitam', 1, 2, 0, 42, 15, 78000],
            ['BRG-007', 'Kertas Label Thermal 100x150mm', 1, 3, 0, 18, 25, 45000], // Menipis
            ['BRG-008', 'Map Ordner Folio Arsip', 1, 1, 0, 60, 15, 24000],
            ['BRG-009', 'Lakban Bening 48mm x 90y', 2, 3, 1, 120, 30, 14500],
            ['BRG-010', 'Stretch Film Wrapping 50cm', 2, 3, 1, 22, 25, 95000], // Menipis
            ['BRG-011', 'Kardus Packing Polos 40x30x30', 2, 1, 1, 240, 50, 12000],
            ['BRG-012', 'Bubble Wrap 125cm x 50m', 2, 3, 1, 15, 10, 135000],
            ['BRG-013', 'Helm Proyek Safety Kuning', 3, 1, 1, 45, 15, 65000],
            ['BRG-014', 'Rompi Safety Reflektif Hijau', 3, 1, 1, 50, 15, 48000],
            ['BRG-015', 'Sarung Tangan Kerja Katun', 3, 2, 1, 8, 12, 55000], // Menipis
            ['BRG-016', 'Sepatu Boot Safety Steel Toe', 3, 1, 1, 20, 8, 285000],
            ['BRG-017', 'Kunci Ring Pas Set 8-24mm', 4, 0, 2, 12, 5, 340000],
            ['BRG-018', 'Bor Listrik Cordless 12V', 4, 0, 2, 9, 4, 780000],
            ['BRG-019', 'Minyak Pelumas Mesin 1L', 4, 1, 2, 30, 10, 85000],
            ['BRG-020', 'Baterai Alkaline AA (Pack 4)', 4, 2, 2, 4, 10, 28000], // Menipis
        ];

        $barangs = collect();
        foreach ($barangData as $row) {
            $barang = Barang::create([
                'kode' => $row[0],
                'nama' => $row[1],
                'kategori_id' => $kategoris[$row[2]]->id,
                'satuan_id' => $satuans[$row[3]]->id,
                'lokasi_id' => $lokasis[$row[4]]->id,
                'stok' => $row[5],
                'stok_minimum' => $row[6],
                'harga_satuan' => $row[7],
                'deskripsi' => 'Item standar operasional gudang: ' . $row[1],
            ]);

            KartuStok::create([
                'barang_id' => $barang->id,
                'user_id' => $admin->id,
                'jenis' => 'Awal',
                'referensi_nomor' => $barang->kode,
                'jumlah' => $barang->stok,
                'stok_sebelum' => 0,
                'stok_sesudah' => $barang->stok,
                'keterangan' => 'Stok awal master data barang',
                'created_at' => now()->subDays(45),
                'updated_at' => now()->subDays(45),
            ]);

            $barangs->push($barang);
        }

        // 8. 10 Transaksi Barang Masuk (tersebar beberapa bulan terakhir agar grafik bagus)
        for ($i = 1; $i <= 10; $i++) {
            $barang = $barangs[($i - 1) * 2];
            $supplier = $suppliers[($i - 1) % 5];
            $jumlah = 10 + ($i * 2);
            $tanggal = now()->subDays((10 - $i) * 14);
            $nomor = 'BM-2026-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT);

            $stokSebelum = $barang->stok;
            $barang->increment('stok', $jumlah);

            BarangMasuk::create([
                'nomor_transaksi' => $nomor,
                'tanggal' => $tanggal->toDateString(),
                'barang_id' => $barang->id,
                'supplier_id' => $supplier->id,
                'user_id' => $staf->id,
                'jumlah' => $jumlah,
                'harga_satuan' => $barang->harga_satuan,
                'total_harga' => $jumlah * $barang->harga_satuan,
                'keterangan' => "Penerimaan rutin dari {$supplier->nama}",
                'created_at' => $tanggal,
                'updated_at' => $tanggal,
            ]);

            KartuStok::create([
                'barang_id' => $barang->id,
                'user_id' => $staf->id,
                'jenis' => 'Masuk',
                'referensi_nomor' => $nomor,
                'jumlah' => $jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSebelum + $jumlah,
                'keterangan' => "Barang masuk dari {$supplier->nama}",
                'created_at' => $tanggal,
                'updated_at' => $tanggal,
            ]);
        }

        // 9. 10 Transaksi Barang Keluar (7 Disetujui, 3 Menunggu)
        $tujuanList = [
            'Divisi Operasional Packing',
            'Cabang Surabaya',
            'Tim Logistik Pengiriman',
            'Divisi Administrasi',
            'Cabang Bandung',
        ];

        for ($i = 1; $i <= 10; $i++) {
            $barang = $barangs[($i - 1) * 2];
            $jumlah = 3 + ($i % 4);
            $isApproved = $i <= 7;
            $tanggal = now()->subDays((10 - $i) * 8);
            $nomor = 'BK-2026-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT);

            if ($isApproved) {
                $stokSebelum = $barang->stok;
                $barang->decrement('stok', $jumlah);

                KartuStok::create([
                    'barang_id' => $barang->id,
                    'user_id' => $manager->id,
                    'jenis' => 'Keluar',
                    'referensi_nomor' => $nomor,
                    'jumlah' => $jumlah,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSebelum - $jumlah,
                    'keterangan' => 'Barang keluar disetujui Manager',
                    'created_at' => $tanggal,
                    'updated_at' => $tanggal,
                ]);
            }

            BarangKeluar::create([
                'nomor_transaksi' => $nomor,
                'tanggal' => $tanggal->toDateString(),
                'barang_id' => $barang->id,
                'user_id' => $staf->id,
                'jumlah' => $jumlah,
                'tujuan' => $tujuanList[($i - 1) % 5],
                'keterangan' => "Permintaan pengeluaran barang #{$i}",
                'status' => $isApproved ? 'Disetujui' : 'Menunggu',
                'approved_by' => $isApproved ? $manager->id : null,
                'approved_at' => $isApproved ? $tanggal->copy()->addHours(2) : null,
                'catatan_approval' => $isApproved ? 'Disetujui sesuai kebutuhan operasional' : null,
                'created_at' => $tanggal,
                'updated_at' => $tanggal,
            ]);
        }

        // 10. 2 Jadwal Stock Opname (1 Selesai, 1 Draft)
        $opname1 = StockOpname::create([
            'nomor_opname' => 'SO-2026-001',
            'tanggal' => now()->subDays(10)->toDateString(),
            'lokasi_id' => $lokasis[0]->id,
            'user_id' => $staf->id,
            'status' => 'Selesai',
            'catatan' => 'Stock opname bulanan Gudang Utama A',
            'completed_at' => now()->subDays(10)->addHours(3),
        ]);

        foreach ($barangs->where('lokasi_id', $lokasis[0]->id) as $b) {
            StockOpnameDetail::create([
                'stock_opname_id' => $opname1->id,
                'barang_id' => $b->id,
                'stok_sistem' => $b->stok,
                'stok_fisik' => $b->stok,
                'selisih' => 0,
                'keterangan' => 'Sesuai fisik',
            ]);
        }

        $opname2 = StockOpname::create([
            'nomor_opname' => 'SO-2026-002',
            'tanggal' => now()->toDateString(),
            'lokasi_id' => $lokasis[1]->id,
            'user_id' => $staf->id,
            'status' => 'Draft',
            'catatan' => 'Jadwal stock opname Gudang Utama B',
        ]);

        foreach ($barangs->where('lokasi_id', $lokasis[1]->id) as $b) {
            StockOpnameDetail::create([
                'stock_opname_id' => $opname2->id,
                'barang_id' => $b->id,
                'stok_sistem' => $b->stok,
                'stok_fisik' => $b->stok,
                'selisih' => 0,
                'keterangan' => null,
            ]);
        }

        // 11. Notifikasi Awal
        foreach ([$admin, $staf, $manager] as $u) {
            Notifikasi::create([
                'user_id' => $u->id,
                'judul' => 'Peringatan Stok Menipis',
                'pesan' => 'Terdapat beberapa barang dengan stok di bawah batas minimum. Segera lakukan pengadaan ulang.',
                'tipe' => 'warning',
                'url' => '/stok?status=menipis',
            ]);

            Notifikasi::create([
                'user_id' => $u->id,
                'judul' => 'Pengajuan Barang Keluar Menunggu Approval',
                'pesan' => 'Terdapat 3 transaksi barang keluar berstatus Menunggu persetujuan Manager.',
                'tipe' => 'info',
                'url' => '/barang-keluar?status=Menunggu',
            ]);
        }

        // 12. Audit Log Awal
        AuditLog::create([
            'user_id' => $admin->id,
            'user_name' => $admin->name,
            'aksi' => 'Create',
            'modul' => 'Seeder',
            'record_id' => null,
            'deskripsi' => 'Inisialisasi data awal SIM Gudang (20 barang, 10 barang masuk, 10 barang keluar, 2 stock opname).',
            'data_lama' => null,
            'data_baru' => ['total_barang' => 20, 'total_user' => 3],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'DatabaseSeeder',
        ]);
    }
}
