@extends('layouts.app')

@section('title', $title . ' - Sistem Palawija')
@section('header', 'Konfirmasi Tindakan')

@section('content')
<div class="max-w-4xl">
    <div class="mb-8">
        <a href="{{ $cancelUrl }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-primary/10 rounded-xl text-primary font-black text-[10px] uppercase tracking-widest hover:bg-primary hover:text-white transition-all duration-300 shadow-sm">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Batalkan & Kembali
        </a>
    </div>

    @php
        $theme = [
            'danger' => ['bg' => 'bg-red-500', 'light' => 'bg-red-50', 'text' => 'text-red-500', 'hover' => 'hover:bg-red-600', 'shadow' => 'shadow-red-500/20', 'icon' => 'alert-triangle'],
            'warning' => ['bg' => 'bg-amber-500', 'light' => 'bg-amber-50', 'text' => 'text-amber-500', 'hover' => 'hover:bg-amber-600', 'shadow' => 'shadow-amber-500/20', 'icon' => 'help-circle'],
            'primary' => ['bg' => 'bg-primary', 'light' => 'bg-primary/10', 'text' => 'text-primary', 'hover' => 'hover:bg-primary-dark', 'shadow' => 'shadow-primary/20', 'icon' => 'check-circle-2'],
        ][$type] ?? ['bg' => 'bg-primary', 'light' => 'bg-primary/10', 'text' => 'text-primary', 'hover' => 'hover:bg-primary-dark', 'shadow' => 'shadow-primary/20', 'icon' => 'check-circle-2'];
    @endphp

    <x-card :title="$title" :icon="$icon ?? $theme['icon']">
        <div class="py-6 lg:py-10 flex flex-col items-center text-center w-full">            <!-- Large Status Icon -->
            <div class="mb-8 flex h-24 w-24 items-center justify-center rounded-[2.5rem] {{ $theme['light'] }} {{ $theme['text'] }} shadow-inner animate-in zoom-in duration-500">
                <i data-lucide="{{ $icon ?? $theme['icon'] }}" class="w-12 h-12"></i>
            </div>

            <h2 class="text-3xl font-black text-primary-dark tracking-tighter leading-tight mb-4">
                {{ $title }}
            </h2>
            
            <p class="text-base font-bold text-text/50 leading-relaxed mb-12">
                {{ $message }}
            </p>

            <div class="w-full flex flex-col md:flex-row gap-4 pt-10 border-t border-primary/5">
                <form action="{{ $actionUrl }}" method="POST" class="flex-[2]">
                    @csrf
                    @if($method && strtoupper($method) !== 'POST')
                        @method($method)
                    @endif
                    <button type="submit" class="w-full py-5 {{ $theme['bg'] }} {{ $theme['hover'] }} text-white font-black text-xs uppercase tracking-widest rounded-2xl shadow-xl {{ $theme['shadow'] }} transition-all duration-300 hover:-translate-y-1 flex items-center justify-center gap-3">
                        <i data-lucide="check-circle" class="w-5 h-5"></i> {{ $confirmText ?? 'Ya, Saya Yakin' }}
                    </button>
                </form>

                <a href="{{ $cancelUrl }}" class="flex-1 py-5 bg-slate-50 hover:bg-slate-100 text-text/40 hover:text-text/60 font-black text-xs uppercase tracking-widest rounded-2xl transition-all duration-300 flex items-center justify-center gap-2">
                    Batalkan
                </a>
            </div>
        </div>
    </x-card>
    
    <div class="mt-8 flex items-center justify-center gap-3 text-text/30 text-[10px] font-black uppercase tracking-[0.2em]">
        <i data-lucide="shield-check" class="w-4 h-4"></i>
        <span>Sistem Keamanan Terverifikasi</span>
    </div>
</div>
@endsection
