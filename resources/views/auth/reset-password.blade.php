<x-guest-layout title="Reset Kata Sandi">
    <div class="mb-5">
        <h2 class="text-[16px] font-semibold text-[#111827]">Buat Kata Sandi Baru</h2>
        <p class="text-[13px] text-[#6B7280] mt-1">Silakan masukkan kata sandi baru Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="sim-label">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus
                   class="sim-input {{ $errors->has('email') ? 'border-[#DC2626]' : '' }}">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div x-data="{ showPassword: false }">
            <label for="password" class="sim-label">Kata Sandi Baru</label>
            <div class="relative">
                <input id="password"
                       x-bind:type="showPassword ? 'text' : 'password'"
                       name="password"
                       required
                       autocomplete="new-password"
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

        <div x-data="{ showConfirm: false }">
            <label for="password_confirmation" class="sim-label">Konfirmasi Kata Sandi Baru</label>
            <div class="relative">
                <input id="password_confirmation"
                       x-bind:type="showConfirm ? 'text' : 'password'"
                       name="password_confirmation"
                       required
                       autocomplete="new-password"
                       class="sim-input pr-10 {{ $errors->has('password_confirmation') ? 'border-[#DC2626]' : '' }}">
                <button type="button"
                        @click="showConfirm = !showConfirm"
                        class="absolute inset-y-0 right-0 px-2.5 flex items-center text-[#6B7280] hover:text-[#111827] transition-colors duration-150 ease-out"
                        aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi">
                    <x-icon name="eye" class="w-4 h-4" x-show="!showConfirm" />
                    <x-icon name="eye-off" class="w-4 h-4" x-show="showConfirm" x-cloak />
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <button type="submit" class="sim-btn-primary w-full">
            Simpan Kata Sandi Baru
        </button>

        <div class="text-center pt-1">
            <a href="{{ route('login') }}" class="text-[13px] font-medium text-[#6B7280] hover:text-[#111827] transition-colors duration-150 ease-out">
                &larr; Kembali ke halaman masuk
            </a>
        </div>
    </form>
</x-guest-layout>
