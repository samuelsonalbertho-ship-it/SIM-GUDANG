<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} - SIMINV</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F4F5F7] text-[#111827]"
      x-data="{
          sidebarOpen: false,
          logoutModal: false,
          successModal: {{ session('success') ? 'true' : 'false' }},
          stockErrorModal: {{ session('stock_error') ? 'true' : 'false' }},
          groups: {
              utama: true,
              master: true,
              transaksi: true,
              sistem: true
          }
      }">

@php
    $user = auth()->user();
    $unreadNotif = \App\Models\Notifikasi::where('user_id', $user->id)->where('is_read', false)->count();
    $pendingKeluar = \App\Models\BarangKeluar::where('status', 'Menunggu')->count();
    $companyName = \App\Models\Pengaturan::getValue('nama_perusahaan', 'SIMINV');

    $navClass = fn (bool $active) => $active
        ? 'relative flex items-center justify-between gap-2.5 pl-3 pr-3 py-2 rounded-[6px] bg-white/10 text-white font-medium text-[13px] border-l-2 border-white transition-colors duration-150 ease-out'
        : 'relative flex items-center justify-between gap-2.5 pl-3 pr-3 py-2 rounded-[6px] text-zinc-400 hover:bg-white/5 hover:text-zinc-100 font-normal text-[13px] border-l-2 border-transparent transition-colors duration-150 ease-out';
@endphp

<div class="min-h-screen flex">
    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-30 lg:hidden"
         style="background-color: rgba(17, 24, 39, 0.5);"></div>

    <!-- Sidebar (#18181B, 240px) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="no-print fixed inset-y-0 left-0 z-40 w-[240px] bg-[#18181B] text-zinc-200 flex flex-col border-r border-zinc-800 transition-transform duration-150 ease-out lg:translate-x-0 lg:static lg:inset-auto shrink-0">
        <!-- Brand -->
        <div class="h-16 flex items-center gap-3 px-4 border-b border-zinc-800 shrink-0">
            <x-logo-sg size="sm" variant="light" />
            <div class="text-[13px] font-semibold text-white tracking-tight truncate">SIMINV - Sistem Inventory</div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-4">
            <!-- MENU UTAMA -->
            <div>
                <button type="button"
                        @click="groups.utama = !groups.utama"
                        class="w-full flex items-center justify-between px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider text-zinc-500 hover:text-zinc-300 transition-colors duration-150 ease-out">
                    <span>MENU UTAMA</span>
                    <x-icon name="chevron-down" class="w-3.5 h-3.5 transition-transform duration-150 ease-out" x-bind:class="groups.utama ? '' : '-rotate-90'" />
                </button>
                <div x-show="groups.utama" class="mt-1 space-y-0.5">
                    <a href="{{ route('dashboard') }}" class="{{ $navClass(request()->routeIs('dashboard')) }}">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <x-icon name="layout-dashboard" class="w-4 h-4 shrink-0" />
                            <span class="truncate">Dashboard</span>
                        </span>
                    </a>
                    <a href="{{ route('notifikasi.index') }}" class="{{ $navClass(request()->routeIs('notifikasi.*')) }}">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <x-icon name="bell" class="w-4 h-4 shrink-0" />
                            <span class="truncate">Notifikasi</span>
                        </span>
                        @if($unreadNotif > 0)
                            <span class="px-1.5 py-0.5 text-[11px] font-semibold rounded-[6px] bg-red-500/20 text-red-300 tabular-nums">{{ $unreadNotif }}</span>
                        @endif
                    </a>
                </div>
            </div>

            <!-- MASTER DATA -->
            @if(in_array($user->role, ['Admin', 'Staf']))
                <div>
                    <button type="button"
                            @click="groups.master = !groups.master"
                            class="w-full flex items-center justify-between px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider text-zinc-500 hover:text-zinc-300 transition-colors duration-150 ease-out">
                        <span>MASTER DATA</span>
                        <x-icon name="chevron-down" class="w-3.5 h-3.5 transition-transform duration-150 ease-out" x-bind:class="groups.master ? '' : '-rotate-90'" />
                    </button>
                    <div x-show="groups.master" class="mt-1 space-y-0.5">
                        <a href="{{ route('barang.index') }}" class="{{ $navClass(request()->routeIs('barang.*')) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <x-icon name="package" class="w-4 h-4 shrink-0" />
                                <span class="truncate">Master Data Barang</span>
                            </span>
                        </a>
                        <a href="{{ route('kategori.index') }}" class="{{ $navClass(request()->routeIs('kategori.*')) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <x-icon name="tags" class="w-4 h-4 shrink-0" />
                                <span class="truncate">Kategori Barang</span>
                            </span>
                        </a>
                        <a href="{{ route('satuan.index') }}" class="{{ $navClass(request()->routeIs('satuan.*')) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <x-icon name="ruler" class="w-4 h-4 shrink-0" />
                                <span class="truncate">Satuan Barang</span>
                            </span>
                        </a>
                        <a href="{{ route('supplier.index') }}" class="{{ $navClass(request()->routeIs('supplier.*')) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <x-icon name="truck" class="w-4 h-4 shrink-0" />
                                <span class="truncate">Data Supplier</span>
                            </span>
                        </a>
                        <a href="{{ route('lokasi.index') }}" class="{{ $navClass(request()->routeIs('lokasi.*')) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <x-icon name="map-pin" class="w-4 h-4 shrink-0" />
                                <span class="truncate">Data Lokasi/Gudang</span>
                            </span>
                        </a>
                    </div>
                </div>
            @endif

            <!-- TRANSAKSI -->
            <div>
                <button type="button"
                        @click="groups.transaksi = !groups.transaksi"
                        class="w-full flex items-center justify-between px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider text-zinc-500 hover:text-zinc-300 transition-colors duration-150 ease-out">
                    <span>TRANSAKSI</span>
                    <x-icon name="chevron-down" class="w-3.5 h-3.5 transition-transform duration-150 ease-out" x-bind:class="groups.transaksi ? '' : '-rotate-90'" />
                </button>
                <div x-show="groups.transaksi" class="mt-1 space-y-0.5">
                    @if(in_array($user->role, ['Admin', 'Staf']))
                        <a href="{{ route('barang-masuk.index') }}" class="{{ $navClass(request()->routeIs('barang-masuk.*')) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <x-icon name="arrow-down-left" class="w-4 h-4 shrink-0" />
                                <span class="truncate">Transaksi Barang Masuk</span>
                            </span>
                        </a>
                    @endif

                    <a href="{{ route('barang-keluar.index') }}" class="{{ $navClass(request()->routeIs('barang-keluar.*')) }}">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <x-icon name="arrow-up-right" class="w-4 h-4 shrink-0" />
                            <span class="truncate">Transaksi Barang Keluar</span>
                        </span>
                        @if($pendingKeluar > 0)
                            <span class="px-1.5 py-0.5 text-[11px] font-semibold rounded-[6px] bg-amber-500/20 text-amber-300 tabular-nums">{{ $pendingKeluar }}</span>
                        @endif
                    </a>

                    <a href="{{ route('stok.index') }}" class="{{ $navClass(request()->routeIs('stok.*')) }}">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <x-icon name="layers" class="w-4 h-4 shrink-0" />
                            <span class="truncate">Manajemen Stok</span>
                        </span>
                    </a>

                    @if(in_array($user->role, ['Admin', 'Staf']))
                        <a href="{{ route('stock-opname.index') }}" class="{{ $navClass(request()->routeIs('stock-opname.*')) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <x-icon name="clipboard-check" class="w-4 h-4 shrink-0" />
                                <span class="truncate">Stock Opname</span>
                            </span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- LAPORAN & SISTEM -->
            <div>
                <button type="button"
                        @click="groups.sistem = !groups.sistem"
                        class="w-full flex items-center justify-between px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider text-zinc-500 hover:text-zinc-300 transition-colors duration-150 ease-out">
                    <span>LAPORAN &amp; SISTEM</span>
                    <x-icon name="chevron-down" class="w-3.5 h-3.5 transition-transform duration-150 ease-out" x-bind:class="groups.sistem ? '' : '-rotate-90'" />
                </button>
                <div x-show="groups.sistem" class="mt-1 space-y-0.5">
                    <a href="{{ route('laporan.index') }}" class="{{ $navClass(request()->routeIs('laporan.*')) }}">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <x-icon name="file-text" class="w-4 h-4 shrink-0" />
                            <span class="truncate">Laporan</span>
                        </span>
                    </a>

                    @if($user->role === 'Admin')
                        <a href="{{ route('pengguna.index') }}" class="{{ $navClass(request()->routeIs('pengguna.*')) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <x-icon name="users" class="w-4 h-4 shrink-0" />
                                <span class="truncate">Manajemen Pengguna</span>
                            </span>
                        </a>
                        <a href="{{ route('audit-log.index') }}" class="{{ $navClass(request()->routeIs('audit-log.*')) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <x-icon name="shield-alert" class="w-4 h-4 shrink-0" />
                                <span class="truncate">Audit Log</span>
                            </span>
                        </a>
                        <a href="{{ route('pengaturan.index') }}" class="{{ $navClass(request()->routeIs('pengaturan.*')) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <x-icon name="settings" class="w-4 h-4 shrink-0" />
                                <span class="truncate">Pengaturan Sistem</span>
                            </span>
                        </a>
                    @endif
                </div>
            </div>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-3 border-t border-zinc-800 space-y-0.5">
            <a href="{{ route('profile.edit') }}" class="{{ $navClass(request()->routeIs('profile.*')) }}">
                <span class="flex items-center gap-2.5 min-w-0">
                    <x-icon name="user" class="w-4 h-4 shrink-0" />
                    <span class="truncate">Profil &amp; Ganti Password</span>
                </span>
            </a>
            <button type="button"
                    @click="logoutModal = true"
                    class="w-full flex items-center gap-2.5 pl-3 pr-3 py-2 rounded-[6px] text-zinc-400 hover:bg-white/5 hover:text-red-400 font-normal text-[13px] border-l-2 border-transparent transition-colors duration-150 ease-out">
                <x-icon name="log-out" class="w-4 h-4 shrink-0" />
                <span>Keluar (Logout)</span>
            </button>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="no-print h-16 bg-white border-b border-[#E5E7EB] flex items-center justify-between px-4 sm:px-6 lg:px-8 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button"
                        @click="sidebarOpen = !sidebarOpen"
                        class="lg:hidden p-2 rounded-[6px] text-[#6B7280] hover:bg-[#F3F4F6] hover:text-[#111827] transition-colors duration-150 ease-out"
                        aria-label="Menu">
                    <x-icon name="menu" class="w-5 h-5" />
                </button>
                <div class="hidden sm:flex items-center gap-2 text-[12px] text-[#6B7280] truncate">
                    <span>SIMINV</span>
                    <span>/</span>
                    <span class="font-medium text-[#111827] truncate">{{ $title ?? 'Dashboard' }}</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('notifikasi.index') }}"
                   class="relative inline-flex items-center justify-center w-9 h-9 rounded-[6px] text-[#6B7280] hover:bg-[#F3F4F6] hover:text-[#111827] transition-colors duration-150 ease-out"
                   title="Notifikasi">
                    <x-icon name="bell" class="w-[18px] h-[18px]" />
                    @if($unreadNotif > 0)
                        <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#DC2626] text-white text-[10px] font-semibold flex items-center justify-center tabular-nums">
                            {{ $unreadNotif > 99 ? '99+' : $unreadNotif }}
                        </span>
                    @endif
                </a>

                <div class="hidden sm:flex items-center gap-2.5 pl-3 border-l border-[#E5E7EB]">
                    <div class="w-8 h-8 rounded-full bg-[#111111] flex items-center justify-center text-[11px] font-semibold text-white">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div class="leading-tight">
                        <div class="text-[13px] font-medium text-[#111827]">{{ $user->name }}</div>
                        <div class="text-[11px] text-[#6B7280]">{{ $user->role }}</div>
                    </div>
                </div>

                <button type="button"
                        @click="logoutModal = true"
                        class="inline-flex items-center gap-1.5 min-h-[36px] px-2.5 py-1.5 rounded-[6px] border border-[#D1D5DB] bg-white hover:bg-[#F9FAFB] text-[12px] font-medium text-[#374151] transition-colors duration-150 ease-out"
                        title="Keluar">
                    <x-icon name="log-out" class="w-4 h-4 text-[#6B7280]" />
                    <span class="hidden md:inline">Logout</span>
                </button>
            </div>
        </header>

        <!-- Page Body -->
        <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full mx-auto">
            <!-- Page Header -->
            <div class="no-print mb-6">
                <div class="text-[12px] text-[#6B7280] mb-1">SIMINV / {{ $title ?? 'Dashboard' }}</div>
                <h1 class="text-[22px] sm:text-[24px] font-semibold text-[#111827] tracking-tight leading-tight">
                    {{ $header ?? ($title ?? 'Dashboard') }}
                </h1>
                @if(isset($subtitle) && $subtitle)
                    <p class="text-[13px] text-[#6B7280] mt-1">{{ $subtitle }}</p>
                @endif
            </div>

            @if ($errors->any())
                <div class="sim-toast mb-5 p-4 rounded-[10px] bg-red-50 border border-red-200 text-[#DC2626] text-[13px]">
                    <div class="font-semibold mb-1 flex items-center gap-1.5">
                        <x-icon name="alert-triangle" class="w-4 h-4 shrink-0" />
                        <span>Terjadi kesalahan validasi:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-[12px]">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="sim-toast mb-5 p-4 rounded-[10px] bg-red-50 border border-red-200 text-[#DC2626] text-[13px] font-medium flex items-center gap-2">
                    <x-icon name="alert-triangle" class="w-4 h-4 shrink-0" />
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>

<!-- Modal Konfirmasi Logout -->
<x-modal-box showVar="logoutModal" maxWidth="max-w-sm">
    <div class="text-center">
        <div class="mx-auto w-11 h-11 rounded-full bg-gray-100 text-[#111827] flex items-center justify-center mb-3">
            <x-icon name="log-out" class="w-5 h-5" />
        </div>
        <h3 class="text-[16px] font-semibold text-[#111827]">Konfirmasi Keluar</h3>
        <p class="text-[13px] text-[#6B7280] mt-1.5 mb-6">Apakah Anda yakin ingin keluar dari aplikasi SIMINV?</p>
        <div class="flex justify-center gap-2.5">
            <button type="button" @click="logoutModal = false" class="sim-btn-secondary flex-1">
                Batal
            </button>
            <form method="POST" action="{{ route('logout') }}" class="flex-1">
                @csrf
                <button type="submit" class="sim-btn-danger w-full">
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
</x-modal-box>

<!-- Modal Sukses Simpan -->
<x-modal-box showVar="successModal" maxWidth="max-w-sm">
    <div class="text-center">
        <div class="mx-auto w-11 h-11 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
            <x-icon name="check" class="w-5 h-5" />
        </div>
        <h3 class="text-[16px] font-semibold text-[#111827]">Berhasil</h3>
        <p class="text-[13px] text-[#6B7280] mt-1.5 mb-6">{{ session('success') }}</p>
        <button type="button" @click="successModal = false" class="sim-btn-primary w-full">
            Tutup
        </button>
    </div>
</x-modal-box>

<!-- Modal Peringatan Stok Tidak Cukup -->
<x-modal-box showVar="stockErrorModal" maxWidth="max-w-md">
    <div class="text-center">
        <div class="mx-auto w-11 h-11 rounded-full bg-red-50 text-[#DC2626] flex items-center justify-center mb-3">
            <x-icon name="alert-triangle" class="w-5 h-5" />
        </div>
        <h3 class="text-[16px] font-semibold text-[#111827]">Peringatan Stok Tidak Cukup</h3>
        <p class="text-[13px] font-medium text-[#DC2626] mt-2 mb-1">{{ session('stock_error') }}</p>
        <p class="text-[12px] text-[#6B7280] mb-6">Jumlah barang keluar melebihi sisa stok efektif (stok tersedia dikurangi pengajuan berstatus Menunggu).</p>
        <button type="button" @click="stockErrorModal = false" class="sim-btn-primary w-full">
            Mengerti
        </button>
    </div>
</x-modal-box>

</body>
</html>
