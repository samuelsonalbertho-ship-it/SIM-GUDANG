<x-app-layout title="Transaksi Barang Keluar" header="Transaksi Barang Keluar & Persetujuan" subtitle="Ajukan pengeluaran barang dan kelola persetujuan Manager / Admin.">
    @php $role = auth()->user()->role; @endphp
    <div x-data="{
        formModal: false, deleteModal: false, approveModal: false, rejectModal: false, isEdit: false,
        actionUrl: '{{ route('barang-keluar.store') }}', deleteUrl: '', deleteName: '',
        approveUrl: '', rejectUrl: '', targetNomor: '', catatanApproval: '',
        form: { tanggal: '{{ date('Y-m-d') }}', barang_id: '{{ $barangs->first()?->id }}', jumlah: 1, tujuan: '', keterangan: '' },
        openCreate() {
            this.isEdit = false;
            this.actionUrl = '{{ route('barang-keluar.store') }}';
            this.form = { tanggal: '{{ date('Y-m-d') }}', barang_id: '{{ $barangs->first()?->id }}', jumlah: 1, tujuan: '', keterangan: '' };
            this.formModal = true;
        },
        openEdit(item) {
            this.isEdit = true;
            this.actionUrl = '/barang-keluar/' + item.id;
            this.form = { tanggal: item.tanggal.substring(0, 10), barang_id: item.barang_id, jumlah: item.jumlah, tujuan: item.tujuan, keterangan: item.keterangan || '' };
            this.formModal = true;
        },
        openDelete(id, nomor) { this.deleteUrl = '/barang-keluar/' + id; this.deleteName = nomor; this.deleteModal = true; },
        openApprove(id, nomor) { this.approveUrl = '/barang-keluar/' + id + '/approve'; this.targetNomor = nomor; this.catatanApproval = ''; this.approveModal = true; },
        openReject(id, nomor) { this.rejectUrl = '/barang-keluar/' + id + '/reject'; this.targetNomor = nomor; this.catatanApproval = ''; this.rejectModal = true; }
    }">
        <div class="sim-card p-4 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <form method="GET" action="{{ route('barang-keluar.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
                <div class="relative w-full sm:w-56">
                    <x-icon name="search" class="w-4 h-4 text-[#9CA3AF] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor, barang, tujuan..." class="sim-input pl-9">
                </div>
                <select name="status" class="sim-select">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" @selected(request('status') === 'Menunggu')>Menunggu</option>
                    <option value="Disetujui" @selected(request('status') === 'Disetujui')>Disetujui</option>
                    <option value="Ditolak" @selected(request('status') === 'Ditolak')>Ditolak</option>
                </select>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="sim-input w-auto">
                <button type="submit" class="sim-btn-secondary">Filter</button>
                <a href="{{ route('barang-keluar.index') }}" class="sim-btn-secondary">
                    <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                    <span>Reset</span>
                </a>
            </form>
            @if(in_array($role, ['Admin', 'Staf']))
                <button type="button" @click="openCreate()" class="sim-btn-primary shrink-0">
                    <x-icon name="plus" class="w-4 h-4" />
                    <span>Ajukan Barang Keluar</span>
                </button>
            @endif
        </div>

        <div class="sim-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="sim-table">
                    <thead class="sim-thead">
                        <tr>
                            <th class="sim-th"><x-sort-header column="nomor_transaksi" label="No. Transaksi" /></th>
                            <th class="sim-th"><x-sort-header column="tanggal" label="Tanggal" /></th>
                            <th class="sim-th">Barang &amp; Tujuan</th>
                            <th class="sim-th-right"><x-sort-header column="jumlah" label="Jumlah" /></th>
                            <th class="sim-th"><x-sort-header column="status" label="Status" /></th>
                            <th class="sim-th-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($barangKeluars as $bk)
                            @php
                                $variant = match($bk->status) {
                                    'Disetujui' => 'success',
                                    'Menunggu' => 'warning',
                                    default => 'danger',
                                };
                            @endphp
                            <tr class="sim-tr">
                                <td class="sim-td font-mono text-[12px] font-medium text-[#111827]">{{ $bk->nomor_transaksi }}</td>
                                <td class="sim-td text-[#6B7280] whitespace-nowrap tabular-nums">{{ $bk->tanggal->format('d/m/Y') }}</td>
                                <td class="sim-td">
                                    <div class="font-medium text-[#111827]">{{ $bk->barang->nama }}</div>
                                    <div class="text-[12px] text-[#6B7280]">Tujuan: {{ $bk->tujuan }} &bull; Pengaju: {{ $bk->user->name }}</div>
                                    @if($bk->approver)
                                        <div class="text-[11px] text-[#6B7280]">Diproses: {{ $bk->approver->name }} ({{ $bk->catatan_approval }})</div>
                                    @endif
                                </td>
                                <td class="sim-td-num font-semibold">{{ number_format($bk->jumlah) }} {{ $bk->barang->satuan->singkatan }}</td>
                                <td class="sim-td">
                                    <x-status-badge :variant="$variant">{{ $bk->status }}</x-status-badge>
                                </td>
                                <td class="sim-td text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('barang-keluar.cetak', $bk) }}" target="_blank" class="sim-btn-action">
                                            <x-icon name="printer" class="w-3.5 h-3.5" />
                                            <span>Cetak</span>
                                        </a>

                                        @if($bk->isMenunggu())
                                            @if(in_array($role, ['Admin', 'Manager']))
                                                <button type="button" @click="openApprove({{ $bk->id }}, @js($bk->nomor_transaksi))" class="sim-btn-primary min-h-[30px] px-2.5 py-1 text-xs">
                                                    <x-icon name="check" class="w-3.5 h-3.5" />
                                                    <span>Setujui</span>
                                                </button>
                                                <button type="button" @click="openReject({{ $bk->id }}, @js($bk->nomor_transaksi))" class="sim-btn-action-danger">
                                                    <x-icon name="x" class="w-3.5 h-3.5" />
                                                    <span>Tolak</span>
                                                </button>
                                            @endif
                                            @if(in_array($role, ['Admin', 'Staf']))
                                                <button type="button" @click="openEdit(@js($bk->only(['id','tanggal','barang_id','jumlah','tujuan','keterangan'])))" class="sim-btn-action">
                                                    <x-icon name="pencil" class="w-3.5 h-3.5" />
                                                    <span>Ubah</span>
                                                </button>
                                                <button type="button" @click="openDelete({{ $bk->id }}, @js($bk->nomor_transaksi))" class="sim-btn-action-danger">
                                                    <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                                    <span>Hapus</span>
                                                </button>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-1 text-[11px] font-medium text-[#9CA3AF]">
                                                <x-icon name="lock" class="w-3 h-3" />
                                                <span>Terkunci</span>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-empty-state colspan="6" message="Belum ada transaksi barang keluar." icon="arrow-up-right" />
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-[#F0F1F3]">{{ $barangKeluars->links() }}</div>
        </div>

        <!-- Modal Pengajuan / Edit -->
        <x-modal-box showVar="formModal" maxWidth="max-w-lg" title="Form Pengajuan Barang Keluar" subtitle="Lengkapi detail barang dan tujuan pengeluaran.">
            <form method="POST" :action="actionUrl" class="space-y-4">
                @csrf
                <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="sim-label">Tanggal <span class="text-[#DC2626]">*</span></label>
                        <input type="date" name="tanggal" x-model="form.tanggal" required class="sim-input">
                    </div>
                    <div>
                        <label class="sim-label">Jumlah Keluar <span class="text-[#DC2626]">*</span></label>
                        <input type="number" name="jumlah" x-model="form.jumlah" min="1" required class="sim-input tabular-nums">
                    </div>
                    <div class="sm:col-span-2" x-show="!isEdit">
                        <label class="sim-label">Barang (Menampilkan Sisa Stok Efektif) <span class="text-[#DC2626]">*</span></label>
                        <select name="barang_id" x-model="form.barang_id" :disabled="isEdit" required class="sim-select w-full">
                            @foreach($barangs as $b)
                                <option value="{{ $b->id }}">{{ $b->kode }} - {{ $b->nama }} (Sisa Efektif: {{ $b->sisa_stok_efektif }} {{ $b->satuan->singkatan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="sim-label">Tujuan Pengeluaran <span class="text-[#DC2626]">*</span></label>
                        <input type="text" name="tujuan" x-model="form.tujuan" required placeholder="Contoh: Divisi Packing / Cabang Surabaya" class="sim-input">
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
                        <button type="submit" :disabled="!form.tujuan || !form.jumlah || form.jumlah < 1" class="sim-btn-primary">Simpan Pengajuan</button>
                    </div>
                </div>
            </form>
        </x-modal-box>

        <!-- Modal Approve -->
        <x-modal-box showVar="approveModal" maxWidth="max-w-md">
            <form method="POST" :action="approveUrl" class="space-y-4">
                @csrf
                <div class="text-center">
                    <div class="mx-auto w-11 h-11 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                        <x-icon name="check" class="w-5 h-5" />
                    </div>
                    <h3 class="text-[16px] font-semibold text-[#111827]">Setujui Pengajuan Barang Keluar</h3>
                    <p class="text-[13px] text-[#6B7280] mt-1.5">Setujui pengeluaran barang <strong class="text-[#111827]" x-text="targetNomor"></strong>? Stok barang akan langsung dikurangi setelah disetujui.</p>
                </div>
                <div>
                    <label class="sim-label">Catatan Persetujuan (Opsional)</label>
                    <input type="text" name="catatan_approval" x-model="catatanApproval" placeholder="Disetujui sesuai kebutuhan" class="sim-input">
                </div>
                <div class="flex justify-center gap-2.5 pt-2">
                    <button type="button" @click="approveModal = false" class="sim-btn-secondary flex-1">Batal</button>
                    <button type="submit" class="sim-btn-primary flex-1">Ya, Setujui</button>
                </div>
            </form>
        </x-modal-box>

        <!-- Modal Reject -->
        <x-modal-box showVar="rejectModal" maxWidth="max-w-md">
            <form method="POST" :action="rejectUrl" class="space-y-4">
                @csrf
                <div class="text-center">
                    <div class="mx-auto w-11 h-11 rounded-full bg-red-50 text-[#DC2626] flex items-center justify-center mb-3">
                        <x-icon name="x" class="w-5 h-5" />
                    </div>
                    <h3 class="text-[16px] font-semibold text-[#111827]">Tolak Pengajuan Barang Keluar</h3>
                    <p class="text-[13px] text-[#6B7280] mt-1.5">Tolak pengeluaran barang <strong class="text-[#111827]" x-text="targetNomor"></strong>?</p>
                </div>
                <div>
                    <label class="sim-label">Alasan Penolakan <span class="text-[#DC2626]">*</span></label>
                    <input type="text" name="catatan_approval" x-model="catatanApproval" required placeholder="Alasan penolakan..." class="sim-input">
                </div>
                <div class="flex justify-center gap-2.5 pt-2">
                    <button type="button" @click="rejectModal = false" class="sim-btn-secondary flex-1">Batal</button>
                    <button type="submit" :disabled="!catatanApproval" class="sim-btn-danger flex-1">Ya, Tolak</button>
                </div>
            </form>
        </x-modal-box>

        <!-- Modal Delete -->
        <x-modal-box showVar="deleteModal" maxWidth="max-w-sm">
            <div class="text-center">
                <div class="mx-auto w-11 h-11 rounded-full bg-red-50 text-[#DC2626] flex items-center justify-center mb-3">
                    <x-icon name="trash-2" class="w-5 h-5" />
                </div>
                <h3 class="text-[16px] font-semibold text-[#111827]">Konfirmasi Hapus</h3>
                <p class="text-[13px] text-[#6B7280] mt-1.5 mb-6">Hapus pengajuan <strong class="text-[#111827]" x-text="deleteName"></strong>?</p>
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
