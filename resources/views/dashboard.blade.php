<x-app-layout title="Dashboard" header="Dashboard Ringkasan Gudang" subtitle="Ringkasan stok, pergerakan barang, dan aktivitas transaksi terbaru.">
    <!-- 4 Kartu Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="sim-card sim-card-hover p-5">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[12px] font-medium text-[#6B7280]">Total Jenis Barang</p>
                    <p class="text-[24px] font-semibold text-[#111827] mt-1.5 tabular-nums tracking-tight"
                       data-count-to="{{ $totalBarang }}"
                       data-count-text="{{ number_format($totalBarang) }}">{{ number_format($totalBarang) }}</p>
                    <p class="text-[12px] text-[#6B7280] mt-1 tabular-nums"
                       data-count-to="{{ $totalStokUnit }}"
                       data-count-prefix="Total unit: "
                       data-count-text="{{ number_format($totalStokUnit) }}">Total unit: {{ number_format($totalStokUnit) }}</p>
                </div>
                <div class="w-9 h-9 rounded-[6px] bg-[#F4F5F7] border border-[#E5E7EB] text-[#111827] flex items-center justify-center shrink-0">
                    <x-icon name="package" class="w-[18px] h-[18px]" />
                </div>
            </div>
        </div>

        <div class="sim-card sim-card-hover p-5">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[12px] font-medium text-[#6B7280]">Barang Masuk (Bulan Ini)</p>
                    <p class="text-[24px] font-semibold text-[#111827] mt-1.5 tabular-nums tracking-tight"
                       data-count-to="{{ $barangMasukBulanIni }}"
                       data-count-text="{{ number_format($barangMasukBulanIni) }}">{{ number_format($barangMasukBulanIni) }}</p>
                    <p class="text-[12px] text-[#6B7280] mt-1">Unit diterima</p>
                </div>
                <div class="w-9 h-9 rounded-[6px] bg-[#F4F5F7] border border-[#E5E7EB] text-[#111827] flex items-center justify-center shrink-0">
                    <x-icon name="arrow-down-left" class="w-[18px] h-[18px]" />
                </div>
            </div>
        </div>

        <div class="sim-card sim-card-hover p-5">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[12px] font-medium text-[#6B7280]">Barang Keluar (Bulan Ini)</p>
                    <p class="text-[24px] font-semibold text-[#111827] mt-1.5 tabular-nums tracking-tight"
                       data-count-to="{{ $barangKeluarBulanIni }}"
                       data-count-text="{{ number_format($barangKeluarBulanIni) }}">{{ number_format($barangKeluarBulanIni) }}</p>
                    <p class="text-[12px] text-[#6B7280] mt-1">Unit disetujui keluar</p>
                </div>
                <div class="w-9 h-9 rounded-[6px] bg-[#F4F5F7] border border-[#E5E7EB] text-[#111827] flex items-center justify-center shrink-0">
                    <x-icon name="arrow-up-right" class="w-[18px] h-[18px]" />
                </div>
            </div>
        </div>

        <div class="sim-card sim-card-hover p-5">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[12px] font-medium text-[#6B7280]">Stok Menipis</p>
                    <p class="text-[24px] font-semibold {{ $stokMenipisCount > 0 ? 'text-[#DC2626]' : 'text-[#111827]' }} mt-1.5 tabular-nums tracking-tight"
                       data-count-to="{{ $stokMenipisCount }}"
                       data-count-text="{{ number_format($stokMenipisCount) }}">
                        {{ number_format($stokMenipisCount) }}
                    </p>
                    <p class="text-[12px] text-[#6B7280] mt-1">Perlu restock segera</p>
                </div>
                <div class="w-9 h-9 rounded-[6px] {{ $stokMenipisCount > 0 ? 'bg-amber-50 border-amber-200 text-amber-700' : 'bg-[#F4F5F7] border-[#E5E7EB] text-[#111827]' }} border flex items-center justify-center shrink-0">
                    <x-icon name="alert-triangle" class="w-[18px] h-[18px]" />
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Grafik Batang 6 Bulan Terakhir -->
        <div class="lg:col-span-2 sim-card p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
                <div>
                    <h2 class="text-[15px] font-semibold text-[#111827]">Grafik Barang Masuk vs Keluar</h2>
                    <p class="text-[12px] text-[#6B7280] mt-0.5">Perbandingan volume unit 6 bulan terakhir</p>
                </div>
                <div class="flex items-center gap-4 text-[12px] font-medium text-[#374151]">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-[2px] bg-[#27272A]"></span> Barang Masuk
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-[2px] bg-[#D1D5DB]"></span> Barang Keluar
                    </span>
                </div>
            </div>

            <div class="relative h-64 flex items-end justify-between gap-3 pt-6 border-b border-[#E5E7EB] pb-2">
                <!-- Grid lines -->
                <div class="pointer-events-none absolute inset-x-0 top-6 bottom-2 flex flex-col justify-between">
                    <div class="border-b border-dashed border-[#F0F1F3] w-full"></div>
                    <div class="border-b border-dashed border-[#F0F1F3] w-full"></div>
                    <div class="border-b border-dashed border-[#F0F1F3] w-full"></div>
                    <div></div>
                </div>

                @foreach($chartMonths as $m)
                    @php
                        $inPct = round(($m['masuk'] / $maxChartVal) * 100);
                        $outPct = round(($m['keluar'] / $maxChartVal) * 100);
                    @endphp
                    <div class="relative z-10 flex-1 flex flex-col items-center h-full justify-end group">
                        <div class="w-full flex items-end justify-center gap-1.5 h-full">
                            <div class="sim-chart-bar w-5 sm:w-7 rounded-t-[4px] bg-[#27272A] transition-opacity duration-150 ease-out relative group-hover:opacity-90"
                                 style="height: {{ max(4, $inPct) }}%"
                                 title="Masuk: {{ $m['masuk'] }} unit">
                                <span class="hidden group-hover:block absolute -top-6 left-1/2 -translate-x-1/2 bg-[#111827] text-white text-[10px] font-medium px-1.5 py-0.5 rounded-[4px] whitespace-nowrap tabular-nums">
                                    {{ $m['masuk'] }}
                                </span>
                            </div>
                            <div class="sim-chart-bar w-5 sm:w-7 rounded-t-[4px] bg-[#D1D5DB] transition-opacity duration-150 ease-out relative group-hover:opacity-80"
                                 style="height: {{ max(4, $outPct) }}%"
                                 title="Keluar: {{ $m['keluar'] }} unit">
                                <span class="hidden group-hover:block absolute -top-6 left-1/2 -translate-x-1/2 bg-[#111827] text-white text-[10px] font-medium px-1.5 py-0.5 rounded-[4px] whitespace-nowrap tabular-nums">
                                    {{ $m['keluar'] }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex items-center justify-between gap-3 pt-2.5">
                @foreach($chartMonths as $m)
                    <div class="flex-1 text-center text-[11px] font-medium text-[#6B7280]">{{ $m['label'] }}</div>
                @endforeach
            </div>
        </div>

        <!-- Panel Stok Menipis -->
        <div class="sim-card p-6 flex flex-col">
            <div class="flex items-start justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-[15px] font-semibold text-[#111827]">Peringatan Stok Menipis</h2>
                    <p class="text-[12px] text-[#6B7280] mt-0.5">Barang dengan stok &le; minimum</p>
                </div>
                <a href="{{ route('stok.index', ['status' => 'menipis']) }}"
                   class="text-[12px] font-medium text-[#111827] hover:underline shrink-0">
                    Lihat Semua
                </a>
            </div>

            <div class="flex-1 divide-y divide-[#F0F1F3]">
                @forelse($stokMenipisItems as $item)
                    <div class="py-3 first:pt-1 last:pb-1 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-[13px] font-medium text-[#111827] truncate">{{ $item->nama }}</div>
                            <div class="text-[12px] text-[#6B7280] truncate">{{ $item->kode }} &bull; {{ $item->lokasi->nama_gudang }}</div>
                        </div>
                        <div class="text-right shrink-0 tabular-nums">
                            <span class="text-[13px] font-semibold text-[#111827]">{{ $item->stok }} / {{ $item->stok_minimum }}</span>
                            <div class="text-[11px] text-[#6B7280]">{{ $item->satuan->singkatan }}</div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 text-[13px] text-[#6B7280]">
                        Semua stok barang dalam kondisi aman.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Tabel Transaksi Terbaru -->
    <div class="sim-card overflow-hidden">
        <div class="px-6 py-4 border-b border-[#F0F1F3] flex items-center justify-between">
            <div>
                <h2 class="text-[15px] font-semibold text-[#111827]">Transaksi Terbaru</h2>
                <p class="text-[12px] text-[#6B7280] mt-0.5">Aktivitas barang masuk dan barang keluar terkini</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="sim-table">
                <thead class="sim-thead">
                    <tr>
                        <th class="sim-th">No. Transaksi</th>
                        <th class="sim-th">Tanggal</th>
                        <th class="sim-th">Jenis</th>
                        <th class="sim-th">Barang</th>
                        <th class="sim-th-right">Jumlah</th>
                        <th class="sim-th">Status</th>
                    </tr>
                </thead>
                <tbody class="sim-tbody">
                    @forelse($transaksiTerbaru as $trx)
                        <tr class="sim-tr">
                            <td class="sim-td font-mono text-[12px] font-medium text-[#111827]">{{ $trx['nomor'] }}</td>
                            <td class="sim-td text-[#6B7280] whitespace-nowrap tabular-nums">{{ $trx['tanggal']->format('d/m/Y') }}</td>
                            <td class="sim-td">
                                <x-status-badge variant="neutral" :dot="false">{{ $trx['jenis'] }}</x-status-badge>
                            </td>
                            <td class="sim-td font-medium text-[#111827]">{{ $trx['barang'] }}</td>
                            <td class="sim-td-num font-semibold">{{ number_format($trx['jumlah']) }}</td>
                            <td class="sim-td">
                                @php
                                    $variant = match($trx['status']) {
                                        'Disetujui', 'Selesai' => 'success',
                                        'Menunggu' => 'warning',
                                        default => 'danger',
                                    };
                                @endphp
                                <x-status-badge :variant="$variant">{{ $trx['status'] }}</x-status-badge>
                            </td>
                        </tr>
                    @empty
                        <x-empty-state colspan="6" message="Belum ada transaksi tercatat." icon="file-text" />
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
