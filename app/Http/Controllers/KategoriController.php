<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Services\AuditLogService;
use App\Services\CodeGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(Request $request): View
    {
        $query = Kategori::withCount('barangs');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->input('filter_barang') === 'ada') {
            $query->has('barangs');
        } elseif ($request->input('filter_barang') === 'kosong') {
            $query->doesntHave('barangs');
        }

        $allowedSorts = ['kode', 'nama', 'barangs_count', 'created_at'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'kode';
        $dir = $request->input('dir') === 'desc' ? 'desc' : 'asc';

        $kategoris = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

        return view('kategori.index', compact('kategoris'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
        ]);

        $kode = CodeGeneratorService::generateMasterCode('kategoris', 'kode', 'KTG');

        $kategori = Kategori::create([
            'kode' => $kode,
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        AuditLogService::log('Create', 'Kategori Barang', "Menambahkan kategori {$kategori->nama} ({$kategori->kode}).", $kategori->id, null, $kategori->toArray());

        return back()->with('success', "Kategori {$kategori->nama} ({$kategori->kode}) berhasil ditambahkan.");
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ]);

        $old = $kategori->toArray();
        $kategori->update($validated);

        AuditLogService::log('Update', 'Kategori Barang', "Memperbarui kategori {$kategori->nama} ({$kategori->kode}).", $kategori->id, $old, $kategori->fresh()->toArray());

        return back()->with('success', "Kategori {$kategori->nama} berhasil diperbarui.");
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->barangs()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data barang.');
        }

        $old = $kategori->toArray();
        $nama = $kategori->nama;
        $id = $kategori->id;
        $kategori->delete();

        AuditLogService::log('Delete', 'Kategori Barang', "Menghapus kategori {$nama}.", $id, $old, null);

        return back()->with('success', "Kategori {$nama} berhasil dihapus.");
    }
}
