<x-guest-layout title="Masuk Sistem">
    <div class="mb-5">
        <h2 class="text-[16px] font-semibold text-[#111827]">Masuk ke Akun Anda</h2>
        <p class="text-[13px] text-[#6B7280] mt-1">Silakan masukkan email dan kata sandi untuk mengakses dashboard.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 p-3 rounded-[6px] bg-emerald-50 border border-emerald-200 text-[12px] font-medium text-emerald-700 flex items-center gap-2">
            <x-icon name="check" class="w-4 h-4 shrink-0" />
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="sim-label">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="nama@gudang.com"
                   class="sim-input {{ $errors->has('email') ? 'border-[#DC2626]' : '' }}">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div x-data="{ showPassword: false }">
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-[12px] font-medium text-[#374151]">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-[12px] font-medium text-[#111827] hover:underline">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <div class="relative">
                <input id="password"
                       x-bind:type="showPassword ? 'text' : 'password'"
                       name="password"
                       required
                       autocomplete="current-password"
                       placeholder="••••••••"
                       class="sim-input pr-10 {{ $errors->has('password') ? 'border-[#DC2626]' : '' }}">
                <button type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 px-2.5 flex items-center text-[#6B7280] hover:text-[#111827] transition-colors duration-150 ease-out"
                        aria-label="Tampilkan atau sembunyikan kata sandi">
                    <x-icon name="eye" class="w-4 h-4" x-show="!showPassword" />
                    <x-icon name="eye-off" class="w-4 h-4" x-show="showPassword" x-cloak />
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="flex items-center justify-between pt-0.5">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="rounded-[4px] border-[#D1D5DB] text-[#111111] focus:ring-[#93C5FD]">
                <span class="ms-2 text-[13px] text-[#6B7280]">Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="sim-btn-primary w-full">
            Masuk Sekarang
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-[#F0F1F3]">
        <p class="text-[11px] font-semibold text-[#6B7280] uppercase tracking-wider mb-2">Akun Demo Tersedia:</p>
        <div class="grid grid-cols-3 gap-2 text-[11px]">
            <div class="bg-[#F9FAFB] rounded-[6px] p-2 border border-[#E5E7EB]">
                <div class="font-semibold text-[#111827]">Admin</div>
                <div class="text-[#6B7280] truncate">admin@gudang.com</div>
                <div class="text-[#111827] font-mono">admin123</div>
            </div>
            <div class="bg-[#F9FAFB] rounded-[6px] p-2 border border-[#E5E7EB]">
                <div class="font-semibold text-[#111827]">Staf</div>
                <div class="text-[#6B7280] truncate">staf@gudang.com</div>
                <div class="text-[#111827] font-mono">staf123</div>
            </div>
            <div class="bg-[#F9FAFB] rounded-[6px] p-2 border border-[#E5E7EB]">
                <div class="font-semibold text-[#111827]">Manager</div>
                <div class="text-[#6B7280] truncate">manager@gudang.com</div>
                <div class="text-[#111827] font-mono">manager123</div>
            </div>
        </div>
    </div>
</x-guest-layout>
