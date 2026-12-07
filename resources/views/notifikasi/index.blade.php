<x-app-layout title="Notifikasi" header="Pusat Notifikasi" subtitle="Pantau pemberitahuan sistem, peringatan stok menipis, dan status persetujuan (hanya-baca).">
    <div x-data="{
        detailModal: false,
        selectedNotif: null,
        openDetail(item) {
            this.selectedNotif = item;
            this.detailModal = true;
        }
    }">
        <div class="sim-card p-4 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <form method="GET" action="{{ route('notifikasi.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
                <div class="relative w-full sm:w-56">
                    <x-icon name="search" class="w-4 h-4 text-[#9CA3AF] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau pesan..." class="sim-input pl-9">
                </div>
                <select name="status" class="sim-select">
                    <option value="">Semua Status</option>
                    <option value="belum" @selected(request('status') === 'belum')>Belum Dibaca</option>
                    <option value="sudah" @selected(request('status') === 'sudah')>Sudah Dibaca</option>
                </select>
                <select name="tipe" class="sim-select">
                    <option value="">Semua Tipe</option>
                    <option value="info" @selected(request('tipe') === 'info')>Info</option>
                    <option value="warning" @selected(request('tipe') === 'warning')>Peringatan</option>
                    <option value="success" @selected(request('tipe') === 'success')>Sukses</option>
                    <option value="danger" @selected(request('tipe') === 'danger')>Penting / Ditolak</option>
                </select>
                <button type="submit" class="sim-btn-secondary">Filter</button>
                <a href="{{ route('notifikasi.index') }}" class="sim-btn-secondary">
                    <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                    <span>Reset</span>
                </a>
            </form>

            <form method="POST" action="{{ route('notifikasi.read-all') }}">
                @csrf
                <button type="submit" class="sim-btn-secondary shrink-0">
                    <x-icon name="check-check" class="w-4 h-4" />
                    <span>Tandai Semua Dibaca</span>
                </button>
            </form>
        </div>

        <div class="sim-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="sim-table">
                    <thead class="sim-thead">
                        <tr>
                            <th class="sim-th"><x-sort-header column="created_at" label="Waktu" /></th>
                            <th class="sim-th"><x-sort-header column="tipe" label="Tipe" /></th>
                            <th class="sim-th"><x-sort-header column="judul" label="Notifikasi" /></th>
                            <th class="sim-th"><x-sort-header column="is_read" label="Status" /></th>
                            <th class="sim-th-right w-24">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($notifikasis as $n)
                            @php
                                $tipeVariant = match($n->tipe) {
                                    'warning' => 'warning',
                                    'success' => 'success',
                                    'danger' => 'danger',
                                    default => 'neutral',
                                };
                            @endphp
                            <tr class="sim-tr {{ $n->is_read ? 'bg-white' : 'bg-[#F9FAFB]' }}">
                                <td class="sim-td text-[12px] text-[#6B7280] whitespace-nowrap tabular-nums">{{ $n->created_at->format('d/m/Y H:i') }}</td>
                                <td class="sim-td"><x-status-badge :variant="$tipeVariant">{{ ucfirst($n->tipe) }}</x-status-badge></td>
                                <td class="sim-td">
                                    <div class="flex items-center gap-2">
                                        @if(! $n->is_read)
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#111111] shrink-0"></span>
                                        @endif
                                        <span class="{{ $n->is_read ? 'font-normal text-[#374151]' : 'font-semibold text-[#111827]' }}">{{ $n->judul }}</span>
                                    </div>
                                    <div class="text-[12px] text-[#6B7280] mt-0.5">{{ $n->pesan }}</div>
                                </td>
                                <td class="sim-td">
                                    <x-status-badge :variant="$n->is_read ? 'success' : 'warning'">
                                        {{ $n->is_read ? 'Dibaca' : 'Belum dibaca' }}
                                    </x-status-badge>
                                </td>
                                <td class="sim-td text-right whitespace-nowrap">
                                    <button type="button"
                                            @click="openDetail({
                                                id: {{ $n->id }},
                                                judul: @js($n->judul),
                                                pesan: @js($n->pesan),
                                                tipe: @js(ucfirst($n->tipe)),
                                                waktu: @js($n->created_at->format('d/m/Y H:i')),
                                                is_read: {{ $n->is_read ? 'true' : 'false' }},
                                                url: @js($n->url),
                                                read_url: @js(route('notifikasi.read', $n))
                                            })"
                                            class="sim-btn-action">
                                        <x-icon name="eye" class="w-3.5 h-3.5" />
                                        <span>Lihat</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <x-empty-state colspan="5" message="Tidak ada notifikasi." icon="bell" />
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-[#F0F1F3]">{{ $notifikasis->links() }}</div>
        </div>

        <!-- Modal Detail Notifikasi (Read-Only) -->
        <x-modal-box showVar="detailModal" maxWidth="max-w-md" title="Detail Notifikasi" subtitle="Informasi lengkap pemberitahuan.">
            <template x-if="selectedNotif">
                <div class="space-y-4">
                    <div class="bg-[#F9FAFB] p-4 rounded-[10px] border border-[#E5E7EB] space-y-2">
                        <div class="flex items-center justify-between text-[12px] text-[#6B7280]">
                            <span x-text="selectedNotif.tipe"></span>
                            <span class="tabular-nums" x-text="selectedNotif.waktu"></span>
                        </div>
                        <h4 class="text-[14px] font-semibold text-[#111827]" x-text="selectedNotif.judul"></h4>
                        <p class="text-[13px] text-[#374151] leading-relaxed" x-text="selectedNotif.pesan"></p>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-[#F0F1F3]">
                        <template x-if="!selectedNotif.is_read">
                            <form method="POST" :action="selectedNotif.read_url">
                                @csrf
                                <button type="submit" class="sim-btn-secondary">Tandai Dibaca</button>
                            </form>
                        </template>
                        <template x-if="selectedNotif.url">
                            <a :href="selectedNotif.url" class="sim-btn-primary">Buka Halaman</a>
                        </template>
                        <button type="button" @click="detailModal = false" class="sim-btn-secondary">Tutup</button>
                    </div>
                </div>
            </template>
        </x-modal-box>
    </div>
</x-app-layout>
