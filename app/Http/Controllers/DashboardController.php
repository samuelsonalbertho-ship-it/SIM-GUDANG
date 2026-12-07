<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = Carbon::now();

        $totalBarang = Barang::count();
        $totalStokUnit = (int) Barang::sum('stok');
        $barangMasukBulanIni = (int) BarangMasuk::whereYear('tanggal', $now->year)
            ->whereMonth('tanggal', $now->month)
            ->sum('jumlah');
        $barangKeluarBulanIni = (int) BarangKeluar::where('status', 'Disetujui')
            ->whereYear('tanggal', $now->year)
            ->whereMonth('tanggal', $now->month)
            ->sum('jumlah');
        $stokMenipisCount = Barang::whereColumn('stok', '<=', 'stok_minimum')->count();

        // Grafik batang 6 bulan terakhir
        $chartMonths = [];
        $maxChartVal = 1;
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = $now->copy()->subMonths($i);
            $masuk = (int) BarangMasuk::whereYear('tanggal', $monthDate->year)
                ->whereMonth('tanggal', $monthDate->month)
                ->sum('jumlah');
            $keluar = (int) BarangKeluar::where('status', 'Disetujui')
                ->whereYear('tanggal', $monthDate->year)
                ->whereMonth('tanggal', $monthDate->month)
                ->sum('jumlah');

            $maxChartVal = max($maxChartVal, $masuk, $keluar);
            $chartMonths[] = [
                'label' => $monthDate->translatedFormat('M Y'),
                'masuk' => $masuk,
                'keluar' => $keluar,
            ];
        }

        // Widget Stok Menipis
        $stokMenipisItems = Barang::with(['kategori', 'satuan', 'lokasi'])
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->limit(6)
            ->get();

        // Transaksi Terbaru (gabungan masuk & keluar)
        $masukTerbaru = BarangMasuk::with('barang')->latest('tanggal')->latest('id')->limit(5)->get()->map(fn ($m) => [
            'nomor' => $m->nomor_transaksi,
            'tanggal' => $m->tanggal,
            'jenis' => 'Masuk',
            'barang' => $m->barang->nama,
            'jumlah' => $m->jumlah,
            'status' => 'Selesai',
        ]);

        $keluarTerbaru = BarangKeluar::with('barang')->latest('tanggal')->latest('id')->limit(5)->get()->map(fn ($k) => [
            'nomor' => $k->nomor_transaksi,
            'tanggal' => $k->tanggal,
            'jenis' => 'Keluar',
            'barang' => $k->barang->nama,
            'jumlah' => $k->jumlah,
            'status' => $k->status,
        ]);

        $transaksiTerbaru = $masukTerbaru->concat($keluarTerbaru)
            ->sortByDesc('tanggal')
            ->take(8)
            ->values();

        return view('dashboard', compact(
            'totalBarang',
            'totalStokUnit',
            'barangMasukBulanIni',
            'barangKeluarBulanIni',
            'stokMenipisCount',
            'chartMonths',
            'maxChartVal',
            'stokMenipisItems',
            'transaksiTerbaru'
        ));
    }
}
