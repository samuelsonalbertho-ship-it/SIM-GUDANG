<x-app-layout title="Detail Stock Opname" header="Lembar Stock Opname: {{ $stockOpname->nomor_opname }}" subtitle="Input stok fisik dan konfirmasi penyesuaian stok sistem.">
    <div x-data="{ confirmModal: false }">
        <div class="sim-card p-5 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2.5">
                    <span class="font-mono text-[15px] font-semibold text-[#111827]">{{ $stockOpname->nomor_opname }}</span>
                    <x-status-badge :variant="$stockOpname->status === 'Selesai' ? 'success' : 'warning'">
                        {{ $stockOpname->status }}
                    </x-status-badge>
                </div>
                <p class="text-[13px] text-[#6B7280]">
                    Lokasi: <strong class="text-[#111827] font-medium">{{ $stockOpname->lokasi->nama_gudang }} ({{ $stockOpname->lokasi->rak }})</strong> &bull;
                    Tanggal: {{ $stockOpname->tanggal->format('d/m/Y') }} &bull;
                    Petugas: {{ $stockOpname->user->name }}
                </p>
            </div>
            <a href="{{ route('stock-opname.index') }}" class="sim-btn-secondary shrink-0">
                &larr; Kembali
            </a>
        </div>

        <form id="opnameForm" method="POST" action="{{ route('stock-opname.save-details', $stockOpname) }}">
            @csrf
            <div class="sim-card overflow-hidden mb-6">
                <div class="overflow-x-auto">
                    <table class="sim-table">
                        <thead class="sim-thead">
                            <tr>
                                <th class="sim-th">Kode &amp; Barang</th>
                                <th class="sim-th-right">Stok Sistem</th>
                                <th class="sim-th-right">Stok Fisik</th>
                                <th class="sim-th-right">Selisih</th>
                                <th class="sim-th">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="sim-tbody">
                            @foreach($stockOpname->details as $idx => $d)
                                <tr x-data="{ sistem: {{ $d->stok_sistem }}, fisik: {{ $d->stok_fisik }} }" class="sim-tr">
                                    <td class="sim-td">
                                        <div class="font-mono text-[12px] font-medium text-[#6B7280]">{{ $d->barang->kode }}</div>
                                        <div class="font-medium text-[#111827]">{{ $d->barang->nama }}</div>
                                        <input type="hidden" name="details[{{ $idx }}][id]" value="{{ $d->id }}">
                                    </td>
                                    <td class="sim-td-num font-medium">
                                        {{ number_format($d->stok_sistem) }} {{ $d->barang->satuan->singkatan }}
                                    </td>
                                    <td class="sim-td-num">
                                        @if($stockOpname->status === 'Draft')
                                            <input type="number" name="details[{{ $idx }}][stok_fisik]" x-model.number="fisik" min="0" required
                                                   class="sim-input w-28 text-right tabular-nums ml-auto">
                                        @else
                                            <span class="font-semibold text-[#111827]">{{ number_format($d->stok_fisik) }}</span>
                                        @endif
                                    </td>
                                    <td class="sim-td-num font-medium">
                                        <span :class="(fisik - sistem) === 0 ? 'text-[#6B7280]' : ((fisik - sistem) > 0 ? 'text-emerald-700' : 'text-[#DC2626]')"
                                              x-text="(fisik - sistem) === 0 ? '0 (sesuai)' : ((fisik - sistem) > 0 ? '+' + (fisik - sistem) + ' (lebih)' : (fisik - sistem) + ' (kurang)')"></span>
                                    </td>
                                    <td class="sim-td">
                                        @if($stockOpname->status === 'Draft')
                                            <input type="text" name="details[{{ $idx }}][keterangan]" value="{{ $d->keterangan }}" placeholder="Catatan selisih..."
                                                   class="sim-input text-[12px]">
                                        @else
                                            <span class="text-[12px] text-[#6B7280]">{{ $d->keterangan ?: '-' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($stockOpname->status === 'Draft')
                    <div class="px-6 py-4 bg-[#F9FAFB] border-t border-[#E5E7EB] flex flex-wrap justify-end gap-2.5">
                        <button type="submit" class="sim-btn-secondary">
                            Simpan Draft
                        </button>
                        <button type="button" @click="confirmModal = true" class="sim-btn-primary">
                            <x-icon name="check" class="w-4 h-4" />
                            <span>Selesaikan &amp; Sesuaikan Stok</span>
                        </button>
                    </div>
                @endif
            </div>
        </form>

        <!-- Modal Konfirmasi Stock Opname -->
        <x-modal-box showVar="confirmModal" maxWidth="max-w-md">
            <div class="text-center">
                <div class="mx-auto w-11 h-11 rounded-full bg-amber-50 text-amber-700 flex items-center justify-center mb-3">
                    <x-icon name="clipboard-check" class="w-5 h-5" />
                </div>
                <h3 class="text-[16px] font-semibold text-[#111827]">Konfirmasi Penyesuaian Stock Opname</h3>
                <p class="text-[13px] text-[#6B7280] mt-1.5 mb-6">
                    Apakah Anda yakin ingin menyelesaikan <strong class="text-[#111827]">{{ $stockOpname->nomor_opname }}</strong>?
                    Stok sistem akan disesuaikan mengikuti hasil stok fisik dan mutasi kartu stok akan dicatat secara otomatis. Tindakan ini tidak dapat dibatalkan.
                </p>
                <div class="flex justify-center gap-2.5">
                    <button type="button" @click="confirmModal = false" class="sim-btn-secondary flex-1">Batal</button>
                    <button type="button"
                            @click="let f = document.getElementById('opnameForm'); f.action = '{{ route('stock-opname.confirm', $stockOpname) }}'; f.submit();"
                            class="sim-btn-primary flex-1">
                        Ya, Sesuaikan Stok
                    </button>
                </div>
            </div>
        </x-modal-box>
    </div>
</x-app-layout>
