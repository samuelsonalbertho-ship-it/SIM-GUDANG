@props(['column', 'label'])

@php
    $currentSort = request('sort');
    $currentDir = request('dir', 'asc');
    $isActive = $currentSort === $column;
    $nextDir = ($isActive && $currentDir === 'asc') ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery(['sort' => $column, 'dir' => $nextDir]);
@endphp

<a href="{{ $url }}" class="inline-flex items-center gap-1.5 group text-[12px] font-semibold {{ $isActive ? 'text-[#111827]' : 'text-[#6B7280] hover:text-[#111827]' }} transition-colors duration-150 ease-out">
    <span>{{ $label }}</span>
    @if($isActive && $currentDir === 'asc')
        <x-icon name="arrow-up" class="w-3.5 h-3.5 text-[#111827]" />
    @elseif($isActive && $currentDir === 'desc')
        <x-icon name="arrow-down" class="w-3.5 h-3.5 text-[#111827]" />
    @else
        <x-icon name="arrow-up-down" class="w-3.5 h-3.5 text-[#9CA3AF] group-hover:text-[#6B7280]" />
    @endif
</a>
