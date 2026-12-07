<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KartuStok;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Pengaturan;
use App\Models\Satuan;
use App\Services\AuditLogService;
use App\Services\CodeGeneratorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BarangController extends Controller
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

        $allowedSorts = ['kode', 'nama', 'stok', 'stok_minimum', 'harga_satuan', 'created_at'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'kode';
        $dir = $request->input('dir') === 'desc' ? 'desc' : 'asc';

        $barangs = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();
        $kategoris = Kategori::orderBy('nama')->get();
        $satuans = Satuan::orderBy('nama')->get();
        $lokasis = Lokasi::orderBy('nama_gudang')->get();
        $defaultMinStok = (int) Pengaturan::getValue('stok_minimum_default', 10);

        return view('barang.index', compact('barangs', 'kategoris', 'satuans', 'lokasis', 'defaultMinStok'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'satuan_id' => ['required', 'exists:satuans,id'],
            'lokasi_id' => ['required', 'exists:lokasis,id'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama.required' => 'Nama barang wajib diisi.',
            'foto.image' => 'File foto harus berupa gambar (jpg, jpeg, png, webp).',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('barang', 'public');
        }

        $barang = DB::transaction(function () use ($validated, $fotoPath) {
            $kode = CodeGeneratorService::generateMasterCode('barangs', 'kode', 'BRG');

            $barang = Barang::create([
                'kode' => $kode,
                'nama' => $validated['nama'],
                'kategori_id' => $validated['kategori_id'],
                'satuan_id' => $validated['satuan_id'],
                'lokasi_id' => $validated['lokasi_id'],
                'stok' => $validated['stok'],
                'stok_minimum' => $validated['stok_minimum'],
                'harga_satuan' => $validated['harga_satuan'],
                'foto' => $fotoPath,
                'deskripsi' => $validated['deskripsi'] ?? null,
            ]);

            if ($barang->stok > 0) {
                KartuStok::create([
                    'barang_id' => $barang->id,
                    'user_id' => auth()->id(),
                    'jenis' => 'Awal',
                    'referensi_nomor' => $barang->kode,
                    'jumlah' => $barang->stok,
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $barang->stok,
                    'keterangan' => 'Stok awal saat pembuatan master barang',
                ]);
            }

            return $barang;
        });

        AuditLogService::log('Create', 'Master Data Barang', "Menambahkan barang {$barang->nama} ({$barang->kode}).", $barang->id, null, $barang->toArray());

        return back()->with('success', "Barang {$barang->nama} ({$barang->kode}) berhasil ditambahkan.");
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'satuan_id' => ['required', 'exists:satuans,id'],
            'lokasi_id' => ['required', 'exists:lokasis,id'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ]);

        $old = $barang->toArray();

        if ($request->hasFile('foto')) {
            if ($barang->foto && Storage::disk('public')->exists($barang->foto)) {
                Storage::disk('public')->delete($barang->foto);
            }
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $barang->update($validated);

        AuditLogService::log('Update', 'Master Data Barang', "Memperbarui data barang {$barang->nama} ({$barang->kode}).", $barang->id, $old, $barang->fresh()->toArray());

        return back()->with('success', "Barang {$barang->nama} berhasil diperbarui.");
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        if ($barang->barangMasuks()->exists() || $barang->barangKeluars()->exists()) {
            return back()->with('error', 'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $old = $barang->toArray();
        $nama = $barang->nama;
        $id = $barang->id;

        if ($barang->foto && Storage::disk('public')->exists($barang->foto)) {
            Storage::disk('public')->delete($barang->foto);
        }

        $barang->delete();

        AuditLogService::log('Delete', 'Master Data Barang', "Menghapus barang {$nama}.", $id, $old, null);

        return back()->with('success', "Barang {$nama} berhasil dihapus.");
    }

    public function detail(Barang $barang): JsonResponse
    {
        $barang->load(['kategori', 'satuan', 'lokasi']);
        $kartuStoks = KartuStok::with('user')
            ->where('barang_id', $barang->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(25)
            ->get();

        return response()->json([
            'barang' => [
                'id' => $barang->id,
                'kode' => $barang->kode,
                'nama' => $barang->nama,
                'kategori' => $barang->kategori->nama,
                'satuan' => $barang->satuan->nama . ' (' . $barang->satuan->singkatan . ')',
                'lokasi' => $barang->lokasi->nama_gudang . ' - ' . $barang->lokasi->rak,
                'stok' => $barang->stok,
                'pending_keluar' => $barang->pending_keluar,
                'sisa_efektif' => $barang->sisa_stok_efektif,
                'stok_minimum' => $barang->stok_minimum,
                'harga_satuan' => number_format((float) $barang->harga_satuan, 0, ',', '.'),
                'foto_url' => $barang->foto_url,
                'deskripsi' => $barang->deskripsi ?: '-',
            ],
            'kartu_stoks' => $kartuStoks->map(fn ($k) => [
                'tanggal' => $k->created_at->format('d/m/Y H:i'),
                'jenis' => $k->jenis,
                'referensi' => $k->referensi_nomor,
                'jumlah' => $k->jumlah,
                'stok_sebelum' => $k->stok_sebelum,
                'stok_sesudah' => $k->stok_sesudah,
                'user' => $k->user?->name ?? 'Sistem',
                'keterangan' => $k->keterangan,
            ]),
        ]);
    }
}
