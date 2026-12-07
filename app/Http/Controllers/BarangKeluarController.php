<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\KartuStok;
use App\Services\AuditLogService;
use App\Services\CodeGeneratorService;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BarangKeluarController extends Controller
{
    public function index(Request $request): View
    {
        $query = BarangKeluar::with(['barang.satuan', 'user', 'approver']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_transaksi', 'like', "%{$search}%")
                    ->orWhere('tujuan', 'like', "%{$search}%")
                    ->orWhereHas('barang', fn ($b) => $b->where('nama', 'like', "%{$search}%")->orWhere('kode', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($tanggal = $request->input('tanggal')) {
            $query->whereDate('tanggal', $tanggal);
        }

        $allowedSorts = ['nomor_transaksi', 'tanggal', 'jumlah', 'status', 'created_at'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $barangKeluars = $query->orderBy($sort, $dir)->orderByDesc('id')->paginate(10)->withQueryString();
        $barangs = Barang::with('satuan')
            ->withSum(['barangKeluars as pending_keluar_sum' => fn ($q) => $q->where('status', 'Menunggu')], 'jumlah')
            ->orderBy('nama')
            ->get();

        return view('barang-keluar.index', compact('barangKeluars', 'barangs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'barang_id' => ['required', 'exists:barangs,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tujuan' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'jumlah.min' => 'Jumlah barang keluar minimal 1.',
            'tujuan.required' => 'Tujuan pengeluaran barang wajib diisi.',
        ]);

        try {
            $transaksi = DB::transaction(function () use ($validated) {
                $barang = Barang::lockForUpdate()->findOrFail($validated['barang_id']);
                $pending = (int) BarangKeluar::where('barang_id', $barang->id)
                    ->where('status', 'Menunggu')
                    ->lockForUpdate()
                    ->sum('jumlah');

                $sisaEfektif = max(0, $barang->stok - $pending);

                if ((int) $validated['jumlah'] > $sisaEfektif) {
                    throw new \RuntimeException("Stok tidak mencukupi, Sisa Stok: {$sisaEfektif}");
                }

                $nomor = CodeGeneratorService::generateTransactionCode('barang_keluars', 'nomor_transaksi', 'BK', (int) date('Y', strtotime($validated['tanggal'])));

                return BarangKeluar::create([
                    'nomor_transaksi' => $nomor,
                    'tanggal' => $validated['tanggal'],
                    'barang_id' => $barang->id,
                    'user_id' => auth()->id(),
                    'jumlah' => $validated['jumlah'],
                    'tujuan' => $validated['tujuan'],
                    'keterangan' => $validated['keterangan'] ?? null,
                    'status' => 'Menunggu',
                ])->load('barang');
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('stock_error', $e->getMessage());
        }

        NotifikasiService::notifyRoles(
            ['Manager', 'Admin'],
            'Pengajuan Barang Keluar Baru',
            "{$transaksi->nomor_transaksi}: Pengajuan {$transaksi->jumlah} {$transaksi->barang->nama} ke {$transaksi->tujuan} menunggu persetujuan.",
            'info',
            route('barang-keluar.index', ['status' => 'Menunggu'])
        );

        AuditLogService::log('Create', 'Barang Keluar', "Mengajukan barang keluar {$transaksi->nomor_transaksi} ({$transaksi->barang->nama} sebanyak {$transaksi->jumlah}).", $transaksi->id, null, $transaksi->toArray());

        return back()->with('success', "Pengajuan barang keluar {$transaksi->nomor_transaksi} berhasil dibuat dan menunggu persetujuan Manager.");
    }

    public function update(Request $request, BarangKeluar $barangKeluar): RedirectResponse
    {
        if ($barangKeluar->isLocked()) {
            return back()->with('error', 'Transaksi yang sudah diproses (Disetujui/Ditolak) terkunci dan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tujuan' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $old = $barangKeluar->toArray();

        try {
            DB::transaction(function () use ($validated, $barangKeluar) {
                $bk = BarangKeluar::lockForUpdate()->findOrFail($barangKeluar->id);
                if ($bk->isLocked()) {
                    throw new \RuntimeException('Transaksi sudah diproses.');
                }

                $barang = Barang::lockForUpdate()->findOrFail($bk->barang_id);
                $otherPending = (int) BarangKeluar::where('barang_id', $barang->id)
                    ->where('status', 'Menunggu')
                    ->where('id', '!=', $bk->id)
                    ->lockForUpdate()
                    ->sum('jumlah');

                $sisaEfektif = max(0, $barang->stok - $otherPending);

                if ((int) $validated['jumlah'] > $sisaEfektif) {
                    throw new \RuntimeException("Stok tidak mencukupi, Sisa Stok: {$sisaEfektif}");
                }

                $bk->update($validated);
            });
        } catch (\RuntimeException $e) {
            return back()->with('stock_error', $e->getMessage());
        }

        AuditLogService::log('Update', 'Barang Keluar', "Memperbarui pengajuan barang keluar {$barangKeluar->nomor_transaksi}.", $barangKeluar->id, $old, $barangKeluar->fresh()->toArray());

        return back()->with('success', "Pengajuan {$barangKeluar->nomor_transaksi} berhasil diperbarui.");
    }

    public function destroy(BarangKeluar $barangKeluar): RedirectResponse
    {
        if ($barangKeluar->isLocked()) {
            return back()->with('error', 'Transaksi yang sudah diproses (Disetujui/Ditolak) terkunci dan tidak dapat dihapus.');
        }

        $old = $barangKeluar->toArray();
        $nomor = $barangKeluar->nomor_transaksi;
        $id = $barangKeluar->id;

        $barangKeluar->delete();

        AuditLogService::log('Delete', 'Barang Keluar', "Menghapus pengajuan barang keluar {$nomor}.", $id, $old, null);

        return back()->with('success', "Pengajuan {$nomor} berhasil dihapus.");
    }

    public function approve(Request $request, BarangKeluar $barangKeluar): RedirectResponse
    {
        $request->validate([
            'catatan_approval' => ['nullable', 'string', 'max:500'],
        ]);

        $old = $barangKeluar->toArray();

        try {
            $result = DB::transaction(function () use ($request, $barangKeluar) {
                $bk = BarangKeluar::lockForUpdate()->findOrFail($barangKeluar->id);
                if ($bk->status !== 'Menunggu') {
                    throw new \RuntimeException('Transaksi ini sudah diproses sebelumnya.');
                }

                $barang = Barang::lockForUpdate()->findOrFail($bk->barang_id);
                if ($barang->stok < $bk->jumlah) {
                    throw new \RuntimeException("Stok tidak mencukupi, Sisa Stok: {$barang->stok}");
                }

                $stokSebelum = $barang->stok;
                $stokSesudah = $stokSebelum - $bk->jumlah;
                $barang->update(['stok' => $stokSesudah]);

                $bk->update([
                    'status' => 'Disetujui',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'catatan_approval' => $request->input('catatan_approval') ?: 'Disetujui',
                ]);

                KartuStok::create([
                    'barang_id' => $barang->id,
                    'user_id' => auth()->id(),
                    'jenis' => 'Keluar',
                    'referensi_nomor' => $bk->nomor_transaksi,
                    'jumlah' => $bk->jumlah,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'keterangan' => "Barang keluar ke {$bk->tujuan} (Disetujui)",
                ]);

                return [$bk, $barang];
            });
        } catch (\RuntimeException $e) {
            return back()->with('stock_error', $e->getMessage());
        }

        [$bk, $barang] = $result;

        NotifikasiService::checkStokMenipis($barang);
        NotifikasiService::notifyUser(
            $bk->user_id,
            'Pengajuan Barang Keluar Disetujui',
            "Pengajuan {$bk->nomor_transaksi} ({$barang->nama} - {$bk->jumlah}) telah disetujui.",
            'success',
            route('barang-keluar.index')
        );

        AuditLogService::log('Approve', 'Barang Keluar', "Menyetujui transaksi barang keluar {$bk->nomor_transaksi} ({$barang->nama} - {$bk->jumlah}).", $bk->id, $old, $bk->fresh()->toArray());

        return back()->with('success', "Transaksi {$bk->nomor_transaksi} berhasil Disetujui. Stok barang telah dikurangi.");
    }

    public function reject(Request $request, BarangKeluar $barangKeluar): RedirectResponse
    {
        $request->validate([
            'catatan_approval' => ['nullable', 'string', 'max:500'],
        ]);

        $old = $barangKeluar->toArray();

        try {
            $bk = DB::transaction(function () use ($request, $barangKeluar) {
                $bk = BarangKeluar::lockForUpdate()->findOrFail($barangKeluar->id);
                if ($bk->status !== 'Menunggu') {
                    throw new \RuntimeException('Transaksi ini sudah diproses sebelumnya.');
                }

                $bk->update([
                    'status' => 'Ditolak',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'catatan_approval' => $request->input('catatan_approval') ?: 'Ditolak oleh Manager',
                ]);

                return $bk->load('barang');
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        NotifikasiService::notifyUser(
            $bk->user_id,
            'Pengajuan Barang Keluar Ditolak',
            "Pengajuan {$bk->nomor_transaksi} ({$bk->barang->nama}) ditolak. Catatan: {$bk->catatan_approval}",
            'danger',
            route('barang-keluar.index')
        );

        AuditLogService::log('Reject', 'Barang Keluar', "Menolak transaksi barang keluar {$bk->nomor_transaksi}.", $bk->id, $old, $bk->fresh()->toArray());

        return back()->with('success', "Transaksi {$bk->nomor_transaksi} telah Ditolak.");
    }

    public function cetak(BarangKeluar $barangKeluar): View
    {
        $barangKeluar->load(['barang.satuan', 'barang.lokasi', 'user', 'approver']);

        return view('barang-keluar.cetak', compact('barangKeluar'));
    }
}
