@props(['title', 'value', 'unit' => '', 'color' => 'primary', 'icon' => 'activity'])

@php
$colorClasses = [
    'primary' => 'bg-primary/10 text-primary border-primary/20',
    'secondary' => 'bg-secondary/10 text-secondary border-secondary/20',
    'cta' => 'bg-cta/10 text-cta border-cta/20',
    'red' => 'bg-red-50 text-red-600 border-red-100',
    'blue' => 'bg-blue-50 text-blue-600 border-blue-100',
];
$style = $colorClasses[$color] ?? $colorClasses['primary'];
@endphp

<div {{ $attributes->merge(['class' => "bg-white p-4 lg:p-6 rounded-2xl lg:rounded-[24px] shadow-lg shadow-slate-200/50 border border-slate-200/60 flex items-center gap-3 lg:gap-4 group transition-all duration-300 hover:shadow-xl hover:shadow-slate-200/60 hover:-translate-y-1"]) }}>
    <div class="h-10 w-10 lg:h-12 lg:w-12 {{ $style }} rounded-xl flex items-center justify-center border transition-all duration-300 group-hover:scale-110 shadow-sm shrink-0">
        <i data-lucide="{{ $icon }}" class="w-5 h-5 lg:w-6 lg:h-6"></i>
    </div>
    <div class="min-w-0 flex-1">
        <h3 class="text-text/50 text-[9px] lg:text-[10px] font-black uppercase tracking-widest mb-1 truncate">{{ $title }}</h3>
        <p class="text-lg lg:text-xl font-black text-primary-dark tracking-tight leading-tight">
            {{ $value }}
            @if($unit)
                <span class="text-[10px] lg:text-xs text-text/30 font-bold ml-0.5">{{ $unit }}</span>
            @endif
        </p>
    </div>
</div>
