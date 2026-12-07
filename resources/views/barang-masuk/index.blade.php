<x-app-layout title="Transaksi Barang Masuk" header="Transaksi Barang Masuk" subtitle="Catat dan kelola penerimaan barang dari supplier.">
    <div x-data="{
        formModal: false, deleteModal: false, isEdit: false,
        actionUrl: '{{ route('barang-masuk.store') }}', deleteUrl: '', deleteName: '',
        form: { tanggal: '{{ date('Y-m-d') }}', barang_id: '{{ $barangs->first()?->id }}', supplier_id: '{{ $suppliers->first()?->id }}', jumlah: 1, harga_satuan: 0, keterangan: '' },
        openCreate() {
            this.isEdit = false;
            this.actionUrl = '{{ route('barang-masuk.store') }}';
            this.form = { tanggal: '{{ date('Y-m-d') }}', barang_id: '{{ $barangs->first()?->id }}', supplier_id: '{{ $suppliers->first()?->id }}', jumlah: 1, harga_satuan: {{ $barangs->first()?->harga_satuan ?? 0 }}, keterangan: '' };
            this.formModal = true;
        },
        openEdit(item) {
            this.isEdit = true;
            this.actionUrl = '/barang-masuk/' + item.id;
            this.form = { tanggal: item.tanggal.substring(0, 10), barang_id: item.barang_id, supplier_id: item.supplier_id, jumlah: item.jumlah, harga_satuan: item.harga_satuan, keterangan: item.keterangan || '' };
            this.formModal = true;
        },
        openDelete(id, nomor) {
            this.deleteUrl = '/barang-masuk/' + id;
            this.deleteName = nomor;
            this.deleteModal = true;
        }
    }">
        <div class="sim-card p-4 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <form method="GET" action="{{ route('barang-masuk.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
                <div class="relative w-full sm:w-56">
                    <x-icon name="search" class="w-4 h-4 text-[#9CA3AF] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor, barang, supplier..." class="sim-input pl-9">
                </div>
                <select name="supplier_id" class="sim-select">
                    <option value="">Semua Supplier</option>
                    @foreach($suppliers as $s)<option value="{{ $s->id }}" @selected((string) request('supplier_id') === (string) $s->id)>{{ $s->nama }}</option>@endforeach
                </select>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="sim-input w-auto">
                <button type="submit" class="sim-btn-secondary">Filter</button>
                <a href="{{ route('barang-masuk.index') }}" class="sim-btn-secondary">
                    <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                    <span>Reset</span>
                </a>
            </form>
            <button type="button" @click="openCreate()" class="sim-btn-primary shrink-0">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Catat Barang Masuk</span>
            </button>
        </div>

        <div class="sim-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="sim-table">
                    <thead class="sim-thead">
                        <tr>
                            <th class="sim-th"><x-sort-header column="nomor_transaksi" label="No. Transaksi" /></th>
                            <th class="sim-th"><x-sort-header column="tanggal" label="Tanggal" /></th>
                            <th class="sim-th">Barang &amp; Supplier</th>
                            <th class="sim-th-right"><x-sort-header column="jumlah" label="Jumlah" /></th>
                            <th class="sim-th-right"><x-sort-header column="total_harga" label="Total Nilai" /></th>
                            <th class="sim-th-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($barangMasuks as $bm)
                            <tr class="sim-tr">
                                <td class="sim-td font-mono text-[12px] font-medium text-[#111827]">{{ $bm->nomor_transaksi }}</td>
                                <td class="sim-td text-[#6B7280] whitespace-nowrap tabular-nums">{{ $bm->tanggal->format('d/m/Y') }}</td>
                                <td class="sim-td">
                                    <div class="font-medium text-[#111827]">{{ $bm->barang->nama }}</div>
                                    <div class="text-[12px] text-[#6B7280]">Supplier: {{ $bm->supplier->nama }} &bull; Oleh: {{ $bm->user->name }}</div>
                                </td>
                                <td class="sim-td-num font-semibold text-[#111827]">+{{ number_format($bm->jumlah) }} {{ $bm->barang->satuan->singkatan }}</td>
                                <td class="sim-td-num font-medium">Rp {{ number_format((float) $bm->total_harga, 0, ',', '.') }}</td>
                                <td class="sim-td text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('barang-masuk.cetak', $bm) }}" target="_blank" class="sim-btn-action">
                                            <x-icon name="printer" class="w-3.5 h-3.5" />
                                            <span>Cetak</span>
                                        </a>
                                        <button type="button" @click="openEdit(@js($bm->only(['id','tanggal','barang_id','supplier_id','jumlah','harga_satuan','keterangan'])))" class="sim-btn-action">
                                            <x-icon name="pencil" class="w-3.5 h-3.5" />
                                            <span>Ubah</span>
                                        </button>
                                        <button type="button" @click="openDelete({{ $bm->id }}, @js($bm->nomor_transaksi))" class="sim-btn-action-danger">
                                            <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-empty-state colspan="6" message="Belum ada transaksi barang masuk." icon="arrow-down-left" />
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-[#F0F1F3]">{{ $barangMasuks->links() }}</div>
        </div>

        <x-modal-box showVar="formModal" maxWidth="max-w-lg" title="Form Transaksi Barang Masuk" subtitle="Catat atau perbarui transaksi penerimaan barang.">
            <form method="POST" :action="actionUrl" class="space-y-4">
                @csrf
                <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="sim-label">Tanggal <span class="text-[#DC2626]">*</span></label>
                        <input type="date" name="tanggal" x-model="form.tanggal" required class="sim-input">
                    </div>
                    <div>
                        <label class="sim-label">Supplier <span class="text-[#DC2626]">*</span></label>
                        <select name="supplier_id" x-model="form.supplier_id" required class="sim-select w-full">
                            @foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->nama }}</option>@endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2" x-show="!isEdit">
                        <label class="sim-label">Barang <span class="text-[#DC2626]">*</span></label>
                        <select name="barang_id" x-model="form.barang_id" :disabled="isEdit" required class="sim-select w-full">
                            @foreach($barangs as $b)<option value="{{ $b->id }}">{{ $b->kode }} - {{ $b->nama }} (Stok: {{ $b->stok }})</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="sim-label">Jumlah Masuk <span class="text-[#DC2626]">*</span></label>
                        <input type="number" name="jumlah" x-model="form.jumlah" min="1" required class="sim-input tabular-nums">
                    </div>
                    <div>
                        <label class="sim-label">Harga Satuan (Rp) <span class="text-[#DC2626]">*</span></label>
                        <input type="number" name="harga_satuan" x-model="form.harga_satuan" min="0" step="100" required class="sim-input tabular-nums">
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
                        <button type="submit" :disabled="!form.jumlah || form.jumlah < 1" class="sim-btn-primary">Simpan</button>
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
                <p class="text-[13px] text-[#6B7280] mt-1.5 mb-6">Hapus transaksi <strong class="text-[#111827]" x-text="deleteName"></strong>? Stok barang akan dikurangi kembali.</p>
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
