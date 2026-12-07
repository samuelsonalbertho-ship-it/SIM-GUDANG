<x-app-layout title="Stock Opname" header="Stock Opname Gudang" subtitle="Buat lembar pemeriksaan stok fisik dan sesuaikan selisih stok sistem.">
    <div x-data="{
        createModal: false, deleteModal: false, deleteUrl: '', deleteName: '',
        openDelete(id, nomor) { this.deleteUrl = '/stock-opname/' + id; this.deleteName = nomor; this.deleteModal = true; }
    }">
        <div class="sim-card p-4 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <form method="GET" action="{{ route('stock-opname.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
                <div class="relative w-full sm:w-56">
                    <x-icon name="search" class="w-4 h-4 text-[#9CA3AF] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor opname atau catatan..." class="sim-input pl-9">
                </div>
                <select name="lokasi_id" class="sim-select">
                    <option value="">Semua Lokasi</option>
                    @foreach($lokasis as $l)<option value="{{ $l->id }}" @selected((string) request('lokasi_id') === (string) $l->id)>{{ $l->nama_gudang }} - {{ $l->rak }}</option>@endforeach
                </select>
                <select name="status" class="sim-select">
                    <option value="">Semua Status</option>
                    <option value="Draft" @selected(request('status') === 'Draft')>Draft</option>
                    <option value="Selesai" @selected(request('status') === 'Selesai')>Selesai</option>
                </select>
                <button type="submit" class="sim-btn-secondary">Filter</button>
                <a href="{{ route('stock-opname.index') }}" class="sim-btn-secondary">
                    <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                    <span>Reset</span>
                </a>
            </form>
            <button type="button" @click="createModal = true" class="sim-btn-primary shrink-0">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Buat Jadwal Opname</span>
            </button>
        </div>

        <div class="sim-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="sim-table">
                    <thead class="sim-thead">
                        <tr>
                            <th class="sim-th"><x-sort-header column="nomor_opname" label="No. Opname" /></th>
                            <th class="sim-th"><x-sort-header column="tanggal" label="Tanggal" /></th>
                            <th class="sim-th">Lokasi &amp; Petugas</th>
                            <th class="sim-th-right">Item</th>
                            <th class="sim-th"><x-sort-header column="status" label="Status" /></th>
                            <th class="sim-th-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($opnames as $op)
                            <tr class="sim-tr">
                                <td class="sim-td font-mono text-[12px] font-medium text-[#111827]">{{ $op->nomor_opname }}</td>
                                <td class="sim-td text-[#6B7280] whitespace-nowrap tabular-nums">{{ $op->tanggal->format('d/m/Y') }}</td>
                                <td class="sim-td">
                                    <div class="font-medium text-[#111827]">{{ $op->lokasi->nama_gudang }} ({{ $op->lokasi->rak }})</div>
                                    <div class="text-[12px] text-[#6B7280]">Petugas: {{ $op->user->name }}</div>
                                </td>
                                <td class="sim-td-num font-medium">{{ $op->details_count }}</td>
                                <td class="sim-td">
                                    <x-status-badge :variant="$op->status === 'Selesai' ? 'success' : 'warning'">
                                        {{ $op->status }}
                                    </x-status-badge>
                                </td>
                                <td class="sim-td text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('stock-opname.show', $op) }}" class="{{ $op->status === 'Draft' ? 'sim-btn-primary min-h-[30px] px-2.5 py-1 text-xs' : 'sim-btn-action' }}">
                                            <x-icon name="{{ $op->status === 'Draft' ? 'clipboard-check' : 'eye' }}" class="w-3.5 h-3.5" />
                                            <span>{{ $op->status === 'Draft' ? 'Input Stok Fisik' : 'Lihat Detail' }}</span>
                                        </a>
                                        @if($op->status === 'Draft')
                                            <button type="button" @click="openDelete({{ $op->id }}, @js($op->nomor_opname))" class="sim-btn-action-danger">
                                                <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                                <span>Hapus</span>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-empty-state colspan="6" message="Belum ada jadwal stock opname." icon="clipboard-check" />
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-[#F0F1F3]">{{ $opnames->links() }}</div>
        </div>

        <x-modal-box showVar="createModal" maxWidth="max-w-md" title="Buat Jadwal / Lembar Stock Opname" subtitle="Pilih tanggal dan lokasi gudang untuk memulai opname.">
            <form method="POST" action="{{ route('stock-opname.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="sim-label">Tanggal Opname <span class="text-[#DC2626]">*</span></label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="sim-input">
                    </div>
                    <div>
                        <label class="sim-label">Lokasi / Gudang <span class="text-[#DC2626]">*</span></label>
                        <select name="lokasi_id" required class="sim-select w-full">
                            @foreach($lokasis as $l)<option value="{{ $l->id }}">{{ $l->nama_gudang }} - {{ $l->rak }}</option>@endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="sim-label">Catatan</label>
                        <textarea name="catatan" rows="2" class="sim-input"></textarea>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-3 pt-4 border-t border-[#F0F1F3]">
                    <span class="text-[12px] text-[#6B7280]">* Wajib diisi</span>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="createModal = false" class="sim-btn-secondary">Batal</button>
                        <button type="submit" class="sim-btn-primary">Buat Lembar Opname</button>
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
                <p class="text-[13px] text-[#6B7280] mt-1.5 mb-6">Yakin ingin menghapus draf opname <strong class="text-[#111827]" x-text="deleteName"></strong>?</p>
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
