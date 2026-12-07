<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Services\AuditLogService;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StokController extends Controller
{
    public function index(Request $request): View
    {
        $query = Barang::with(['kategori', 'satuan', 'lokasi'])
            ->withSum(['barangKeluars as pending_keluar_sum' => fn ($q) => $q->where('status', 'Menunggu')], 'jumlah');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        if ($kategoriId = $request->input('kategori_id')) {
            $query->where('kategori_id', $kategoriId);
        }

        if ($lokasiId = $request->input('lokasi_id')) {
            $query->where('lokasi_id', $lokasiId);
        }

        if ($status = $request->input('status')) {
            if ($status === 'menipis') {
                $query->whereColumn('stok', '<=', 'stok_minimum');
            } elseif ($status === 'aman') {
                $query->whereColumn('stok', '>', 'stok_minimum');
            }
        }

        $allowedSorts = ['kode', 'nama', 'stok', 'stok_minimum', 'updated_at'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'stok';
        $dir = $request->input('dir') === 'desc' ? 'desc' : 'asc';

        $barangs = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();
        $kategoris = Kategori::orderBy('nama')->get();
        $lokasis = Lokasi::orderBy('nama_gudang')->get();

        return view('stok.index', compact('barangs', 'kategoris', 'lokasis'));
    }

    public function updateMinimum(Request $request, Barang $barang): RedirectResponse
    {
        $validated = $request->validate([
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ]);

        $old = ['stok_minimum' => $barang->stok_minimum];
        $barang->update(['stok_minimum' => $validated['stok_minimum']]);

        NotifikasiService::checkStokMenipis($barang);
        AuditLogService::log('Update', 'Manajemen Stok', "Mengubah stok minimum {$barang->nama} menjadi {$barang->stok_minimum}.", $barang->id, $old, ['stok_minimum' => $barang->stok_minimum]);

        return back()->with('success', "Stok minimum untuk {$barang->nama} berhasil diperbarui.");
    }
}
