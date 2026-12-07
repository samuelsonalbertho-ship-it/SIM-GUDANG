<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\KartuStok;
use App\Models\Pengaturan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    private function buildQuery(Request $request): array
    {
        $jenis = $request->input('jenis', 'stok');
        if (! in_array($jenis, ['stok', 'masuk', 'keluar', 'mutasi'], true)) {
            $jenis = 'stok';
        }

        $search = trim((string) $request->input('search'));
        $tanggalAwal = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        if ($jenis === 'stok') {
            $query = Barang::with(['kategori', 'satuan', 'lokasi']);
            if ($search) {
                $query->where(fn ($q) => $q->where('kode', 'like', "%{$search}%")->orWhere('nama', 'like', "%{$search}%"));
            }
            $sort = in_array($request->input('sort'), ['kode', 'nama', 'stok', 'stok_minimum', 'harga_satuan'], true) ? $request->input('sort') : 'kode';
            $query->orderBy($sort, $request->input('dir') === 'desc' ? 'desc' : 'asc');
        } elseif ($jenis === 'masuk') {
            $query = BarangMasuk::with(['barang.satuan', 'supplier', 'user']);
            if ($search) {
                $query->where(fn ($q) => $q->where('nomor_transaksi', 'like', "%{$search}%")
                    ->orWhereHas('barang', fn ($b) => $b->where('nama', 'like', "%{$search}%")));
            }
            if ($tanggalAwal) {
                $query->whereDate('tanggal', '>=', $tanggalAwal);
            }
            if ($tanggalAkhir) {
                $query->whereDate('tanggal', '<=', $tanggalAkhir);
            }
            $sort = in_array($request->input('sort'), ['nomor_transaksi', 'tanggal', 'jumlah', 'total_harga'], true) ? $request->input('sort') : 'tanggal';
            $query->orderBy($sort, $dir);
        } elseif ($jenis === 'keluar') {
            $query = BarangKeluar::with(['barang.satuan', 'user', 'approver']);
            if ($search) {
                $query->where(fn ($q) => $q->where('nomor_transaksi', 'like', "%{$search}%")
                    ->orWhere('tujuan', 'like', "%{$search}%")
                    ->orWhereHas('barang', fn ($b) => $b->where('nama', 'like', "%{$search}%")));
            }
            if ($tanggalAwal) {
                $query->whereDate('tanggal', '>=', $tanggalAwal);
            }
            if ($tanggalAkhir) {
                $query->whereDate('tanggal', '<=', $tanggalAkhir);
            }
            $sort = in_array($request->input('sort'), ['nomor_transaksi', 'tanggal', 'jumlah', 'status'], true) ? $request->input('sort') : 'tanggal';
            $query->orderBy($sort, $dir);
        } else {
            $query = KartuStok::with(['barang.satuan', 'user']);
            if ($search) {
                $query->where(fn ($q) => $q->where('referensi_nomor', 'like', "%{$search}%")
                    ->orWhereHas('barang', fn ($b) => $b->where('nama', 'like', "%{$search}%")));
            }
            if ($tanggalAwal) {
                $query->whereDate('created_at', '>=', $tanggalAwal);
            }
            if ($tanggalAkhir) {
                $query->whereDate('created_at', '<=', $tanggalAkhir);
            }
            $sort = in_array($request->input('sort'), ['created_at', 'jenis', 'jumlah'], true) ? $request->input('sort') : 'created_at';
            $query->orderBy($sort, $dir);
        }

        return [$jenis, $query, $tanggalAwal, $tanggalAkhir];
    }

    public function index(Request $request): View
    {
        [$jenis, $query, $tanggalAwal, $tanggalAkhir] = $this->buildQuery($request);
        $records = $query->paginate(15)->withQueryString();

        return view('laporan.index', compact('jenis', 'records', 'tanggalAwal', 'tanggalAkhir'));
    }

    public function exportPdf(Request $request): Response
    {
        [$jenis, $query, $tanggalAwal, $tanggalAkhir] = $this->buildQuery($request);
        $records = $query->get();
        $companyName = Pengaturan::getValue('nama_perusahaan', 'PT Nusantara Logistik Gudang');
        $companyAddress = Pengaturan::getValue('alamat_perusahaan', '');

        $pdf = Pdf::loadView('laporan.pdf', compact('jenis', 'records', 'tanggalAwal', 'tanggalAkhir', 'companyName', 'companyAddress'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("laporan-{$jenis}-" . date('Ymd-His') . '.pdf');
    }

    public function exportExcel(Request $request): Response
    {
        [$jenis, $query, $tanggalAwal, $tanggalAkhir] = $this->buildQuery($request);
        $records = $query->get();
        $companyName = Pengaturan::getValue('nama_perusahaan', 'PT Nusantara Logistik Gudang');

        $html = view('laporan.excel', compact('jenis', 'records', 'tanggalAwal', 'tanggalAkhir', 'companyName'))->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"laporan-{$jenis}-" . date('Ymd-His') . '.xls"',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
