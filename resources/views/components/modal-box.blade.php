@props(['showVar', 'maxWidth' => 'max-w-lg', 'title' => '', 'subtitle' => ''])

<div x-show="{{ $showVar }}"
     x-cloak
     @keydown.escape.window="{{ $showVar }} = false"
     class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
     role="dialog"
     aria-modal="true">
    <!-- Backdrop -->
    <div x-show="{{ $showVar }}"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="{{ $showVar }} = false"
         class="fixed inset-0"
         style="background-color: rgba(17, 24, 39, 0.5);"></div>

    <!-- Modal Panel -->
    <div x-show="{{ $showVar }}"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-1"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-1"
         @click.stop
         class="relative w-full {{ $maxWidth }} bg-white rounded-[12px] shadow-lg border border-[#E5E7EB] overflow-hidden z-10">
        @if($title)
        <div class="flex items-start justify-between gap-4 px-6 py-4 border-b border-[#F0F1F3]">
            <div class="min-w-0">
                <h3 class="text-[15px] font-semibold text-[#111827] leading-snug">{{ $title }}</h3>
                @if($subtitle)
                    <p class="text-[12px] text-[#6B7280] mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            <button type="button"
                    @click="{{ $showVar }} = false"
                    class="p-1.5 rounded-[6px] text-[#6B7280] hover:text-[#111827] hover:bg-[#F3F4F6] transition-colors duration-150 ease-out shrink-0"
                    aria-label="Tutup">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>
        @endif
        <div class="p-6">
            {{ $slot }}
        </div>
    </div>
</div>
