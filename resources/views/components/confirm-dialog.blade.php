@props([
    'id',
    'title',
    'message' => '',
    'confirmText' => 'Ya, Lanjutkan',
    'cancelText' => 'Batal',
    'type' => 'danger', // danger, warning, primary
    'action' => '',
    'method' => 'POST'
])

@php
    $colors = [
        'danger' => [
            'bg' => 'bg-red-500',
            'hover' => 'hover:bg-red-600',
            'text' => 'text-red-500',
            'light' => 'bg-red-50',
            'icon' => 'alert-triangle',
            'shadow' => 'shadow-red-100'
        ],
        'warning' => [
            'bg' => 'bg-amber-500',
            'hover' => 'hover:bg-amber-600',
            'text' => 'text-amber-500',
            'light' => 'bg-amber-50',
            'icon' => 'help-circle',
            'shadow' => 'shadow-amber-100'
        ],
        'primary' => [
            'bg' => 'bg-primary',
            'hover' => 'hover:bg-primary-dark',
            'text' => 'text-primary',
            'light' => 'bg-primary/10',
            'icon' => 'check-circle-2',
            'shadow' => 'shadow-primary/20'
        ]
    ][$type];
@endphp

<div 
    x-data="{ 
        open: false, 
        actionUrl: '', 
        dynamicMessage: '',
        init() {
            this.$watch('open', value => {
                if (value) {
                    setTimeout(() => lucide.createIcons(), 50);
                }
            });
        }
    }" 
    x-show="open"
    x-on:open-confirm-{{ $id }}.window="open = true; actionUrl = $event.detail.action; if($event.detail.message) dynamicMessage = $event.detail.message"
    class="fixed inset-0 z-[100] overflow-y-auto"
    style="display: none;"
    x-cloak
>
    <!-- Wrapper for centering -->
    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        
        <!-- Backdrop Blur -->
        <div 
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-primary-dark/60 backdrop-blur-md transition-opacity"
            @click="open = false"
        ></div>

        <!-- Modal Box -->
        <div 
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative bg-white w-full max-w-sm sm:max-w-md rounded-[2rem] shadow-[0_32px_64px_-12px_rgba(0,0,0,0.2)] border border-slate-200 overflow-hidden transform transition-all mx-auto"
        >
            <!-- Top Visual Bar -->
            <div class="h-1.5 w-full {{ $colors['bg'] }}"></div>

            <div class="p-6 sm:p-8">
                <div class="flex flex-col items-center text-center">
                    <!-- Large Icon -->
                    <div class="mb-5 flex h-16 w-16 items-center justify-center rounded-2xl {{ $colors['light'] }} {{ $colors['text'] }} shadow-inner">
                        <i data-lucide="{{ $colors['icon'] }}" class="w-8 h-8"></i>
                    </div>
                    
                    <!-- Title & Message -->
                    <h3 class="text-xl font-black text-primary-dark tracking-tight leading-tight mb-2">
                        {{ $title }}
                    </h3>
                    <p class="text-sm font-bold text-text/50 leading-relaxed max-w-[280px]" x-text="dynamicMessage || '{{ $message }}'"></p>
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    <button type="button" @click="open = false" class="flex-1 order-2 sm:order-1 inline-flex justify-center items-center rounded-xl bg-slate-100 px-5 py-3.5 text-xs font-black text-text/40 hover:bg-slate-200 hover:text-text/60 transition-all duration-300 active:scale-95 tracking-widest uppercase">
                        {{ $cancelText }}
                    </button>
                    
                    <form :action="actionUrl || '{{ $action }}'" method="POST" class="flex-1 order-1 sm:order-2">
                        @csrf
                        @if(strtoupper($method) !== 'POST')
                            @method($method)
                        @endif
                        <button type="submit" class="w-full inline-flex justify-center items-center rounded-xl {{ $colors['bg'] }} px-5 py-3.5 text-xs font-black text-white shadow-lg {{ $colors['shadow'] }} {{ $colors['hover'] }} transition-all duration-300 active:scale-95 tracking-widest uppercase">
                            {{ $confirmText }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
