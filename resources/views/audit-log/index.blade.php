<x-app-layout title="Audit Log" header="Audit Log Aktivitas Sistem (Read-Only)" subtitle="Rekaman riwayat aktivitas pengguna dan perubahan data sistem (hanya-baca).">
    <div x-data="{
        diffModal: false, selectedLog: null,
        openDiff(log) { this.selectedLog = log; this.diffModal = true; }
    }">
        <div class="sim-card p-4 mb-6">
            <form method="GET" action="{{ route('audit-log.index') }}" class="flex flex-wrap items-center gap-2.5">
                <div class="relative w-full sm:w-64">
                    <x-icon name="search" class="w-4 h-4 text-[#9CA3AF] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari user, modul, deskripsi, IP..." class="sim-input pl-9">
                </div>
                <select name="aksi" class="sim-select">
                    <option value="">Semua Aksi</option>
                    @foreach($aksiList as $a)<option value="{{ $a }}" @selected(request('aksi') === $a)>{{ $a }}</option>@endforeach
                </select>
                <select name="modul" class="sim-select">
                    <option value="">Semua Modul</option>
                    @foreach($modulList as $m)<option value="{{ $m }}" @selected(request('modul') === $m)>{{ $m }}</option>@endforeach
                </select>
                <button type="submit" class="sim-btn-secondary">Filter</button>
                <a href="{{ route('audit-log.index') }}" class="sim-btn-secondary">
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
                            <th class="sim-th"><x-sort-header column="created_at" label="Waktu" /></th>
                            <th class="sim-th"><x-sort-header column="user_name" label="Pengguna" /></th>
                            <th class="sim-th"><x-sort-header column="aksi" label="Aksi" /></th>
                            <th class="sim-th"><x-sort-header column="modul" label="Modul" /></th>
                            <th class="sim-th">Deskripsi &amp; IP</th>
                            <th class="sim-th-right w-24">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($logs as $log)
                            <tr class="sim-tr">
                                <td class="sim-td text-[12px] text-[#6B7280] whitespace-nowrap tabular-nums">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                <td class="sim-td font-medium text-[#111827] whitespace-nowrap">{{ $log->user_name }}</td>
                                <td class="sim-td"><x-status-badge variant="neutral" :dot="false">{{ $log->aksi }}</x-status-badge></td>
                                <td class="sim-td font-medium text-[#374151] whitespace-nowrap">{{ $log->modul }}</td>
                                <td class="sim-td">
                                    <div class="text-[#111827]">{{ $log->deskripsi }}</div>
                                    <div class="text-[11px] text-[#6B7280] font-mono mt-0.5">IP: {{ $log->ip_address ?: '-' }}</div>
                                </td>
                                <td class="sim-td text-right whitespace-nowrap">
                                    <button type="button" @click="openDiff(@js($log))" class="sim-btn-action">
                                        <x-icon name="eye" class="w-3.5 h-3.5" />
                                        <span>Lihat</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <x-empty-state colspan="6" message="Belum ada catatan audit log." icon="shield-alert" />
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-[#F0F1F3]">{{ $logs->links() }}</div>
        </div>

        <x-modal-box showVar="diffModal" maxWidth="max-w-3xl" title="Detail Audit Log" subtitle="Perbandingan data sebelum dan sesudah perubahan.">
            <template x-if="selectedLog">
                <div class="space-y-4">
                    <div class="text-[12px] text-[#374151] bg-[#F9FAFB] p-3.5 rounded-[10px] border border-[#E5E7EB] space-y-1">
                        <div><span class="text-[#6B7280]">Pengguna:</span> <strong class="text-[#111827]" x-text="selectedLog.user_name"></strong> &bull; <span class="text-[#6B7280]">Aksi:</span> <strong class="text-[#111827]" x-text="selectedLog.aksi"></strong> &bull; <span class="text-[#6B7280]">Modul:</span> <strong class="text-[#111827]" x-text="selectedLog.modul"></strong></div>
                        <div><span class="text-[#6B7280]">Deskripsi:</span> <span class="text-[#111827]" x-text="selectedLog.deskripsi"></span></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h4 class="text-[12px] font-semibold text-[#6B7280] uppercase tracking-wider mb-1.5">Data Lama</h4>
                            <pre class="bg-[#18181B] text-zinc-100 p-3 rounded-[8px] text-[11px] overflow-x-auto max-h-64" x-text="selectedLog.data_lama ? JSON.stringify(selectedLog.data_lama, null, 2) : 'Tidak ada data lama'"></pre>
                        </div>
                        <div>
                            <h4 class="text-[12px] font-semibold text-[#6B7280] uppercase tracking-wider mb-1.5">Data Baru</h4>
                            <pre class="bg-[#18181B] text-zinc-100 p-3 rounded-[8px] text-[11px] overflow-x-auto max-h-64" x-text="selectedLog.data_baru ? JSON.stringify(selectedLog.data_baru, null, 2) : 'Tidak ada data baru'"></pre>
                        </div>
                    </div>
                    <div class="flex justify-end pt-3 border-t border-[#F0F1F3]">
                        <button type="button" @click="diffModal = false" class="sim-btn-secondary">Tutup</button>
                    </div>
                </div>
            </template>
        </x-modal-box>
    </div>
</x-app-layout>
