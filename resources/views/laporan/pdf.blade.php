<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan {{ strtoupper($jenis) }} - SIMINV</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { border-bottom: 2px solid #0F172A; padding-bottom: 10px; margin-bottom: 16px; }
        .title { font-size: 16px; font-weight: bold; color: #0F172A; margin: 0; }
        .sub { font-size: 10px; color: #64748b; margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background-color: #0F172A; color: #ffffff; font-size: 10px; text-transform: uppercase; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <p class="title">LAPORAN {{ strtoupper($jenis) }} - {{ $companyName }}</p>
        <p class="sub">{{ $companyAddress }} | Dicetak: {{ date('d/m/Y H:i') }} @if($tanggalAwal || $tanggalAkhir) | Periode: {{ $tanggalAwal ?: '-' }} s/d {{ $tanggalAkhir ?: '-' }} @endif</p>
    </div>

    <table>
        @if($jenis === 'stok')
            <thead><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Lokasi</th><th class="right">Stok</th><th class="right">Min</th><th class="right">Harga</th></tr></thead>
            <tbody>
                @foreach($records as $r)
                    <tr>
                        <td>{{ $r->kode }}</td><td>{{ $r->nama }}</td><td>{{ $r->kategori->nama }}</td><td>{{ $r->lokasi->nama_gudang }}</td>
                        <td class="right">{{ $r->stok }} {{ $r->satuan->singkatan }}</td><td class="right">{{ $r->stok_minimum }}</td>
                        <td class="right">Rp {{ number_format((float) $r->harga_satuan, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        @elseif($jenis === 'masuk')
            <thead><tr><th>No. Transaksi</th><th>Tanggal</th><th>Barang</th><th>Supplier</th><th class="right">Jumlah</th><th class="right">Total Harga</th></tr></thead>
            <tbody>
                @foreach($records as $r)
                    <tr>
                        <td>{{ $r->nomor_transaksi }}</td><td>{{ $r->tanggal->format('d/m/Y') }}</td><td>{{ $r->barang->nama }}</td>
                        <td>{{ $r->supplier->nama }}</td><td class="right">{{ $r->jumlah }}</td>
                        <td class="right">Rp {{ number_format((float) $r->total_harga, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        @elseif($jenis === 'keluar')
            <thead><tr><th>No. Transaksi</th><th>Tanggal</th><th>Barang</th><th>Tujuan</th><th class="right">Jumlah</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($records as $r)
                    <tr>
                        <td>{{ $r->nomor_transaksi }}</td><td>{{ $r->tanggal->format('d/m/Y') }}</td><td>{{ $r->barang->nama }}</td>
                        <td>{{ $r->tujuan }}</td><td class="right">{{ $r->jumlah }}</td><td>{{ $r->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        @else
            <thead><tr><th>Waktu</th><th>Jenis</th><th>Referensi</th><th>Barang</th><th class="right">Qty</th><th class="right">Sebelum</th><th class="right">Sesudah</th></tr></thead>
            <tbody>
                @foreach($records as $r)
                    <tr>
                        <td>{{ $r->created_at->format('d/m/Y H:i') }}</td><td>{{ $r->jenis }}</td><td>{{ $r->referensi_nomor }}</td>
                        <td>{{ $r->barang->nama }}</td><td class="right">{{ $r->jumlah }}</td><td class="right">{{ $r->stok_sebelum }}</td><td class="right">{{ $r->stok_sesudah }}</td>
                    </tr>
                @endforeach
            </tbody>
        @endif
    </table>
</body>
</html>
