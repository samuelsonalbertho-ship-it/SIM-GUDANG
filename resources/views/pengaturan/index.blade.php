<x-app-layout title="Pengaturan Sistem" header="Pengaturan Sistem" subtitle="Konfigurasi profil perusahaan, batas stok, keamanan sesi, dan cadangan data.">
    <div class="sim-card overflow-hidden">
        <!-- 4 Tabs (Underline Style) -->
        <div class="border-b border-[#E5E7EB] bg-[#F9FAFB] px-6 flex flex-wrap gap-6">
            @php
                $tabs = [
                    'umum' => 'Umum',
                    'stok' => 'Stok & Notifikasi',
                    'keamanan' => 'Keamanan',
                    'backup' => 'Backup Database',
                ];
            @endphp
            @foreach($tabs as $key => $label)
                <a href="{{ route('pengaturan.index', ['tab' => $key]) }}"
                   class="py-3.5 text-[13px] font-medium border-b-2 -mb-px transition-colors duration-150 ease-out {{ $tab === $key ? 'border-[#111111] text-[#111827] font-semibold' : 'border-transparent text-[#6B7280] hover:text-[#111827]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="p-6">
            @if($tab === 'umum')
                <form method="POST" action="{{ route('pengaturan.update') }}" class="max-w-3xl space-y-5">
                    @csrf
                    <input type="hidden" name="tab" value="umum">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="sim-label">Nama Perusahaan / Gudang <span class="text-[#DC2626]">*</span></label>
                            <input type="text" name="nama_perusahaan" value="{{ $settings['nama_perusahaan'] }}" required class="sim-input">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="sim-label">Alamat Lengkap</label>
                            <textarea name="alamat_perusahaan" rows="2" class="sim-input">{{ $settings['alamat_perusahaan'] }}</textarea>
                        </div>
                        <div>
                            <label class="sim-label">Telepon</label>
                            <input type="text" name="telepon_perusahaan" value="{{ $settings['telepon_perusahaan'] }}" class="sim-input">
                        </div>
                        <div>
                            <label class="sim-label">Zona Waktu</label>
                            <select name="zona_waktu" class="sim-select w-full">
                                <option value="Asia/Jakarta" @selected($settings['zona_waktu'] === 'Asia/Jakarta')>Asia/Jakarta (WIB)</option>
                                <option value="Asia/Makassar" @selected($settings['zona_waktu'] === 'Asia/Makassar')>Asia/Makassar (WITA)</option>
                                <option value="Asia/Jayapura" @selected($settings['zona_waktu'] === 'Asia/Jayapura')>Asia/Jayapura (WIT)</option>
                            </select>
                        </div>
                        <div>
                            <label class="sim-label">Format Tanggal</label>
                            <select name="format_tanggal" class="sim-select w-full">
                                <option value="d/m/Y" @selected($settings['format_tanggal'] === 'd/m/Y')>DD/MM/YYYY (31/12/2026)</option>
                                <option value="Y-m-d" @selected($settings['format_tanggal'] === 'Y-m-d')>YYYY-MM-DD (2026-12-31)</option>
                                <option value="d-m-Y" @selected($settings['format_tanggal'] === 'd-m-Y')>DD-MM-YYYY (31-12-2026)</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-4 border-t border-[#F0F1F3]">
                        <a href="{{ route('pengaturan.index', ['tab' => 'umum']) }}" class="sim-btn-secondary">Batal</a>
                        <button type="submit" class="sim-btn-primary">Simpan Pengaturan Umum</button>
                    </div>
                </form>
            @elseif($tab === 'stok')
                <form method="POST" action="{{ route('pengaturan.update') }}" class="max-w-3xl space-y-5">
                    @csrf
                    <input type="hidden" name="tab" value="stok">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                        <div>
                            <label class="sim-label">Stok Minimum Default (untuk Barang Baru) <span class="text-[#DC2626]">*</span></label>
                            <input type="number" name="stok_minimum_default" value="{{ $settings['stok_minimum_default'] }}" min="0" required class="sim-input w-48 tabular-nums">
                        </div>
                        <div class="sm:col-span-2 flex items-center justify-between gap-4 p-4 rounded-[10px] bg-[#F9FAFB] border border-[#E5E7EB]">
                            <div>
                                <div class="text-[13px] font-medium text-[#111827]">Notifikasi Otomatis</div>
                                <div class="text-[12px] text-[#6B7280] mt-0.5">Stok Menipis, Transaksi Masuk/Keluar, &amp; Approval Manager</div>
                            </div>
                            <label for="notifikasi_aktif" class="relative inline-flex items-center cursor-pointer shrink-0">
                                <input id="notifikasi_aktif" type="checkbox" name="notifikasi_aktif" value="1" @checked($settings['notifikasi_aktif'] === '1') class="sr-only peer">
                                <div class="w-10 h-6 bg-[#D1D5DB] rounded-full peer peer-checked:bg-[#111111] transition-colors duration-150 ease-out after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-transform after:duration-150 peer-checked:after:translate-x-4"></div>
                            </label>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-4 border-t border-[#F0F1F3]">
                        <a href="{{ route('pengaturan.index', ['tab' => 'stok']) }}" class="sim-btn-secondary">Batal</a>
                        <button type="submit" class="sim-btn-primary">Simpan Pengaturan Stok</button>
                    </div>
                </form>
            @elseif($tab === 'keamanan')
                <form method="POST" action="{{ route('pengaturan.update') }}" class="max-w-3xl space-y-5">
                    @csrf
                    <input type="hidden" name="tab" value="keamanan">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="sim-label">Batas Waktu Sesi Otomatis Logout (Menit) <span class="text-[#DC2626]">*</span></label>
                            <input type="number" name="session_timeout" value="{{ $settings['session_timeout'] }}" min="5" max="1440" required class="sim-input w-48 tabular-nums">
                            <p class="text-[12px] text-[#6B7280] mt-1.5">Minimal 5 menit, maksimal 1440 menit (24 jam). Default: 120 menit.</p>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-4 border-t border-[#F0F1F3]">
                        <a href="{{ route('pengaturan.index', ['tab' => 'keamanan']) }}" class="sim-btn-secondary">Batal</a>
                        <button type="submit" class="sim-btn-primary">Simpan Pengaturan Keamanan</button>
                    </div>
                </form>
            @else
                <div class="max-w-2xl space-y-4">
                    <h3 class="text-[15px] font-semibold text-[#111827]">Unduh Backup Database</h3>
                    <p class="text-[13px] text-[#6B7280] leading-relaxed">
                        Unduh salinan lengkap seluruh tabel data SIM Gudang (pengguna, master barang, kategori, satuan, supplier, lokasi, transaksi masuk/keluar, stock opname, kartu stok, notifikasi, dan pengaturan) dalam format JSON terstruktur.
                    </p>
                    <a href="{{ route('pengaturan.backup') }}" class="sim-btn-primary">
                        <x-icon name="download" class="w-4 h-4" />
                        <span>Unduh Backup Database Sekarang</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
