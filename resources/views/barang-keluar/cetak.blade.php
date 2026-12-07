<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Barang Keluar - {{ $barangKeluar->nomor_transaksi }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-white text-slate-900 p-8 max-w-3xl mx-auto">
    <div class="no-print flex justify-between items-center mb-6 pb-4 border-b">
        <a href="{{ route('barang-keluar.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali</a>
        <button onclick="window.print()" class="sim-btn-primary">Cetak / Simpan PDF</button>
    </div>

    <div class="border border-[#D1D5DB] rounded-[10px] p-8">
        <div class="flex justify-between items-start border-b border-slate-200 pb-6 mb-6">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">BUKTI PENGELUARAN BARANG</h1>
                <p class="text-xs text-slate-500 mt-1">{{ \App\Models\Pengaturan::getValue('nama_perusahaan', 'PT Nusantara Logistik Gudang') }}</p>
            </div>
            <div class="text-right">
                <div class="font-mono text-base font-bold text-indigo-700">{{ $barangKeluar->nomor_transaksi }}</div>
                <div class="text-xs text-slate-500 mt-1">Tanggal: {{ $barangKeluar->tanggal->format('d/m/Y') }}</div>
                <div class="text-xs font-bold mt-1">Status: {{ $barangKeluar->status }}</div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div><span class="text-slate-500">Tujuan:</span> <strong>{{ $barangKeluar->tujuan }}</strong></div>
            <div><span class="text-slate-500">Diajukan Oleh:</span> <strong>{{ $barangKeluar->user->name }}</strong></div>
            <div><span class="text-slate-500">Lokasi Asal:</span> <strong>{{ $barangKeluar->barang->lokasi->nama_gudang }} ({{ $barangKeluar->barang->lokasi->rak }})</strong></div>
            <div><span class="text-slate-500">Disetujui Oleh:</span> <strong>{{ $barangKeluar->approver?->name ?? '-' }}</strong></div>
        </div>

        <table class="w-full border border-slate-300 text-sm mb-8">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border border-slate-300 px-3 py-2 text-left">Kode Barang</th>
                    <th class="border border-slate-300 px-3 py-2 text-left">Nama Barang</th>
                    <th class="border border-slate-300 px-3 py-2 text-right">Jumlah Keluar</th>
                    <th class="border border-slate-300 px-3 py-2 text-left">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="border border-slate-300 px-3 py-2 font-mono">{{ $barangKeluar->barang->kode }}</td>
                    <td class="border border-slate-300 px-3 py-2 font-semibold">{{ $barangKeluar->barang->nama }}</td>
                    <td class="border border-slate-300 px-3 py-2 text-right font-bold">{{ number_format($barangKeluar->jumlah) }} {{ $barangKeluar->barang->satuan->singkatan }}</td>
                    <td class="border border-slate-300 px-3 py-2">{{ $barangKeluar->keterangan ?: '-' }}</td>
                </tr>
            </tbody>
        </table>

        <div class="grid grid-cols-2 gap-8 text-center text-xs pt-6">
            <div>
                <p class="mb-14">Diajukan Oleh,</p>
                <p class="font-bold border-t border-slate-400 inline-block px-8 pt-1">{{ $barangKeluar->user->name }}</p>
            </div>
            <div>
                <p class="mb-14">Disetujui Oleh (Manager),</p>
                <p class="font-bold border-t border-slate-400 inline-block px-8 pt-1">{{ $barangKeluar->approver?->name ?? '....................' }}</p>
            </div>
        </div>
    </div>
</body>
</html>
