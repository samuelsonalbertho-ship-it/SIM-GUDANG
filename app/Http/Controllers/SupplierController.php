<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Services\AuditLogService;
use App\Services\CodeGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(Request $request): View
    {
        $query = Supplier::withCount('barangMasuks');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('kontak_person', 'like', "%{$search}%")
                    ->orWhere('telepon', 'like', "%{$search}%");
            });
        }

        if ($request->input('filter_transaksi') === 'ada') {
            $query->has('barangMasuks');
        } elseif ($request->input('filter_transaksi') === 'kosong') {
            $query->doesntHave('barangMasuks');
        }

        $allowedSorts = ['kode', 'nama', 'kontak_person', 'telepon', 'barang_masuks_count', 'created_at'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'kode';
        $dir = $request->input('dir') === 'desc' ? 'desc' : 'asc';

        $suppliers = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

        return view('supplier.index', compact('suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kontak_person' => ['nullable', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama.required' => 'Nama supplier wajib diisi.',
        ]);

        $kode = CodeGeneratorService::generateMasterCode('suppliers', 'kode', 'SUP');

        $supplier = Supplier::create(array_merge($validated, ['kode' => $kode]));

        AuditLogService::log('Create', 'Data Supplier', "Menambahkan supplier {$supplier->nama} ({$supplier->kode}).", $supplier->id, null, $supplier->toArray());

        return back()->with('success', "Supplier {$supplier->nama} ({$supplier->kode}) berhasil ditambahkan.");
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kontak_person' => ['nullable', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:1000'],
        ]);

        $old = $supplier->toArray();
        $supplier->update($validated);

        AuditLogService::log('Update', 'Data Supplier', "Memperbarui supplier {$supplier->nama} ({$supplier->kode}).", $supplier->id, $old, $supplier->fresh()->toArray());

        return back()->with('success', "Supplier {$supplier->nama} berhasil diperbarui.");
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        if ($supplier->barangMasuks()->exists()) {
            return back()->with('error', 'Supplier tidak dapat dihapus karena memiliki riwayat transaksi barang masuk.');
        }

        $old = $supplier->toArray();
        $nama = $supplier->nama;
        $id = $supplier->id;
        $supplier->delete();

        AuditLogService::log('Delete', 'Data Supplier', "Menghapus supplier {$nama}.", $id, $old, null);

        return back()->with('success', "Supplier {$nama} berhasil dihapus.");
    }
}
