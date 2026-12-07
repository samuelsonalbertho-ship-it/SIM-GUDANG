<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KartuStok;
use App\Models\Lokasi;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Services\AuditLogService;
use App\Services\CodeGeneratorService;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockOpnameController extends Controller
{
    public function index(Request $request): View
    {
        $query = StockOpname::with(['lokasi', 'user'])->withCount('details');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_opname', 'like', "%{$search}%")
                    ->orWhere('catatan', 'like', "%{$search}%");
            });
        }

        if ($lokasiId = $request->input('lokasi_id')) {
            $query->where('lokasi_id', $lokasiId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $allowedSorts = ['nomor_opname', 'tanggal', 'status', 'created_at'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $opnames = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();
        $lokasis = Lokasi::orderBy('nama_gudang')->get();

        return view('stock-opname.index', compact('opnames', 'lokasis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'lokasi_id' => ['required', 'exists:lokasis,id'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $barangs = Barang::where('lokasi_id', $validated['lokasi_id'])->orderBy('kode')->get();
        if ($barangs->isEmpty()) {
            return back()->with('error', 'Lokasi/gudang yang dipilih belum memiliki data barang.');
        }

        $opname = DB::transaction(function () use ($validated, $barangs) {
            $nomor = CodeGeneratorService::generateTransactionCode('stock_opnames', 'nomor_opname', 'SO', (int) date('Y', strtotime($validated['tanggal'])));

            $opname = StockOpname::create([
                'nomor_opname' => $nomor,
                'tanggal' => $validated['tanggal'],
                'lokasi_id' => $validated['lokasi_id'],
                'user_id' => auth()->id(),
                'status' => 'Draft',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($barangs as $barang) {
                StockOpnameDetail::create([
                    'stock_opname_id' => $opname->id,
                    'barang_id' => $barang->id,
                    'stok_sistem' => $barang->stok,
                    'stok_fisik' => $barang->stok,
                    'selisih' => 0,
                ]);
            }

            return $opname;
        });

        AuditLogService::log('Create', 'Stock Opname', "Membuat jadwal stock opname {$opname->nomor_opname}.", $opname->id, null, $opname->toArray());

        return redirect()->route('stock-opname.show', $opname)
            ->with('success', "Lembar Stock Opname {$opname->nomor_opname} berhasil dibuat.");
    }

    public function show(StockOpname $stockOpname): View
    {
        $stockOpname->load(['lokasi', 'user', 'details.barang.satuan']);

        return view('stock-opname.show', compact('stockOpname'));
    }

    public function saveDetails(Request $request, StockOpname $stockOpname): RedirectResponse
    {
        if ($stockOpname->status === 'Selesai') {
            return back()->with('error', 'Stock Opname yang sudah selesai tidak dapat diubah.');
        }

        $validated = $request->validate([
            'details' => ['required', 'array'],
            'details.*.id' => ['required', 'exists:stock_opname_details,id'],
            'details.*.stok_fisik' => ['required', 'integer', 'min:0'],
            'details.*.keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated, $stockOpname) {
            foreach ($validated['details'] as $row) {
                $detail = StockOpnameDetail::where('stock_opname_id', $stockOpname->id)
                    ->where('id', $row['id'])
                    ->firstOrFail();

                $barang = Barang::find($detail->barang_id);
                $stokSistem = $barang ? $barang->stok : $detail->stok_sistem;
                $stokFisik = (int) $row['stok_fisik'];

                $detail->update([
                    'stok_sistem' => $stokSistem,
                    'stok_fisik' => $stokFisik,
                    'selisih' => $stokFisik - $stokSistem,
                    'keterangan' => $row['keterangan'] ?? null,
                ]);
            }
        });

        return back()->with('success', 'Data stok fisik berhasil disimpan ke draf opname.');
    }

    public function confirm(Request $request, StockOpname $stockOpname): RedirectResponse
    {
        if ($stockOpname->status === 'Selesai') {
            return back()->with('error', 'Stock Opname ini sudah berstatus Selesai.');
        }

        // Jika form input dikirim bersamaan dengan konfirmasi, simpan dulu
        if ($request->has('details')) {
            $request->validate([
                'details' => ['required', 'array'],
                'details.*.id' => ['required', 'exists:stock_opname_details,id'],
                'details.*.stok_fisik' => ['required', 'integer', 'min:0'],
                'details.*.keterangan' => ['nullable', 'string', 'max:255'],
            ]);
        }

        $adjustedBarang = [];

        DB::transaction(function () use ($request, $stockOpname, &$adjustedBarang) {
            $opname = StockOpname::lockForUpdate()->findOrFail($stockOpname->id);
            if ($opname->status === 'Selesai') {
                return;
            }

            if ($request->has('details')) {
                foreach ($request->input('details', []) as $row) {
                    $detail = StockOpnameDetail::where('stock_opname_id', $opname->id)
                        ->where('id', $row['id'])
                        ->firstOrFail();

                    $barang = Barang::lockForUpdate()->findOrFail($detail->barang_id);
                    $stokSistem = $barang->stok;
                    $stokFisik = (int) $row['stok_fisik'];

                    $detail->update([
                        'stok_sistem' => $stokSistem,
                        'stok_fisik' => $stokFisik,
                        'selisih' => $stokFisik - $stokSistem,
                        'keterangan' => $row['keterangan'] ?? null,
                    ]);
                }
            }

            $details = StockOpnameDetail::where('stock_opname_id', $opname->id)->get();
            foreach ($details as $detail) {
                $barang = Barang::lockForUpdate()->findOrFail($detail->barang_id);
                $stokSebelum = $barang->stok;
                $stokSesudah = $detail->stok_fisik;
                $selisih = $stokSesudah - $stokSebelum;

                if ($selisih !== 0) {
                    $barang->update(['stok' => $stokSesudah]);

                    KartuStok::create([
                        'barang_id' => $barang->id,
                        'user_id' => auth()->id(),
                        'jenis' => 'Opname',
                        'referensi_nomor' => $opname->nomor_opname,
                        'jumlah' => abs($selisih),
                        'stok_sebelum' => $stokSebelum,
                        'stok_sesudah' => $stokSesudah,
                        'keterangan' => "Penyesuaian Stock Opname ({$opname->nomor_opname}): selisih " . ($selisih > 0 ? "+{$selisih}" : $selisih),
                    ]);

                    $adjustedBarang[] = $barang->fresh();
                }
            }

            $opname->update([
                'status' => 'Selesai',
                'completed_at' => now(),
            ]);
        });

        foreach ($adjustedBarang as $b) {
            NotifikasiService::checkStokMenipis($b);
        }

        AuditLogService::log('Opname', 'Stock Opname', "Menyelesaikan Stock Opname {$stockOpname->nomor_opname} dan menyesuaikan stok sistem.", $stockOpname->id);

        return redirect()->route('stock-opname.show', $stockOpname)
            ->with('success', "Stock Opname {$stockOpname->nomor_opname} telah Selesai. Stok sistem & kartu stok telah disesuaikan.");
    }

    public function destroy(StockOpname $stockOpname): RedirectResponse
    {
        if ($stockOpname->status === 'Selesai') {
            return back()->with('error', 'Stock Opname yang sudah selesai tidak dapat dihapus.');
        }

        $nomor = $stockOpname->nomor_opname;
        $id = $stockOpname->id;
        $stockOpname->delete();

        AuditLogService::log('Delete', 'Stock Opname', "Menghapus draf Stock Opname {$nomor}.", $id);

        return redirect()->route('stock-opname.index')->with('success', "Draf Stock Opname {$nomor} berhasil dihapus.");
    }
}
