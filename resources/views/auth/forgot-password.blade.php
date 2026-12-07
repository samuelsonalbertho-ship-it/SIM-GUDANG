<x-guest-layout title="Lupa Kata Sandi">
    <div class="mb-5">
        <h2 class="text-[16px] font-semibold text-[#111827]">Lupa Kata Sandi</h2>
        <p class="text-[13px] text-[#6B7280] mt-1">
            Masukkan alamat email akun Anda yang berstatus Aktif. Kami akan mengirimkan tautan reset kata sandi melalui email (berlaku selama 60 menit).
        </p>
    </div>

    @if (session('status'))
        <div class="mb-4 p-3 rounded-[6px] bg-emerald-50 border border-emerald-200 text-[12px] font-medium text-emerald-700 flex items-center gap-2">
            <x-icon name="check" class="w-4 h-4 shrink-0" />
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="sim-label">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="nama@gudang.com"
                   class="sim-input {{ $errors->has('email') ? 'border-[#DC2626]' : '' }}">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <button type="submit" class="sim-btn-primary w-full">
            Kirim Tautan Reset Password
        </button>

        <div class="text-center pt-1">
            <a href="{{ route('login') }}" class="text-[13px] font-medium text-[#6B7280] hover:text-[#111827] transition-colors duration-150 ease-out">
                &larr; Kembali ke halaman masuk
            </a>
        </div>
    </form>
</x-guest-layout>
