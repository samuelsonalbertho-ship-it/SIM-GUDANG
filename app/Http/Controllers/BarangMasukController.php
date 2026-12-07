<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\KartuStok;
use App\Models\Supplier;
use App\Services\AuditLogService;
use App\Services\CodeGeneratorService;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BarangMasukController extends Controller
{
    public function index(Request $request): View
    {
        $query = BarangMasuk::with(['barang.satuan', 'supplier', 'user']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_transaksi', 'like', "%{$search}%")
                    ->orWhereHas('barang', fn ($b) => $b->where('nama', 'like', "%{$search}%")->orWhere('kode', 'like', "%{$search}%"))
                    ->orWhereHas('supplier', fn ($s) => $s->where('nama', 'like', "%{$search}%"));
            });
        }

        if ($supplierId = $request->input('supplier_id')) {
            $query->where('supplier_id', $supplierId);
        }

        if ($tanggal = $request->input('tanggal')) {
            $query->whereDate('tanggal', $tanggal);
        }

        $allowedSorts = ['nomor_transaksi', 'tanggal', 'jumlah', 'total_harga', 'created_at'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'tanggal';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $barangMasuks = $query->orderBy($sort, $dir)->orderByDesc('id')->paginate(10)->withQueryString();
        $barangs = Barang::with('satuan')->orderBy('nama')->get();
        $suppliers = Supplier::orderBy('nama')->get();

        return view('barang-masuk.index', compact('barangMasuks', 'barangs', 'suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'barang_id' => ['required', 'exists:barangs,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'jumlah.min' => 'Jumlah barang masuk minimal 1.',
        ]);

        $transaksi = DB::transaction(function () use ($validated) {
            $barang = Barang::lockForUpdate()->findOrFail($validated['barang_id']);
            $nomor = CodeGeneratorService::generateTransactionCode('barang_masuks', 'nomor_transaksi', 'BM', (int) date('Y', strtotime($validated['tanggal'])));

            $stokSebelum = $barang->stok;
            $stokSesudah = $stokSebelum + (int) $validated['jumlah'];
            $barang->update(['stok' => $stokSesudah]);

            $totalHarga = (int) $validated['jumlah'] * (float) $validated['harga_satuan'];

            $bm = BarangMasuk::create([
                'nomor_transaksi' => $nomor,
                'tanggal' => $validated['tanggal'],
                'barang_id' => $barang->id,
                'supplier_id' => $validated['supplier_id'],
                'user_id' => auth()->id(),
                'jumlah' => $validated['jumlah'],
                'harga_satuan' => $validated['harga_satuan'],
                'total_harga' => $totalHarga,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            KartuStok::create([
                'barang_id' => $barang->id,
                'user_id' => auth()->id(),
                'jenis' => 'Masuk',
                'referensi_nomor' => $nomor,
                'jumlah' => $validated['jumlah'],
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'keterangan' => $validated['keterangan'] ?? 'Transaksi barang masuk',
            ]);

            return $bm->load(['barang', 'supplier']);
        });

        NotifikasiService::notifyRoles(
            ['Admin', 'Manager'],
            'Transaksi Barang Masuk Baru',
            "{$transaksi->nomor_transaksi}: {$transaksi->jumlah} {$transaksi->barang->nama} masuk dari {$transaksi->supplier->nama}.",
            'success',
            route('barang-masuk.index')
        );

        AuditLogService::log('Create', 'Barang Masuk', "Mencatat barang masuk {$transaksi->nomor_transaksi} ({$transaksi->barang->nama} sebanyak {$transaksi->jumlah}).", $transaksi->id, null, $transaksi->toArray());

        return back()->with('success', "Transaksi barang masuk {$transaksi->nomor_transaksi} berhasil disimpan. Stok bertambah.");
    }

    public function update(Request $request, BarangMasuk $barangMasuk): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $old = $barangMasuk->toArray();

        try {
            DB::transaction(function () use ($validated, $barangMasuk) {
                $barang = Barang::lockForUpdate()->findOrFail($barangMasuk->barang_id);
                $delta = (int) $validated['jumlah'] - (int) $barangMasuk->jumlah;

                if ($barang->stok + $delta < 0) {
                    throw new \RuntimeException('Perubahan jumlah tidak dapat dilakukan karena akan membuat stok barang menjadi minus.');
                }

                $stokSebelum = $barang->stok;
                $stokSesudah = $stokSebelum + $delta;
                $barang->update(['stok' => $stokSesudah]);

                $barangMasuk->update([
                    'tanggal' => $validated['tanggal'],
                    'supplier_id' => $validated['supplier_id'],
                    'jumlah' => $validated['jumlah'],
                    'harga_satuan' => $validated['harga_satuan'],
                    'total_harga' => (int) $validated['jumlah'] * (float) $validated['harga_satuan'],
                    'keterangan' => $validated['keterangan'] ?? null,
                ]);

                if ($delta !== 0) {
                    KartuStok::create([
                        'barang_id' => $barang->id,
                        'user_id' => auth()->id(),
                        'jenis' => $delta > 0 ? 'Masuk' : 'Keluar',
                        'referensi_nomor' => $barangMasuk->nomor_transaksi,
                        'jumlah' => abs($delta),
                        'stok_sebelum' => $stokSebelum,
                        'stok_sesudah' => $stokSesudah,
                        'keterangan' => 'Penyesuaian edit transaksi barang masuk',
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        AuditLogService::log('Update', 'Barang Masuk', "Memperbarui transaksi barang masuk {$barangMasuk->nomor_transaksi}.", $barangMasuk->id, $old, $barangMasuk->fresh()->toArray());

        return back()->with('success', "Transaksi {$barangMasuk->nomor_transaksi} berhasil diperbarui.");
    }

    public function destroy(BarangMasuk $barangMasuk): RedirectResponse
    {
        $old = $barangMasuk->toArray();
        $nomor = $barangMasuk->nomor_transaksi;
        $id = $barangMasuk->id;

        try {
            DB::transaction(function () use ($barangMasuk) {
                $barang = Barang::lockForUpdate()->findOrFail($barangMasuk->barang_id);

                if ($barang->stok - $barangMasuk->jumlah < 0) {
                    throw new \RuntimeException('Transaksi tidak dapat dihapus karena stok saat ini lebih kecil dari jumlah barang masuk.');
                }

                $stokSebelum = $barang->stok;
                $stokSesudah = $stokSebelum - $barangMasuk->jumlah;
                $barang->update(['stok' => $stokSesudah]);

                KartuStok::create([
                    'barang_id' => $barang->id,
                    'user_id' => auth()->id(),
                    'jenis' => 'Keluar',
                    'referensi_nomor' => $barangMasuk->nomor_transaksi,
                    'jumlah' => $barangMasuk->jumlah,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'keterangan' => 'Pembatalan/hapus transaksi barang masuk',
                ]);

                $barangMasuk->delete();
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        AuditLogService::log('Delete', 'Barang Masuk', "Menghapus transaksi barang masuk {$nomor}.", $id, $old, null);

        return back()->with('success', "Transaksi {$nomor} berhasil dihapus.");
    }

    public function cetak(BarangMasuk $barangMasuk): View
    {
        $barangMasuk->load(['barang.satuan', 'barang.lokasi', 'supplier', 'user']);

        return view('barang-masuk.cetak', compact('barangMasuk'));
    }
}
