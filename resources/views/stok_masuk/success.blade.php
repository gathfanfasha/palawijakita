@extends('layouts.app')

@section('title', 'Berhasil Simpan - Sistem Palawija')
@section('header', 'Penerimaan Berhasil')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white border border-primary/20 rounded-[40px] shadow-2xl overflow-hidden relative group">
        <!-- Background Decoration -->
        <div class="absolute top-0 right-0 p-12 opacity-5 group-hover:rotate-12 transition-transform duration-700">
            <i data-lucide="tag" class="w-64 h-64 text-primary"></i>
        </div>

        <div class="p-6 lg:p-10 md:p-16 text-center relative z-10">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-secondary/10 text-secondary rounded-3xl mb-8 animate-bounce">
                <i data-lucide="check-circle" class="w-10 h-10 lg:w-12 lg:h-12"></i>
            </div>
            
            <h2 class="text-4xl font-black text-primary-dark mb-4 tracking-tight">Barang Telah Diterima!</h2>
            <p class="text-text/60 text-lg font-medium mb-12">Silakan tempelkan label berikut pada karung/barang yang baru masuk.</p>

            <div class="bg-background border-4 border-dashed border-primary/20 rounded-[32px] p-6 lg:p-10 mb-12 inline-block min-w-[300px] hover:border-secondary/40 transition-colors duration-300">
                <p class="text-xs text-text/40 uppercase font-black tracking-[0.3em] mb-4">Nomor Label</p>
                <h1 class="text-9xl font-black text-primary tracking-tighter">{{ $stokMasuk->no_label }}</h1>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-left mb-12">
                <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                    <p class="text-[10px] text-text/40 uppercase font-black mb-1">Petani</p>
                    <p class="text-base font-black text-primary-dark truncate">{{ $stokMasuk->petani->nama_petani }}</p>
                </div>
                <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                    <p class="text-[10px] text-text/40 uppercase font-black mb-1">Barang</p>
                    <p class="text-base font-black text-primary-dark truncate">{{ $stokMasuk->barang->nama_barang }}</p>
                </div>
                <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                    <p class="text-[10px] text-text/40 uppercase font-black mb-1">Total Bobot</p>
                    <p class="text-base font-black text-primary-dark">{{ number_format($stokMasuk->bobot_awal, 2, ',', '.') }} <span class="text-[10px] opacity-40">Kg</span></p>
                </div>
                <div class="p-6 bg-secondary/5 rounded-2xl border border-secondary/10">
                    <p class="text-[10px] text-secondary uppercase font-black mb-1">Status Bayar</p>
                    <p class="text-sm font-black text-secondary uppercase tracking-widest">{{ $stokMasuk->status_bayar }}</p>
                    @if($stokMasuk->status_bayar === 'lunas')
                        <p class="text-xs font-bold text-primary">Rp {{ number_format($stokMasuk->total_bayar, 0, ',', '.') }}</p>
                    @endif
                </div>
            </div>

            <div class="flex flex-col md:flex-row items-center justify-center gap-4">
                <a href="{{ route('stok-masuk.create') }}" class="w-full md:w-auto px-10 py-5 bg-white border-2 border-primary/20 hover:border-primary text-primary font-black rounded-2xl transition-all duration-300 flex items-center justify-center gap-3">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i> Input Lagi
                </a>
                <a href="{{ route('dashboard') }}" class="w-full md:w-auto px-10 py-5 bg-primary hover:bg-primary-dark text-white font-black rounded-2xl shadow-xl shadow-primary/20 transition-all duration-300 flex items-center justify-center gap-3 hover:-translate-y-1">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Ke Dashboard
                </a>
            </div>
        </div>
        
        <div class="bg-primary/5 p-6 border-t border-primary/10 flex items-center justify-center gap-3 text-primary/60 text-sm font-bold italic">
            <i data-lucide="info" class="w-4 h-4"></i>
            <span>Sistem Smart Labeling otomatis memilih label terkecil yang tersedia.</span>
        </div>
    </div>
</div>
@endsection
