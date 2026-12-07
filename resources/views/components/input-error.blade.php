@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'mt-1.5 text-[12px] text-[#DC2626] space-y-1']) }}>
        @foreach ((array) $messages as $message)
            <li class="inline-flex items-center gap-1">
                <x-icon name="alert-triangle" class="w-3.5 h-3.5 shrink-0" />
                <span>{{ $message }}</span>
            </li>
        @endforeach
    </ul>
@endif
