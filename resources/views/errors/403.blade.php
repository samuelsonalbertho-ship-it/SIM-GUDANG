<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Akses Ditolak - SIMINV</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F4F5F7] font-sans antialiased text-[#111827] min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white rounded-[12px] border border-[#E5E7EB] shadow-sm p-8 text-center">
        <div class="mx-auto w-12 h-12 rounded-full bg-red-50 text-[#DC2626] flex items-center justify-center mb-4">
            <x-icon name="lock" class="w-5 h-5" />
        </div>

        <div class="text-[12px] font-semibold text-[#6B7280] uppercase tracking-wider mb-1">403</div>
        <h1 class="text-[20px] font-semibold text-[#111827] mb-2">Akses Ditolak</h1>
        <p class="text-[13px] text-[#6B7280] leading-relaxed mb-6">
            {{ $exception->getMessage() ?: 'Maaf, peran akun Anda tidak memiliki izin untuk mengakses halaman atau melakukan tindakan ini.' }}
        </p>

        @auth
        <div class="bg-[#F9FAFB] rounded-[6px] p-3 mb-6 text-[12px] text-[#6B7280] border border-[#E5E7EB]">
            Login sebagai: <span class="font-medium text-[#111827]">{{ auth()->user()->name }}</span>
            (<span class="font-medium text-[#111827]">{{ auth()->user()->role }}</span>)
        </div>
        @endauth

        <div class="flex flex-col sm:flex-row gap-2.5 justify-center">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}"
               class="sim-btn-secondary">
                Kembali
            </a>
            <a href="{{ route('dashboard') }}"
               class="sim-btn-primary">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</body>
</html>
