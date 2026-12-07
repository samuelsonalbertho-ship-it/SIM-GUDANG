<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Masuk' }} - SIMINV</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F4F5F7] text-[#111827] min-h-screen flex flex-col justify-center items-center p-4">
    <div class="w-full max-w-[400px]">
        <div class="flex flex-col items-center mb-6">
            <x-logo-sg size="lg" class="mb-3 rounded-[10px]" />
            <h1 class="text-[18px] font-semibold text-[#111827] tracking-tight">SIMINV - Sistem Inventory</h1>
        </div>

        <div class="bg-white rounded-[10px] border border-[#E5E7EB] shadow-xs p-6 sm:p-7">
            {{ $slot }}
        </div>

        <p class="text-center text-[12px] text-[#6B7280] mt-6">
            &copy; {{ date('Y') }} SIMINV - Sistem Inventory. Hak Cipta Dilindungi.
        </p>
    </div>
</body>
</html>
