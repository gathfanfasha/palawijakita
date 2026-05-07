@props(['active', 'href'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-3 px-4 py-3.5 bg-primary text-white rounded-lg font-semibold shadow-md transition-all duration-200 cursor-pointer min-h-[44px]'
            : 'flex items-center gap-3 px-4 py-3.5 text-white/70 hover:bg-white/10 hover:text-white rounded-lg transition-all duration-200 cursor-pointer min-h-[44px]';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
