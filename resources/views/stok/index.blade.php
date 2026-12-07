<x-app-layout title="Manajemen Stok" header="Manajemen Stok & Kartu Stok" subtitle="Pantau ketersediaan stok barang, batas minimum, dan riwayat mutasi kartu stok.">
    @php $canEdit = in_array(auth()->user()->role, ['Admin', 'Staf']); @endphp
    <div x-data="{
        minModal: false, detailModal: false,
        minUrl: '', barangNama: '', stokMinimum: 0,
        detailLoading: false, detailData: null,
        openMin(id, nama, minVal) {
            this.minUrl = '/stok/' + id + '/minimum';
            this.barangNama = nama;
            this.stokMinimum = minVal;
            this.minModal = true;
        },
        async openDetail(id) {
            this.detailModal = true;
            this.detailLoading = true;
            this.detailData = null;
            const res = await fetch('/barang/' + id + '/detail');
            this.detailData = await res.json();
            this.detailLoading = false;
        }
    }">
        <div class="sim-card p-4 mb-6">
            <form method="GET" action="{{ route('stok.index') }}" class="flex flex-wrap items-center gap-2.5">
                <div class="relative w-full sm:w-56">
                    <x-icon name="search" class="w-4 h-4 text-[#9CA3AF] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama barang..." class="sim-input pl-9">
                </div>
                <select name="kategori_id" class="sim-select">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $k)<option value="{{ $k->id }}" @selected((string) request('kategori_id') === (string) $k->id)>{{ $k->nama }}</option>@endforeach
                </select>
                <select name="lokasi_id" class="sim-select">
                    <option value="">Semua Lokasi</option>
                    @foreach($lokasis as $l)<option value="{{ $l->id }}" @selected((string) request('lokasi_id') === (string) $l->id)>{{ $l->nama_gudang }}</option>@endforeach
                </select>
                <select name="status" class="sim-select">
                    <option value="">Semua Status Stok</option>
                    <option value="aman" @selected(request('status') === 'aman')>Aman</option>
                    <option value="menipis" @selected(request('status') === 'menipis')>Menipis</option>
                </select>
                <button type="submit" class="sim-btn-secondary">Filter</button>
                <a href="{{ route('stok.index') }}" class="sim-btn-secondary">
                    <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                    <span>Reset</span>
                </a>
            </form>
        </div>

        <div class="sim-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="sim-table">
                    <thead class="sim-thead">
                        <tr>
                            <th class="sim-th"><x-sort-header column="kode" label="Kode" /></th>
                            <th class="sim-th"><x-sort-header column="nama" label="Nama Barang" /></th>
                            <th class="sim-th">Lokasi</th>
                            <th class="sim-th-right"><x-sort-header column="stok" label="Stok Sistem" /></th>
                            <th class="sim-th-right"><x-sort-header column="stok_minimum" label="Stok Minimum" /></th>
                            <th class="sim-th">Status</th>
                            <th class="sim-th-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($barangs as $b)
                            <tr class="sim-tr">
                                <td class="sim-td font-mono text-[12px] font-medium text-[#111827]">{{ $b->kode }}</td>
                                <td class="sim-td">
                                    <div class="font-medium text-[#111827]">{{ $b->nama }}</div>
                                    <div class="text-[12px] text-[#6B7280]">{{ $b->kategori->nama }}</div>
                                </td>
                                <td class="sim-td text-[#6B7280]">{{ $b->lokasi->nama_gudang }} ({{ $b->lokasi->rak }})</td>
                                <td class="sim-td-num">
                                    <div class="font-semibold text-[#111827]">{{ number_format($b->stok) }} {{ $b->satuan->singkatan }}</div>
                                    <div class="text-[11px] text-[#6B7280]">Efektif: {{ number_format($b->sisa_stok_efektif) }}</div>
                                </td>
                                <td class="sim-td-num font-medium">{{ number_format($b->stok_minimum) }}</td>
                                <td class="sim-td">
                                    @if($b->is_menipis)
                                        <x-status-badge variant="warning">Menipis</x-status-badge>
                                    @else
                                        <x-status-badge variant="success">Aman</x-status-badge>
                                    @endif
                                </td>
                                <td class="sim-td text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" @click="openDetail({{ $b->id }})" class="sim-btn-action">
                                            <x-icon name="eye" class="w-3.5 h-3.5" />
                                            <span>Kartu Stok</span>
                                        </button>
                                        @if($canEdit)
                                            <button type="button" @click="openMin({{ $b->id }}, @js($b->nama), {{ $b->stok_minimum }})" class="sim-btn-action">
                                                <x-icon name="pencil" class="w-3.5 h-3.5" />
                                                <span>Atur Min</span>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-empty-state colspan="7" message="Tidak ada data barang." icon="layers" />
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-[#F0F1F3]">{{ $barangs->links() }}</div>
        </div>

        <!-- Modal Atur Stok Minimum -->
        <x-modal-box showVar="minModal" maxWidth="max-w-sm" title="Atur Stok Minimum" subtitle="Tetapkan batas minimum peringatan stok.">
            <form method="POST" :action="minUrl" class="space-y-4">
                @csrf @method('PATCH')
                <p class="text-[13px] text-[#6B7280]">Barang: <strong class="text-[#111827]" x-text="barangNama"></strong></p>
                <div>
                    <label class="sim-label">Stok Minimum Baru <span class="text-[#DC2626]">*</span></label>
                    <input type="number" name="stok_minimum" x-model="stokMinimum" min="0" required class="sim-input tabular-nums">
                </div>
                <div class="flex items-center justify-between gap-3 pt-4 border-t border-[#F0F1F3]">
                    <span class="text-[12px] text-[#6B7280]">* Wajib diisi</span>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="minModal = false" class="sim-btn-secondary">Batal</button>
                        <button type="submit" class="sim-btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </x-modal-box>

        <!-- Modal Detail & Kartu Stok -->
        <x-modal-box showVar="detailModal" maxWidth="max-w-3xl" title="Detail Barang & Kartu Stok" subtitle="Riwayat 25 mutasi stok terakhir.">
            <template x-if="detailLoading">
                <div class="space-y-4 py-2">
                    <div class="h-20 sim-skeleton w-full"></div>
                    <div class="h-44 sim-skeleton w-full"></div>
                </div>
            </template>
            <template x-if="!detailLoading && detailData">
                <div class="space-y-4">
                    <div class="flex items-center gap-4 bg-[#F9FAFB] p-4 rounded-[10px] border border-[#E5E7EB]">
                        <img :src="detailData.barang.foto_url" class="w-16 h-16 rounded-[8px] object-cover border border-[#E5E7EB] bg-white shrink-0">
                        <div class="text-[13px] space-y-1">
                            <div class="font-semibold text-[#111827]" x-text="detailData.barang.kode + ' - ' + detailData.barang.nama"></div>
                            <div class="text-[12px] text-[#6B7280]" x-text="detailData.barang.lokasi + ' | Stok: ' + detailData.barang.stok + ' | Efektif: ' + detailData.barang.sisa_efektif"></div>
                        </div>
                    </div>
                    <div class="max-h-72 overflow-y-auto border border-[#E5E7EB] rounded-[10px]">
                        <table class="sim-table text-[12px]">
                            <thead class="sim-thead sticky top-0">
                                <tr>
                                    <th class="sim-th">Tanggal</th>
                                    <th class="sim-th">Jenis</th>
                                    <th class="sim-th">Referensi</th>
                                    <th class="sim-th-right">Qty</th>
                                    <th class="sim-th-right">Sebelum</th>
                                    <th class="sim-th-right">Sesudah</th>
                                    <th class="sim-th">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="sim-tbody">
                                <template x-for="(k, idx) in detailData.kartu_stoks" :key="idx">
                                    <tr class="sim-tr">
                                        <td class="px-3 py-2 text-[#6B7280] whitespace-nowrap tabular-nums" x-text="k.tanggal"></td>
                                        <td class="px-3 py-2 font-medium text-[#111827]" x-text="k.jenis"></td>
                                        <td class="px-3 py-2 font-mono text-[#374151]" x-text="k.referensi"></td>
                                        <td class="px-3 py-2 text-right font-medium tabular-nums" x-text="k.jumlah"></td>
                                        <td class="px-3 py-2 text-right text-[#6B7280] tabular-nums" x-text="k.stok_sebelum"></td>
                                        <td class="px-3 py-2 text-right font-semibold text-[#111827] tabular-nums" x-text="k.stok_sesudah"></td>
                                        <td class="px-3 py-2 text-[#6B7280]" x-text="k.keterangan"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex justify-end pt-3 border-t border-[#F0F1F3]">
                        <button type="button" @click="detailModal = false" class="sim-btn-secondary">Tutup</button>
                    </div>
                </div>
            </template>
        </x-modal-box>
    </div>
</x-app-layout>
