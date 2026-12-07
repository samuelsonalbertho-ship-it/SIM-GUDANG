<html>
<head><meta charset="utf-8"></head>
<body>
    <h3>LAPORAN {{ strtoupper($jenis) }} - {{ $companyName }}</h3>
    <p>Dicetak: {{ date('d/m/Y H:i') }}</p>
    <table border="1">
        @if($jenis === 'stok')
            <tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Lokasi</th><th>Stok</th><th>Stok Minimum</th><th>Harga Satuan</th></tr>
            @foreach($records as $r)
                <tr><td>{{ $r->kode }}</td><td>{{ $r->nama }}</td><td>{{ $r->kategori->nama }}</td><td>{{ $r->lokasi->nama_gudang }}</td><td>{{ $r->stok }}</td><td>{{ $r->stok_minimum }}</td><td>{{ $r->harga_satuan }}</td></tr>
            @endforeach
        @elseif($jenis === 'masuk')
            <tr><th>No. Transaksi</th><th>Tanggal</th><th>Barang</th><th>Supplier</th><th>Jumlah</th><th>Total Harga</th></tr>
            @foreach($records as $r)
                <tr><td>{{ $r->nomor_transaksi }}</td><td>{{ $r->tanggal->format('Y-m-d') }}</td><td>{{ $r->barang->nama }}</td><td>{{ $r->supplier->nama }}</td><td>{{ $r->jumlah }}</td><td>{{ $r->total_harga }}</td></tr>
            @endforeach
        @elseif($jenis === 'keluar')
            <tr><th>No. Transaksi</th><th>Tanggal</th><th>Barang</th><th>Tujuan</th><th>Jumlah</th><th>Status</th></tr>
            @foreach($records as $r)
                <tr><td>{{ $r->nomor_transaksi }}</td><td>{{ $r->tanggal->format('Y-m-d') }}</td><td>{{ $r->barang->nama }}</td><td>{{ $r->tujuan }}</td><td>{{ $r->jumlah }}</td><td>{{ $r->status }}</td></tr>
            @endforeach
        @else
            <tr><th>Waktu</th><th>Jenis</th><th>Referensi</th><th>Barang</th><th>Qty</th><th>Stok Sebelum</th><th>Stok Sesudah</th></tr>
            @foreach($records as $r)
                <tr><td>{{ $r->created_at->format('Y-m-d H:i') }}</td><td>{{ $r->jenis }}</td><td>{{ $r->referensi_nomor }}</td><td>{{ $r->barang->nama }}</td><td>{{ $r->jumlah }}</td><td>{{ $r->stok_sebelum }}</td><td>{{ $r->stok_sesudah }}</td></tr>
            @endforeach
        @endif
    </table>
</body>
</html>
