@props(['title' => null, 'footer' => null, 'icon' => null])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl lg:rounded-[24px] shadow-lg shadow-slate-200/50 border border-slate-200/60 overflow-hidden transition-all duration-300 hover:shadow-xl hover:shadow-slate-200/60 hover:-translate-y-1']) }}>
    @if($title || isset($header) || $icon)
        <div class="px-6 py-4 lg:px-8 lg:py-5 border-b border-slate-100 flex items-center justify-between bg-white">
            <div class="flex items-center gap-2 lg:gap-3">
                @if($icon)
                    <div class="p-1.5 lg:p-2 bg-primary/10 rounded-lg lg:rounded-xl text-primary">
                        <i data-lucide="{{ $icon }}" class="w-4 h-4 lg:w-5 lg:h-5"></i>
                    </div>
                @endif
                @if($title)
                    <h3 class="text-lg lg:text-xl font-black text-primary-dark tracking-tight">{{ $title }}</h3>
                @elseif(isset($header))
                    {{ $header }}
                @endif
            </div>
        </div>
    @endif

    <div class="p-6 lg:p-8">
        {{ $slot }}
    </div>

    @if($footer)
        <div class="px-6 py-4 lg:px-8 lg:py-5 bg-slate-50 border-t border-primary/5">
            {{ $footer }}
        </div>
    @endif
</div>
