<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Services\AuditLogService;
use App\Services\CodeGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LokasiController extends Controller
{
    public function index(Request $request): View
    {
        $query = Lokasi::withCount('barangs')->withSum('barangs', 'stok');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama_gudang', 'like', "%{$search}%")
                    ->orWhere('rak', 'like', "%{$search}%");
            });
        }

        if ($gudang = $request->input('gudang')) {
            $query->where('nama_gudang', $gudang);
        }

        $allowedSorts = ['kode', 'nama_gudang', 'rak', 'kapasitas', 'barangs_count', 'created_at'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'kode';
        $dir = $request->input('dir') === 'desc' ? 'desc' : 'asc';

        $lokasis = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();
        $gudangList = Lokasi::select('nama_gudang')->distinct()->orderBy('nama_gudang')->pluck('nama_gudang');

        return view('lokasi.index', compact('lokasis', 'gudangList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_gudang' => ['required', 'string', 'max:255'],
            'rak' => ['required', 'string', 'max:100'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama_gudang.required' => 'Nama gudang wajib diisi.',
            'rak.required' => 'Nama/kode rak wajib diisi.',
            'kapasitas.required' => 'Kapasitas wajib diisi.',
        ]);

        $kode = CodeGeneratorService::generateMasterCode('lokasis', 'kode', 'LOK');

        $lokasi = Lokasi::create(array_merge($validated, ['kode' => $kode]));

        AuditLogService::log('Create', 'Data Lokasi / Gudang', "Menambahkan lokasi {$lokasi->nama_gudang} - {$lokasi->rak} ({$lokasi->kode}).", $lokasi->id, null, $lokasi->toArray());

        return back()->with('success', "Lokasi {$lokasi->nama_gudang} ({$lokasi->kode}) berhasil ditambahkan.");
    }

    public function update(Request $request, Lokasi $lokasi): RedirectResponse
    {
        $validated = $request->validate([
            'nama_gudang' => ['required', 'string', 'max:255'],
            'rak' => ['required', 'string', 'max:100'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $old = $lokasi->toArray();
        $lokasi->update($validated);

        AuditLogService::log('Update', 'Data Lokasi / Gudang', "Memperbarui lokasi {$lokasi->nama_gudang} ({$lokasi->kode}).", $lokasi->id, $old, $lokasi->fresh()->toArray());

        return back()->with('success', "Lokasi {$lokasi->nama_gudang} berhasil diperbarui.");
    }

    public function destroy(Lokasi $lokasi): RedirectResponse
    {
        if ($lokasi->barangs()->exists() || $lokasi->stockOpnames()->exists()) {
            return back()->with('error', 'Lokasi tidak dapat dihapus karena masih terkait dengan barang atau stock opname.');
        }

        $old = $lokasi->toArray();
        $nama = $lokasi->nama_gudang;
        $id = $lokasi->id;
        $lokasi->delete();

        AuditLogService::log('Delete', 'Data Lokasi / Gudang', "Menghapus lokasi {$nama}.", $id, $old, null);

        return back()->with('success', "Lokasi {$nama} berhasil dihapus.");
    }
}
