<x-app-layout title="Master Data Barang" header="Master Data Barang" subtitle="Kelola daftar barang, stok minimum, lokasi penyimpanan, dan harga satuan.">
    <div x-data="{
        formModal: false, deleteModal: false, detailModal: false, isEdit: false,
        actionUrl: '{{ route('barang.store') }}', deleteUrl: '', deleteName: '',
        detailLoading: false, detailData: null,
        form: { nama: '', kategori_id: '', satuan_id: '', lokasi_id: '', stok: 0, stok_minimum: {{ $defaultMinStok }}, harga_satuan: 0, deskripsi: '' },
        openCreate() {
            this.isEdit = false;
            this.actionUrl = '{{ route('barang.store') }}';
            this.form = { nama: '', kategori_id: '{{ $kategoris->first()?->id }}', satuan_id: '{{ $satuans->first()?->id }}', lokasi_id: '{{ $lokasis->first()?->id }}', stok: 0, stok_minimum: {{ $defaultMinStok }}, harga_satuan: 0, deskripsi: '' };
            this.formModal = true;
        },
        openEdit(item) {
            this.isEdit = true;
            this.actionUrl = '/barang/' + item.id;
            this.form = { nama: item.nama, kategori_id: item.kategori_id, satuan_id: item.satuan_id, lokasi_id: item.lokasi_id, stok: item.stok, stok_minimum: item.stok_minimum, harga_satuan: item.harga_satuan, deskripsi: item.deskripsi || '' };
            this.formModal = true;
        },
        openDelete(id, name) {
            this.deleteUrl = '/barang/' + id;
            this.deleteName = name;
            this.deleteModal = true;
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
        <!-- Toolbar -->
        <div class="sim-card p-4 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <form method="GET" action="{{ route('barang.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
                <div class="relative w-full sm:w-56">
                    <x-icon name="search" class="w-4 h-4 text-[#9CA3AF] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama barang..." class="sim-input pl-9">
                </div>
                <select name="kategori_id" class="sim-select">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $k)
                        <option value="{{ $k->id }}" @selected((string) request('kategori_id') === (string) $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>
                <select name="lokasi_id" class="sim-select">
                    <option value="">Semua Lokasi</option>
                    @foreach($lokasis as $l)
                        <option value="{{ $l->id }}" @selected((string) request('lokasi_id') === (string) $l->id)>{{ $l->nama_gudang }}</option>
                    @endforeach
                </select>
                <button type="submit" class="sim-btn-secondary">Filter</button>
                <a href="{{ route('barang.index') }}" class="sim-btn-secondary">
                    <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                    <span>Reset</span>
                </a>
            </form>
            <button type="button" @click="openCreate()" class="sim-btn-primary shrink-0">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Tambah Barang</span>
            </button>
        </div>

        <!-- Tabel -->
        <div class="sim-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="sim-table">
                    <thead class="sim-thead">
                        <tr>
                            <th class="sim-th"><x-sort-header column="kode" label="Kode & Foto" /></th>
                            <th class="sim-th"><x-sort-header column="nama" label="Nama Barang" /></th>
                            <th class="sim-th">Lokasi</th>
                            <th class="sim-th-right"><x-sort-header column="stok" label="Stok" /></th>
                            <th class="sim-th-right"><x-sort-header column="harga_satuan" label="Harga Satuan" /></th>
                            <th class="sim-th-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($barangs as $b)
                            <tr class="sim-tr">
                                <td class="sim-td">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $b->foto_url }}" alt="{{ $b->nama }}" class="w-9 h-9 rounded-[6px] object-cover border border-[#E5E7EB] bg-[#F9FAFB] shrink-0">
                                        <span class="font-mono text-[12px] font-medium text-[#111827]">{{ $b->kode }}</span>
                                    </div>
                                </td>
                                <td class="sim-td">
                                    <div class="font-medium text-[#111827]">{{ $b->nama }}</div>
                                    <div class="text-[12px] text-[#6B7280]">{{ $b->kategori->nama }} &bull; {{ $b->satuan->singkatan }}</div>
                                </td>
                                <td class="sim-td">
                                    <div class="font-medium text-[#111827]">{{ $b->lokasi->nama_gudang }}</div>
                                    <div class="text-[12px] text-[#6B7280]">{{ $b->lokasi->rak }}</div>
                                </td>
                                <td class="sim-td-num">
                                    <x-status-badge :variant="$b->is_menipis ? 'warning' : 'success'">
                                        {{ number_format($b->stok) }} {{ $b->satuan->singkatan }}
                                    </x-status-badge>
                                    <div class="text-[11px] text-[#6B7280] mt-0.5">Efektif: {{ number_format($b->sisa_stok_efektif) }}</div>
                                </td>
                                <td class="sim-td-num font-medium">Rp {{ number_format((float) $b->harga_satuan, 0, ',', '.') }}</td>
                                <td class="sim-td text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" @click="openDetail({{ $b->id }})" class="sim-btn-action">
                                            <x-icon name="eye" class="w-3.5 h-3.5" />
                                            <span>Lihat</span>
                                        </button>
                                        <button type="button" @click="openEdit(@js($b->only(['id','nama','kategori_id','satuan_id','lokasi_id','stok','stok_minimum','harga_satuan','deskripsi'])))" class="sim-btn-action">
                                            <x-icon name="pencil" class="w-3.5 h-3.5" />
                                            <span>Ubah</span>
                                        </button>
                                        <button type="button" @click="openDelete({{ $b->id }}, @js($b->nama))" class="sim-btn-action-danger">
                                            <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-empty-state colspan="6" message="Belum ada data barang." icon="package" />
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-[#F0F1F3]">{{ $barangs->links() }}</div>
        </div>

        <!-- Modal Tambah / Edit Barang -->
        <x-modal-box showVar="formModal" maxWidth="max-w-xl" title="Form Master Data Barang" subtitle="Lengkapi informasi barang sesuai kategori dan lokasi.">
            <form method="POST" :action="actionUrl" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>

                <div>
                    <label class="sim-label">Nama Barang <span class="text-[#DC2626]">*</span></label>
                    <input type="text" name="nama" x-model="form.nama" required class="sim-input">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="sim-label">Kategori <span class="text-[#DC2626]">*</span></label>
                        <select name="kategori_id" x-model="form.kategori_id" required class="sim-select w-full">
                            @foreach($kategoris as $k)<option value="{{ $k->id }}">{{ $k->nama }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="sim-label">Satuan <span class="text-[#DC2626]">*</span></label>
                        <select name="satuan_id" x-model="form.satuan_id" required class="sim-select w-full">
                            @foreach($satuans as $s)<option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->singkatan }})</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="sim-label">Lokasi / Rak <span class="text-[#DC2626]">*</span></label>
                        <select name="lokasi_id" x-model="form.lokasi_id" required class="sim-select w-full">
                            @foreach($lokasis as $l)<option value="{{ $l->id }}">{{ $l->nama_gudang }} - {{ $l->rak }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="sim-label">Harga Satuan (Rp) <span class="text-[#DC2626]">*</span></label>
                        <input type="number" name="harga_satuan" x-model="form.harga_satuan" min="0" step="100" required class="sim-input tabular-nums">
                    </div>
                    <div x-show="!isEdit">
                        <label class="sim-label">Stok Awal <span class="text-[#DC2626]">*</span></label>
                        <input type="number" name="stok" x-model="form.stok" min="0" :required="!isEdit" class="sim-input tabular-nums">
                    </div>
                    <div>
                        <label class="sim-label">Stok Minimum <span class="text-[#DC2626]">*</span></label>
                        <input type="number" name="stok_minimum" x-model="form.stok_minimum" min="0" required class="sim-input tabular-nums">
                    </div>
                </div>

                <div>
                    <label class="sim-label">Foto Barang (Opsional, JPG/PNG/WEBP maks 2MB)</label>
                    <input type="file" name="foto" accept="image/*" class="w-full text-[12px] text-[#6B7280] file:mr-3 file:py-1.5 file:px-3 file:rounded-[6px] file:border file:border-[#D1D5DB] file:text-[12px] file:font-medium file:bg-white file:text-[#111827] hover:file:bg-[#F9FAFB]">
                </div>

                <div>
                    <label class="sim-label">Deskripsi</label>
                    <textarea name="deskripsi" x-model="form.deskripsi" rows="2" class="sim-input"></textarea>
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

        <!-- Modal Detail Barang + Kartu Stok -->
        <x-modal-box showVar="detailModal" maxWidth="max-w-3xl" title="Detail Barang & Riwayat Kartu Stok" subtitle="Informasi lengkap barang dan 25 mutasi stok terakhir.">
            <template x-if="detailLoading">
                <div class="space-y-4 py-2">
                    <div class="h-24 sim-skeleton w-full"></div>
                    <div class="h-40 sim-skeleton w-full"></div>
                </div>
            </template>
            <template x-if="!detailLoading && detailData">
                <div class="space-y-5">
                    <div class="flex flex-col sm:flex-row gap-5 items-start bg-[#F9FAFB] p-4 rounded-[10px] border border-[#E5E7EB]">
                        <img :src="detailData.barang.foto_url" class="w-20 h-20 rounded-[8px] object-cover border border-[#E5E7EB] bg-white shrink-0">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-[13px] flex-1">
                            <div><span class="text-[#6B7280]">Kode:</span> <span class="font-mono font-semibold text-[#111827]" x-text="detailData.barang.kode"></span></div>
                            <div><span class="text-[#6B7280]">Nama:</span> <span class="font-semibold text-[#111827]" x-text="detailData.barang.nama"></span></div>
                            <div><span class="text-[#6B7280]">Kategori:</span> <span class="font-medium text-[#111827]" x-text="detailData.barang.kategori"></span></div>
                            <div><span class="text-[#6B7280]">Satuan:</span> <span class="font-medium text-[#111827]" x-text="detailData.barang.satuan"></span></div>
                            <div><span class="text-[#6B7280]">Lokasi:</span> <span class="font-medium text-[#111827]" x-text="detailData.barang.lokasi"></span></div>
                            <div><span class="text-[#6B7280]">Harga:</span> <span class="font-semibold text-[#111827] tabular-nums" x-text="'Rp ' + detailData.barang.harga_satuan"></span></div>
                            <div><span class="text-[#6B7280]">Stok Sistem:</span> <span class="font-semibold text-[#111827] tabular-nums" x-text="detailData.barang.stok"></span> <span class="text-[#6B7280]">(Min: <span x-text="detailData.barang.stok_minimum"></span>)</span></div>
                            <div><span class="text-[#6B7280]">Sisa Efektif:</span> <span class="font-semibold text-[#111827] tabular-nums" x-text="detailData.barang.sisa_efektif"></span> <span class="text-[#6B7280]">(Pending: <span x-text="detailData.barang.pending_keluar"></span>)</span></div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-[12px] font-semibold uppercase tracking-wider text-[#6B7280] mb-2">Riwayat Kartu Stok (25 Terakhir)</h4>
                        <div class="max-h-64 overflow-y-auto border border-[#E5E7EB] rounded-[10px]">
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
                    </div>

                    <div class="flex justify-end pt-3 border-t border-[#F0F1F3]">
                        <button type="button" @click="detailModal = false" class="sim-btn-secondary">Tutup</button>
                    </div>
                </div>
            </template>
        </x-modal-box>

        <!-- Modal Konfirmasi Hapus -->
        <x-modal-box showVar="deleteModal" maxWidth="max-w-sm">
            <div class="text-center">
                <div class="mx-auto w-11 h-11 rounded-full bg-red-50 text-[#DC2626] flex items-center justify-center mb-3">
                    <x-icon name="trash-2" class="w-5 h-5" />
                </div>
                <h3 class="text-[16px] font-semibold text-[#111827]">Konfirmasi Hapus</h3>
                <p class="text-[13px] text-[#6B7280] mt-1.5 mb-6">Yakin ingin menghapus barang <strong class="text-[#111827]" x-text="deleteName"></strong>?</p>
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
