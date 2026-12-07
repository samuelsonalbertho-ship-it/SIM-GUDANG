<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\StockOpname;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimGudangTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_seeder_creates_expected_data(): void
    {
        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('kategoris', 5);
        $this->assertDatabaseCount('satuans', 4);
        $this->assertDatabaseCount('suppliers', 5);
        $this->assertDatabaseCount('lokasis', 3);
        $this->assertDatabaseCount('barangs', 20);
        $this->assertDatabaseCount('barang_masuks', 10);
        $this->assertDatabaseCount('barang_keluars', 10);
        $this->assertEquals(7, BarangKeluar::where('status', 'Disetujui')->count());
        $this->assertEquals(3, BarangKeluar::where('status', 'Menunggu')->count());
        $this->assertDatabaseCount('stock_opnames', 2);
        $this->assertEquals(1, StockOpname::where('status', 'Selesai')->count());
        $this->assertEquals(1, StockOpname::where('status', 'Draft')->count());
    }

    public function test_role_access_control_enforced_with_403(): void
    {
        $admin = User::where('email', 'admin@gudang.com')->firstOrFail();
        $staf = User::where('email', 'staf@gudang.com')->firstOrFail();
        $manager = User::where('email', 'manager@gudang.com')->firstOrFail();

        // Admin can access Pengguna, Audit Log, Pengaturan
        $this->actingAs($admin)->get('/pengguna')->assertOk();
        $this->actingAs($admin)->get('/audit-log')->assertOk();
        $this->actingAs($admin)->get('/pengaturan')->assertOk();

        // Staf gets 403 on Pengguna, Audit Log, Pengaturan, and Approve/Reject
        $this->actingAs($staf)->get('/pengguna')->assertStatus(403);
        $this->actingAs($staf)->get('/audit-log')->assertStatus(403);
        $this->actingAs($staf)->get('/pengaturan')->assertStatus(403);

        $pending = BarangKeluar::where('status', 'Menunggu')->firstOrFail();
        $this->actingAs($staf)->post("/barang-keluar/{$pending->id}/approve")->assertStatus(403);

        // Manager can view Dashboard, Stok, Laporan, Notifikasi, Barang Keluar
        $this->actingAs($manager)->get('/dashboard')->assertOk();
        $this->actingAs($manager)->get('/stok')->assertOk();
        $this->actingAs($manager)->get('/laporan')->assertOk();
        $this->actingAs($manager)->get('/notifikasi')->assertOk();
        $this->actingAs($manager)->get('/barang-keluar')->assertOk();

        // Manager gets 403 on Master Data / Tambah / Edit / Hapus
        $this->actingAs($manager)->get('/barang')->assertStatus(403);
        $this->actingAs($manager)->post('/barang-keluar', [])->assertStatus(403);
    }

    public function test_barang_keluar_anti_minus_and_approval_flow(): void
    {
        $staf = User::where('email', 'staf@gudang.com')->firstOrFail();
        $manager = User::where('email', 'manager@gudang.com')->firstOrFail();
        $barang = Barang::where('kode', 'BRG-002')->firstOrFail();

        $sisaEfektif = $barang->sisa_stok_efektif;

        // Ajukan melebihi sisa stok efektif -> ditolak dengan stock_error
        $resFail = $this->actingAs($staf)->post('/barang-keluar', [
            'tanggal' => date('Y-m-d'),
            'barang_id' => $barang->id,
            'jumlah' => $sisaEfektif + 5,
            'tujuan' => 'Uji Melebihi Stok',
        ]);
        $resFail->assertSessionHas('stock_error');

        // Ajukan sesuai sisa stok -> status Menunggu, stok fisik belum berkurang
        $stokSebelum = $barang->stok;
        $this->actingAs($staf)->post('/barang-keluar', [
            'tanggal' => date('Y-m-d'),
            'barang_id' => $barang->id,
            'jumlah' => 2,
            'tujuan' => 'Divisi Operasional',
        ])->assertSessionHas('success');

        $this->assertEquals($stokSebelum, $barang->fresh()->stok);

        $bk = BarangKeluar::latest('id')->firstOrFail();
        $this->assertEquals('Menunggu', $bk->status);

        // Manager approve -> stok berkurang
        $this->actingAs($manager)->post("/barang-keluar/{$bk->id}/approve", [
            'catatan_approval' => 'OK',
        ])->assertSessionHas('success');

        $this->assertEquals('Disetujui', $bk->fresh()->status);
        $this->assertEquals($stokSebelum - 2, $barang->fresh()->stok);
    }

    public function test_laporan_pdf_and_excel_export(): void
    {
        $manager = User::where('email', 'manager@gudang.com')->firstOrFail();

        $this->actingAs($manager)->get('/laporan/pdf?jenis=stok')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($manager)->get('/laporan/excel?jenis=masuk')
            ->assertOk();
    }
}
