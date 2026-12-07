<x-app-layout title="Data Supplier" header="Data Supplier" subtitle="Kelola daftar pemasok dan informasi kontak supplier.">
    <div x-data="{
        formModal: false, deleteModal: false, isEdit: false,
        actionUrl: '{{ route('supplier.store') }}', deleteUrl: '', deleteName: '',
        form: { nama: '', kontak_person: '', telepon: '', email: '', alamat: '' },
        openCreate() { this.isEdit = false; this.actionUrl = '{{ route('supplier.store') }}'; this.form = { nama: '', kontak_person: '', telepon: '', email: '', alamat: '' }; this.formModal = true; },
        openEdit(item) { this.isEdit = true; this.actionUrl = '/supplier/' + item.id; this.form = { nama: item.nama, kontak_person: item.kontak_person || '', telepon: item.telepon || '', email: item.email || '', alamat: item.alamat || '' }; this.formModal = true; },
        openDelete(id, name) { this.deleteUrl = '/supplier/' + id; this.deleteName = name; this.deleteModal = true; }
    }">
        <div class="sim-card p-4 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <form method="GET" action="{{ route('supplier.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
                <div class="relative w-full sm:w-64">
                    <x-icon name="search" class="w-4 h-4 text-[#9CA3AF] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama, kontak, telepon..." class="sim-input pl-9">
                </div>
                <select name="filter_transaksi" class="sim-select">
                    <option value="">Semua Supplier</option>
                    <option value="ada" @selected(request('filter_transaksi') === 'ada')>Pernah Transaksi</option>
                    <option value="kosong" @selected(request('filter_transaksi') === 'kosong')>Belum Transaksi</option>
                </select>
                <button type="submit" class="sim-btn-secondary">Filter</button>
                <a href="{{ route('supplier.index') }}" class="sim-btn-secondary">
                    <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                    <span>Reset</span>
                </a>
            </form>
            <button type="button" @click="openCreate()" class="sim-btn-primary shrink-0">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Tambah Supplier</span>
            </button>
        </div>

        <div class="sim-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="sim-table">
                    <thead class="sim-thead">
                        <tr>
                            <th class="sim-th"><x-sort-header column="kode" label="Kode" /></th>
                            <th class="sim-th"><x-sort-header column="nama" label="Nama Supplier" /></th>
                            <th class="sim-th"><x-sort-header column="kontak_person" label="Kontak Person" /></th>
                            <th class="sim-th"><x-sort-header column="telepon" label="Telepon / Email" /></th>
                            <th class="sim-th-right"><x-sort-header column="barang_masuks_count" label="Transaksi" /></th>
                            <th class="sim-th-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($suppliers as $s)
                            <tr class="sim-tr">
                                <td class="sim-td font-mono text-[12px] font-medium text-[#111827]">{{ $s->kode }}</td>
                                <td class="sim-td">
                                    <div class="font-medium text-[#111827]">{{ $s->nama }}</div>
                                    <div class="text-[12px] text-[#6B7280] truncate max-w-xs">{{ $s->alamat ?: '-' }}</div>
                                </td>
                                <td class="sim-td text-[#374151]">{{ $s->kontak_person ?: '-' }}</td>
                                <td class="sim-td">
                                    <div class="font-medium text-[#111827] tabular-nums">{{ $s->telepon ?: '-' }}</div>
                                    <div class="text-[12px] text-[#6B7280]">{{ $s->email ?: '-' }}</div>
                                </td>
                                <td class="sim-td-num font-medium">{{ $s->barang_masuks_count }}</td>
                                <td class="sim-td text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" @click="openEdit(@js($s->only(['id','nama','kontak_person','telepon','email','alamat'])))" class="sim-btn-action">
                                            <x-icon name="pencil" class="w-3.5 h-3.5" />
                                            <span>Ubah</span>
                                        </button>
                                        <button type="button" @click="openDelete({{ $s->id }}, @js($s->nama))" class="sim-btn-action-danger">
                                            <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-empty-state colspan="6" message="Belum ada data supplier." icon="truck" />
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-[#F0F1F3]">{{ $suppliers->links() }}</div>
        </div>

        <x-modal-box showVar="formModal" maxWidth="max-w-lg" title="Form Data Supplier" subtitle="Tambahkan atau perbarui informasi supplier.">
            <form method="POST" :action="actionUrl" class="space-y-4">
                @csrf
                <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="sim-label">Nama Supplier <span class="text-[#DC2626]">*</span></label>
                        <input type="text" name="nama" x-model="form.nama" required class="sim-input">
                    </div>
                    <div>
                        <label class="sim-label">Kontak Person</label>
                        <input type="text" name="kontak_person" x-model="form.kontak_person" class="sim-input">
                    </div>
                    <div>
                        <label class="sim-label">Telepon</label>
                        <input type="text" name="telepon" x-model="form.telepon" class="sim-input">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="sim-label">Email</label>
                        <input type="email" name="email" x-model="form.email" class="sim-input">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="sim-label">Alamat</label>
                        <textarea name="alamat" x-model="form.alamat" rows="2" class="sim-input"></textarea>
                    </div>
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
                <p class="text-[13px] text-[#6B7280] mt-1.5 mb-6">Yakin ingin menghapus supplier <strong class="text-[#111827]" x-text="deleteName"></strong>?</p>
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
