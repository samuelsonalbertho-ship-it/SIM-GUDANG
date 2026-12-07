@props(['size' => 'md', 'variant' => 'dark'])

@php
    $sizes = [
        'sm' => 'w-9 h-9 text-sm rounded-[8px]',
        'md' => 'w-10 h-10 text-base rounded-[8px]',
        'lg' => 'w-14 h-14 text-xl rounded-[10px]',
    ];
    $cls = $sizes[$size] ?? $sizes['md'];
    $bgStyle = $variant === 'light'
        ? 'background-color: #FFFFFF; color: #111827;'
        : 'background-color: #141414; color: #FFFFFF;';
@endphp

<div {{ $attributes->merge(['class' => "relative inline-flex items-center justify-center font-bold tracking-tight shadow-sm overflow-hidden select-none shrink-0 {$cls}"]) }}
     style="{{ $bgStyle }}">
    <span class="relative z-10">SI</span>
</div>
