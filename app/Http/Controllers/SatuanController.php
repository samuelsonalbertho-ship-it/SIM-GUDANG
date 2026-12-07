<?php

namespace App\Http\Controllers;

use App\Models\Satuan;
use App\Services\AuditLogService;
use App\Services\CodeGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SatuanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Satuan::withCount('barangs');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('singkatan', 'like', "%{$search}%");
            });
        }

        if ($request->input('filter_barang') === 'ada') {
            $query->has('barangs');
        } elseif ($request->input('filter_barang') === 'kosong') {
            $query->doesntHave('barangs');
        }

        $allowedSorts = ['kode', 'nama', 'singkatan', 'barangs_count', 'created_at'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'kode';
        $dir = $request->input('dir') === 'desc' ? 'desc' : 'asc';

        $satuans = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

        return view('satuan.index', compact('satuans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'singkatan' => ['required', 'string', 'max:20'],
        ], [
            'nama.required' => 'Nama satuan wajib diisi.',
            'singkatan.required' => 'Singkatan satuan wajib diisi.',
        ]);

        $kode = CodeGeneratorService::generateMasterCode('satuans', 'kode', 'SAT');

        $satuan = Satuan::create([
            'kode' => $kode,
            'nama' => $validated['nama'],
            'singkatan' => $validated['singkatan'],
        ]);

        AuditLogService::log('Create', 'Satuan Barang', "Menambahkan satuan {$satuan->nama} ({$satuan->kode}).", $satuan->id, null, $satuan->toArray());

        return back()->with('success', "Satuan {$satuan->nama} ({$satuan->kode}) berhasil ditambahkan.");
    }

    public function update(Request $request, Satuan $satuan): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'singkatan' => ['required', 'string', 'max:20'],
        ]);

        $old = $satuan->toArray();
        $satuan->update($validated);

        AuditLogService::log('Update', 'Satuan Barang', "Memperbarui satuan {$satuan->nama} ({$satuan->kode}).", $satuan->id, $old, $satuan->fresh()->toArray());

        return back()->with('success', "Satuan {$satuan->nama} berhasil diperbarui.");
    }

    public function destroy(Satuan $satuan): RedirectResponse
    {
        if ($satuan->barangs()->exists()) {
            return back()->with('error', 'Satuan tidak dapat dihapus karena masih digunakan oleh data barang.');
        }

        $old = $satuan->toArray();
        $nama = $satuan->nama;
        $id = $satuan->id;
        $satuan->delete();

        AuditLogService::log('Delete', 'Satuan Barang', "Menghapus satuan {$nama}.", $id, $old, null);

        return back()->with('success', "Satuan {$nama} berhasil dihapus.");
    }
}
