@extends('layouts.app')

@section('title', 'Stok Berhasil Dikeluarkan - Sistem Palawija')
@section('header', 'Pengeluaran Berhasil')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white border border-cta/20 rounded-[40px] shadow-2xl overflow-hidden relative group">
        <!-- Background Decoration -->
        <div class="absolute top-0 right-0 p-12 opacity-5 group-hover:rotate-12 transition-transform duration-700">
            <i data-lucide="truck" class="w-64 h-64 text-cta"></i>
        </div>

        <div class="p-6 lg:p-10 md:p-16 text-center relative z-10">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-cta/10 text-cta rounded-3xl mb-8 animate-bounce">
                <i data-lucide="check-circle" class="w-10 h-10 lg:w-12 lg:h-12"></i>
            </div>
            
            <h2 class="text-4xl font-black text-primary-dark mb-4 tracking-tight">Stok Berhasil Dikeluarkan!</h2>
            <p class="text-text/60 text-lg font-medium mb-12">Total pengeluaran: <span class="text-cta font-black">{{ $data['total_deducted'] }} Kg</span> {{ $barang->nama_barang }}.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-12 text-left">
                <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 flex items-center gap-4">
                    <div class="p-3 bg-white rounded-xl shadow-sm text-cta">
                        <i data-lucide="scale" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-text/40 font-black uppercase">Total Berat</p>
                        <p class="text-xl font-black text-primary-dark">{{ number_format($data['total_deducted'], 2, ',', '.') }} Kg</p>
                    </div>
                </div>
                <div class="p-6 bg-secondary/5 rounded-2xl border border-secondary/10 flex items-center gap-4">
                    <div class="p-3 bg-white rounded-xl shadow-sm text-secondary">
                        <i data-lucide="banknote" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-secondary font-black uppercase">Total Penerimaan</p>
                        <p class="text-xl font-black text-secondary">Rp {{ number_format($total_harga, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="text-left mb-12">
                <h4 class="text-xs font-black text-text/40 uppercase tracking-[0.2em] mb-6 flex items-center gap-3">
                    <div class="w-8 h-px bg-text/10"></div>
                    Detail Pengambilan Batch (FIFO)
                </h4>

                <div class="grid grid-cols-1 gap-4">
                    @foreach($data['instructions'] as $ins)
                        <div class="flex items-center justify-between p-6 bg-slate-50 rounded-3xl border border-slate-100 hover:bg-white hover:shadow-xl hover:border-cta/20 transition-all duration-300">
                            <div class="flex items-center gap-6">
                                <div class="h-14 w-14 bg-cta/10 rounded-2xl flex items-center justify-center text-cta font-black text-xl shadow-inner">
                                    {{ $ins['no_label'] }}
                                </div>
                                <div>
                                    <p class="text-[10px] text-text/40 font-black uppercase tracking-widest">Label ID</p>
                                    <p class="text-sm font-black text-primary-dark">Batch #{{ $ins['no_label'] }}</p>
                                </div>
                            </div>
                            
                            <div class="text-right">
                                <p class="text-[10px] text-text/40 font-black uppercase tracking-widest">Diambil</p>
                                <p class="text-xl font-black text-cta">{{ $ins['bobot_diambil'] }} <span class="text-xs opacity-40">Kg</span></p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col md:flex-row items-center justify-center gap-4">
                <a href="{{ route('stok-keluar.create') }}" class="w-full md:w-auto px-10 py-5 bg-white border-2 border-cta/20 hover:border-cta text-cta font-black rounded-2xl transition-all duration-300 flex items-center justify-center gap-3">
                    <i data-lucide="minus-circle" class="w-5 h-5"></i> Keluarkan Lagi
                </a>
                <a href="{{ route('dashboard') }}" class="w-full md:w-auto px-10 py-5 bg-primary hover:bg-primary-dark text-white font-black rounded-2xl shadow-xl shadow-primary/20 transition-all duration-300 flex items-center justify-center gap-3 hover:-translate-y-1">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Ke Dashboard
                </a>
            </div>
        </div>
        
        <div class="bg-cta/5 p-6 border-t border-cta/10 flex items-center justify-center gap-3 text-cta/60 text-sm font-bold italic">
            <i data-lucide="shield-check" class="w-4 h-4"></i>
            <span>Transaksi ini telah tercatat dalam sistem audit log FIFO secara permanen.</span>
        </div>
    </div>
</div>
@endsection
