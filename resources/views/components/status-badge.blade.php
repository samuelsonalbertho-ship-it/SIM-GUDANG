@props(['variant' => 'neutral', 'dot' => true])

@php
    $styles = [
        'success' => [
            'wrap' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
            'dot'  => 'bg-emerald-500',
        ],
        'warning' => [
            'wrap' => 'bg-amber-50 text-amber-800 border-amber-200/80',
            'dot'  => 'bg-amber-500',
        ],
        'danger' => [
            'wrap' => 'bg-red-50 text-red-700 border-red-200/80',
            'dot'  => 'bg-red-500',
        ],
        'neutral' => [
            'wrap' => 'bg-gray-100 text-gray-700 border-gray-200',
            'dot'  => 'bg-gray-500',
        ],
    ];
    $s = $styles[$variant] ?? $styles['neutral'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2 py-0.5 rounded-[6px] border text-[12px] font-medium whitespace-nowrap {$s['wrap']}"]) }}>
    @if($dot)
        <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $s['dot'] }}"></span>
    @endif
    <span>{{ $slot }}</span>
</span>
