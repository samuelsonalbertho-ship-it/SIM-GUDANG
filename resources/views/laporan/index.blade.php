<x-app-layout title="Laporan Gudang" header="Laporan & Ekspor Data" subtitle="Tampilkan, cetak, dan ekspor laporan stok, barang masuk, barang keluar, dan mutasi.">
    <div class="no-print sim-card p-4 mb-6">
        <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap items-end gap-2.5">
            <div>
                <label class="sim-label">Jenis Laporan</label>
                <select name="jenis" class="sim-select">
                    <option value="stok" @selected($jenis === 'stok')>Laporan Stok Barang</option>
                    <option value="masuk" @selected($jenis === 'masuk')>Laporan Barang Masuk</option>
                    <option value="keluar" @selected($jenis === 'keluar')>Laporan Barang Keluar</option>
                    <option value="mutasi" @selected($jenis === 'mutasi')>Laporan Mutasi Kartu Stok</option>
                </select>
            </div>
            <div>
                <label class="sim-label">Pencarian</label>
                <div class="relative w-full sm:w-52">
                    <x-icon name="search" class="w-4 h-4 text-[#9CA3AF] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama, nomor..." class="sim-input pl-9">
                </div>
            </div>
            <div>
                <label class="sim-label">Dari Tanggal</label>
                <input type="date" name="tanggal_awal" value="{{ $tanggalAwal }}" class="sim-input w-auto">
            </div>
            <div>
                <label class="sim-label">Sampai Tanggal</label>
                <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}" class="sim-input w-auto">
            </div>
            <button type="submit" class="sim-btn-primary">Tampilkan</button>
            <a href="{{ route('laporan.index') }}" class="sim-btn-secondary">
                <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                <span>Reset</span>
            </a>

            <div class="flex flex-wrap items-center gap-2 ml-auto">
                <a href="{{ route('laporan.pdf', request()->query()) }}" class="sim-btn-secondary">
                    <x-icon name="file-text" class="w-3.5 h-3.5" />
                    <span>Ekspor PDF</span>
                </a>
                <a href="{{ route('laporan.excel', request()->query()) }}" class="sim-btn-secondary">
                    <x-icon name="download" class="w-3.5 h-3.5" />
                    <span>Ekspor Excel</span>
                </a>
                <button type="button" onclick="window.print()" class="sim-btn-secondary">
                    <x-icon name="printer" class="w-3.5 h-3.5" />
                    <span>Print</span>
                </button>
            </div>
        </form>
    </div>

    <div class="sim-card overflow-hidden">
        <div class="overflow-x-auto">
            @if($jenis === 'stok')
                <table class="sim-table">
                    <thead class="sim-thead">
                        <tr>
                            <th class="sim-th"><x-sort-header column="kode" label="Kode" /></th>
                            <th class="sim-th"><x-sort-header column="nama" label="Nama Barang" /></th>
                            <th class="sim-th">Kategori &amp; Lokasi</th>
                            <th class="sim-th-right"><x-sort-header column="stok" label="Stok" /></th>
                            <th class="sim-th-right"><x-sort-header column="stok_minimum" label="Min" /></th>
                            <th class="sim-th-right"><x-sort-header column="harga_satuan" label="Harga Satuan" /></th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($records as $r)
                            <tr class="sim-tr">
                                <td class="sim-td font-mono text-[12px] font-medium text-[#111827]">{{ $r->kode }}</td>
                                <td class="sim-td font-medium text-[#111827]">{{ $r->nama }}</td>
                                <td class="sim-td text-[#6B7280]">{{ $r->kategori->nama }} &bull; {{ $r->lokasi->nama_gudang }}</td>
                                <td class="sim-td-num font-semibold">{{ number_format($r->stok) }} {{ $r->satuan->singkatan }}</td>
                                <td class="sim-td-num text-[#6B7280]">{{ number_format($r->stok_minimum) }}</td>
                                <td class="sim-td-num">Rp {{ number_format((float) $r->harga_satuan, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <x-empty-state colspan="6" message="Tidak ada data laporan." icon="file-text" />
                        @endforelse
                    </tbody>
                </table>
            @elseif($jenis === 'masuk')
                <table class="sim-table">
                    <thead class="sim-thead">
                        <tr>
                            <th class="sim-th"><x-sort-header column="nomor_transaksi" label="No. Transaksi" /></th>
                            <th class="sim-th"><x-sort-header column="tanggal" label="Tanggal" /></th>
                            <th class="sim-th">Barang &amp; Supplier</th>
                            <th class="sim-th-right"><x-sort-header column="jumlah" label="Jumlah" /></th>
                            <th class="sim-th-right"><x-sort-header column="total_harga" label="Total Harga" /></th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($records as $r)
                            <tr class="sim-tr">
                                <td class="sim-td font-mono text-[12px] font-medium text-[#111827]">{{ $r->nomor_transaksi }}</td>
                                <td class="sim-td text-[#6B7280] tabular-nums">{{ $r->tanggal->format('d/m/Y') }}</td>
                                <td class="sim-td">
                                    <div class="font-medium text-[#111827]">{{ $r->barang->nama }}</div>
                                    <div class="text-[12px] text-[#6B7280]">{{ $r->supplier->nama }}</div>
                                </td>
                                <td class="sim-td-num font-semibold">+{{ number_format($r->jumlah) }} {{ $r->barang->satuan->singkatan }}</td>
                                <td class="sim-td-num font-medium">Rp {{ number_format((float) $r->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <x-empty-state colspan="5" message="Tidak ada data barang masuk." icon="arrow-down-left" />
                        @endforelse
                    </tbody>
                </table>
            @elseif($jenis === 'keluar')
                <table class="sim-table">
                    <thead class="sim-thead">
                        <tr>
                            <th class="sim-th"><x-sort-header column="nomor_transaksi" label="No. Transaksi" /></th>
                            <th class="sim-th"><x-sort-header column="tanggal" label="Tanggal" /></th>
                            <th class="sim-th">Barang &amp; Tujuan</th>
                            <th class="sim-th-right"><x-sort-header column="jumlah" label="Jumlah" /></th>
                            <th class="sim-th"><x-sort-header column="status" label="Status" /></th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($records as $r)
                            @php
                                $variant = match($r->status) {
                                    'Disetujui' => 'success',
                                    'Menunggu' => 'warning',
                                    default => 'danger',
                                };
                            @endphp
                            <tr class="sim-tr">
                                <td class="sim-td font-mono text-[12px] font-medium text-[#111827]">{{ $r->nomor_transaksi }}</td>
                                <td class="sim-td text-[#6B7280] tabular-nums">{{ $r->tanggal->format('d/m/Y') }}</td>
                                <td class="sim-td">
                                    <div class="font-medium text-[#111827]">{{ $r->barang->nama }}</div>
                                    <div class="text-[12px] text-[#6B7280]">Tujuan: {{ $r->tujuan }}</div>
                                </td>
                                <td class="sim-td-num font-semibold">{{ number_format($r->jumlah) }} {{ $r->barang->satuan->singkatan }}</td>
                                <td class="sim-td"><x-status-badge :variant="$variant">{{ $r->status }}</x-status-badge></td>
                            </tr>
                        @empty
                            <x-empty-state colspan="5" message="Tidak ada data barang keluar." icon="arrow-up-right" />
                        @endforelse
                    </tbody>
                </table>
            @else
                <table class="sim-table">
                    <thead class="sim-thead">
                        <tr>
                            <th class="sim-th"><x-sort-header column="created_at" label="Waktu" /></th>
                            <th class="sim-th"><x-sort-header column="jenis" label="Jenis" /></th>
                            <th class="sim-th">Referensi &amp; Barang</th>
                            <th class="sim-th-right"><x-sort-header column="jumlah" label="Qty" /></th>
                            <th class="sim-th-right">Sebelum &rarr; Sesudah</th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($records as $r)
                            <tr class="sim-tr">
                                <td class="sim-td text-[#6B7280] tabular-nums whitespace-nowrap">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                                <td class="sim-td"><x-status-badge variant="neutral" :dot="false">{{ $r->jenis }}</x-status-badge></td>
                                <td class="sim-td">
                                    <span class="font-mono text-[12px] text-[#6B7280]">{{ $r->referensi_nomor }}</span>
                                    <span class="text-[#9CA3AF] mx-1">&bull;</span>
                                    <span class="font-medium text-[#111827]">{{ $r->barang->nama }}</span>
                                </td>
                                <td class="sim-td-num font-semibold">{{ number_format($r->jumlah) }}</td>
                                <td class="sim-td-num text-[#6B7280]">{{ $r->stok_sebelum }} &rarr; <strong class="text-[#111827]">{{ $r->stok_sesudah }}</strong></td>
                            </tr>
                        @empty
                            <x-empty-state colspan="5" message="Tidak ada data mutasi stok." icon="layers" />
                        @endforelse
                    </tbody>
                </table>
            @endif
        </div>
        <div class="no-print px-4 py-3 border-t border-[#F0F1F3]">{{ $records->links() }}</div>
    </div>
</x-app-layout>
