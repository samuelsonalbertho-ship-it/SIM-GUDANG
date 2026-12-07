<x-app-layout title="Kategori Barang" header="Kategori Barang" subtitle="Kelola pengelompokan kategori untuk master data barang.">
    <div x-data="{
        formModal: false, deleteModal: false, isEdit: false,
        actionUrl: '{{ route('kategori.store') }}', deleteUrl: '', deleteName: '',
        form: { nama: '', deskripsi: '' },
        openCreate() { this.isEdit = false; this.actionUrl = '{{ route('kategori.store') }}'; this.form = { nama: '', deskripsi: '' }; this.formModal = true; },
        openEdit(item) { this.isEdit = true; this.actionUrl = '/kategori/' + item.id; this.form = { nama: item.nama, deskripsi: item.deskripsi || '' }; this.formModal = true; },
        openDelete(id, name) { this.deleteUrl = '/kategori/' + id; this.deleteName = name; this.deleteModal = true; }
    }">
        <div class="sim-card p-4 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <form method="GET" action="{{ route('kategori.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
                <div class="relative w-full sm:w-64">
                    <x-icon name="search" class="w-4 h-4 text-[#9CA3AF] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama kategori..." class="sim-input pl-9">
                </div>
                <select name="filter_barang" class="sim-select">
                    <option value="">Semua Kategori</option>
                    <option value="ada" @selected(request('filter_barang') === 'ada')>Memiliki Barang</option>
                    <option value="kosong" @selected(request('filter_barang') === 'kosong')>Kosong (0 Barang)</option>
                </select>
                <button type="submit" class="sim-btn-secondary">Filter</button>
                <a href="{{ route('kategori.index') }}" class="sim-btn-secondary">
                    <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                    <span>Reset</span>
                </a>
            </form>
            <button type="button" @click="openCreate()" class="sim-btn-primary shrink-0">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Tambah Kategori</span>
            </button>
        </div>

        <div class="sim-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="sim-table">
                    <thead class="sim-thead">
                        <tr>
                            <th class="sim-th"><x-sort-header column="kode" label="Kode" /></th>
                            <th class="sim-th"><x-sort-header column="nama" label="Nama Kategori" /></th>
                            <th class="sim-th">Deskripsi</th>
                            <th class="sim-th-right"><x-sort-header column="barangs_count" label="Jumlah Barang" /></th>
                            <th class="sim-th-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($kategoris as $k)
                            <tr class="sim-tr">
                                <td class="sim-td font-mono text-[12px] font-medium text-[#111827]">{{ $k->kode }}</td>
                                <td class="sim-td font-medium text-[#111827]">{{ $k->nama }}</td>
                                <td class="sim-td text-[#6B7280]">{{ $k->deskripsi ?: '-' }}</td>
                                <td class="sim-td-num font-medium">{{ $k->barangs_count }}</td>
                                <td class="sim-td text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" @click="openEdit(@js($k->only(['id','nama','deskripsi'])))" class="sim-btn-action">
                                            <x-icon name="pencil" class="w-3.5 h-3.5" />
                                            <span>Ubah</span>
                                        </button>
                                        <button type="button" @click="openDelete({{ $k->id }}, @js($k->nama))" class="sim-btn-action-danger">
                                            <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-empty-state colspan="5" message="Belum ada data kategori." icon="tags" />
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-[#F0F1F3]">{{ $kategoris->links() }}</div>
        </div>

        <x-modal-box showVar="formModal" maxWidth="max-w-md" title="Form Kategori Barang" subtitle="Tambahkan atau perbarui data kategori.">
            <form method="POST" :action="actionUrl" class="space-y-4">
                @csrf
                <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>
                <div>
                    <label class="sim-label">Nama Kategori <span class="text-[#DC2626]">*</span></label>
                    <input type="text" name="nama" x-model="form.nama" required class="sim-input">
                </div>
                <div>
                    <label class="sim-label">Deskripsi</label>
                    <textarea name="deskripsi" x-model="form.deskripsi" rows="3" class="sim-input"></textarea>
                </div>
                <div class="flex items-center justify-between gap-3 pt-4 border-t border-[#F0F1F3]">
                    <span class="text-[12px] text-[#6B7280]">* Wajib diisi</span>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="formModal = false" class="sim-btn-secondary">Batal</button>
                        <button type="submit" :disabled="!form.nama" class="sim-btn-primary">Simpan</button>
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
                <p class="text-[13px] text-[#6B7280] mt-1.5 mb-6">Yakin ingin menghapus kategori <strong class="text-[#111827]" x-text="deleteName"></strong>?</p>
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
