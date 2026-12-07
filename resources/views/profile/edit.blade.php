<x-app-layout title="Profil & Ganti Password" header="Profil & Ganti Kata Sandi" subtitle="Kelola informasi akun dan perbarui kata sandi Anda.">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Informasi Profil -->
        <div class="sim-card p-6">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-1">Informasi Akun</h2>
            <p class="text-[12px] text-[#6B7280] mb-5">Perbarui nama lengkap dan alamat email Anda.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="sim-label">Nama Lengkap <span class="text-[#DC2626]">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="sim-input">
                </div>

                <div>
                    <label class="sim-label">Alamat Email <span class="text-[#DC2626]">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="sim-input">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="sim-label">Peran (Role)</label>
                        <input type="text" value="{{ $user->role }}" disabled class="sim-input bg-[#F9FAFB] text-[#6B7280]">
                    </div>
                    <div>
                        <label class="sim-label">Status Akun</label>
                        <input type="text" value="{{ $user->status }}" disabled class="sim-input bg-[#F9FAFB] text-[#6B7280]">
                    </div>
                </div>

                <div class="pt-2 border-t border-[#F0F1F3] flex justify-end">
                    <button type="submit" class="sim-btn-primary">
                        Simpan Profil
                    </button>
                </div>
            </form>
        </div>

        <!-- Ganti Password Mandiri -->
        <div class="sim-card p-6">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-1">Ganti Kata Sandi</h2>
            <p class="text-[12px] text-[#6B7280] mb-5">Pastikan kata sandi baru minimal 8 karakter dan mudah diingat.</p>

            @if (session('status') === 'password-updated')
                <div class="mb-4 p-3 rounded-[6px] bg-emerald-50 border border-emerald-200 text-[12px] font-medium text-emerald-700 flex items-center gap-2">
                    <x-icon name="check" class="w-4 h-4 shrink-0" />
                    <span>Kata sandi berhasil diperbarui.</span>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="sim-label">Kata Sandi Saat Ini <span class="text-[#DC2626]">*</span></label>
                    <input type="password" name="current_password" required autocomplete="current-password" class="sim-input">
                    @error('current_password', 'updatePassword')
                        <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="sim-label">Kata Sandi Baru <span class="text-[#DC2626]">*</span></label>
                    <input type="password" name="password" required autocomplete="new-password" class="sim-input">
                    @error('password', 'updatePassword')
                        <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="sim-label">Konfirmasi Kata Sandi Baru <span class="text-[#DC2626]">*</span></label>
                    <input type="password" name="password_confirmation" required autocomplete="new-password" class="sim-input">
                </div>

                <div class="pt-2 border-t border-[#F0F1F3] flex justify-end">
                    <button type="submit" class="sim-btn-primary">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
