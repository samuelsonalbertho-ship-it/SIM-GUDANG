<x-app-layout title="Data Lokasi / Gudang" header="Data Lokasi & Gudang" subtitle="Kelola daftar gudang, rak penyimpanan, dan kapasitas unit.">
    <div x-data="{
        formModal: false, deleteModal: false, isEdit: false,
        actionUrl: '{{ route('lokasi.store') }}', deleteUrl: '', deleteName: '',
        form: { nama_gudang: '', rak: '', kapasitas: 100, keterangan: '' },
        openCreate() { this.isEdit = false; this.actionUrl = '{{ route('lokasi.store') }}'; this.form = { nama_gudang: '', rak: '', kapasitas: 100, keterangan: '' }; this.formModal = true; },
        openEdit(item) { this.isEdit = true; this.actionUrl = '/lokasi/' + item.id; this.form = { nama_gudang: item.nama_gudang, rak: item.rak, kapasitas: item.kapasitas, keterangan: item.keterangan || '' }; this.formModal = true; },
        openDelete(id, name) { this.deleteUrl = '/lokasi/' + id; this.deleteName = name; this.deleteModal = true; }
    }">
        <div class="sim-card p-4 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <form method="GET" action="{{ route('lokasi.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
                <div class="relative w-full sm:w-64">
                    <x-icon name="search" class="w-4 h-4 text-[#9CA3AF] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, gudang, rak..." class="sim-input pl-9">
                </div>
                <select name="gudang" class="sim-select">
                    <option value="">Semua Gudang</option>
                    @foreach($gudangList as $g)
                        <option value="{{ $g }}" @selected(request('gudang') === $g)>{{ $g }}</option>
                    @endforeach
                </select>
                <button type="submit" class="sim-btn-secondary">Filter</button>
                <a href="{{ route('lokasi.index') }}" class="sim-btn-secondary">
                    <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                    <span>Reset</span>
                </a>
            </form>
            <button type="button" @click="openCreate()" class="sim-btn-primary shrink-0">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Tambah Lokasi</span>
            </button>
        </div>

        <div class="sim-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="sim-table">
                    <thead class="sim-thead">
                        <tr>
                            <th class="sim-th"><x-sort-header column="kode" label="Kode" /></th>
                            <th class="sim-th"><x-sort-header column="nama_gudang" label="Gudang & Rak" /></th>
                            <th class="sim-th-right"><x-sort-header column="barangs_count" label="Jenis Barang" /></th>
                            <th class="sim-th"><x-sort-header column="kapasitas" label="Kapasitas Terpakai" /></th>
                            <th class="sim-th-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($lokasis as $l)
                            @php
                                $pct = $l->persentase_terpakai;
                                $barColor = $pct >= 85 ? 'bg-[#DC2626]' : ($pct >= 60 ? 'bg-amber-500' : 'bg-[#27272A]');
                            @endphp
                            <tr class="sim-tr">
                                <td class="sim-td font-mono text-[12px] font-medium text-[#111827]">{{ $l->kode }}</td>
                                <td class="sim-td">
                                    <div class="font-medium text-[#111827]">{{ $l->nama_gudang }}</div>
                                    <div class="text-[12px] text-[#6B7280]">{{ $l->rak }}</div>
                                </td>
                                <td class="sim-td-num font-medium">{{ $l->barangs_count }}</td>
                                <td class="sim-td min-w-[200px]">
                                    <div class="flex justify-between text-[12px] mb-1 tabular-nums">
                                        <span class="font-medium text-[#374151]">{{ number_format($l->terpakai) }} / {{ number_format($l->kapasitas) }}</span>
                                        <span class="font-semibold text-[#111827]">{{ $pct }}%</span>
                                    </div>
                                    <div class="w-full h-1.5 bg-[#F0F1F3] rounded-full overflow-hidden">
                                        <div class="h-full {{ $barColor }} rounded-full" style="width: {{ $pct }}%"></div>
                                    </div>
                                </td>
                                <td class="sim-td text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" @click="openEdit(@js($l->only(['id','nama_gudang','rak','kapasitas','keterangan'])))" class="sim-btn-action">
                                            <x-icon name="pencil" class="w-3.5 h-3.5" />
                                            <span>Ubah</span>
                                        </button>
                                        <button type="button" @click="openDelete({{ $l->id }}, @js($l->nama_gudang . ' - ' . $l->rak))" class="sim-btn-action-danger">
                                            <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-empty-state colspan="5" message="Belum ada data lokasi gudang." icon="map-pin" />
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-[#F0F1F3]">{{ $lokasis->links() }}</div>
        </div>

        <x-modal-box showVar="formModal" maxWidth="max-w-md" title="Form Lokasi / Gudang" subtitle="Tambahkan atau perbarui lokasi penyimpanan.">
            <form method="POST" :action="actionUrl" class="space-y-4">
                @csrf
                <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="sim-label">Nama Gudang <span class="text-[#DC2626]">*</span></label>
                        <input type="text" name="nama_gudang" x-model="form.nama_gudang" required class="sim-input">
                    </div>
                    <div>
                        <label class="sim-label">Rak <span class="text-[#DC2626]">*</span></label>
                        <input type="text" name="rak" x-model="form.rak" required class="sim-input">
                    </div>
                    <div>
                        <label class="sim-label">Kapasitas (Unit) <span class="text-[#DC2626]">*</span></label>
                        <input type="number" name="kapasitas" x-model="form.kapasitas" min="1" required class="sim-input tabular-nums">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="sim-label">Keterangan</label>
                        <textarea name="keterangan" x-model="form.keterangan" rows="2" class="sim-input"></textarea>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-3 pt-4 border-t border-[#F0F1F3]">
                    <span class="text-[12px] text-[#6B7280]">* Wajib diisi</span>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="formModal = false" class="sim-btn-secondary">Batal</button>
                        <button type="submit" :disabled="!form.nama_gudang || !form.rak" class="sim-btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </x-modal-box>

        <x-modal-box showVar="deleteModal" maxWidth="max-w-sm">
            <div class="text-center">
                <div class="mx-auto w-11 h-11 rounded-full bg-red-50 text-[#DC2626] flex items-center justify-center mb-3">
                    <x-icon name="trash-2" class="w-5 h-5" />
                </div>
                <h3 class="text-[16px] font-semibold text-[#111827]">Konfirmasi Hapus</h3>
                <p class="text-[13px] text-[#6B7280] mt-1.5 mb-6">Yakin ingin menghapus lokasi <strong class="text-[#111827]" x-text="deleteName"></strong>?</p>
                <div class="flex justify-center gap-2.5">
                    <button type="button" @click="deleteModal = false" class="sim-btn-secondary flex-1">Batal</button>
                    <form method="POST" :action="deleteUrl" class="flex-1">@csrf @method('DELETE')
                        <button type="submit" class="sim-btn-danger w-full">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </x-modal-box>
    </div>
</x-app-layout>
