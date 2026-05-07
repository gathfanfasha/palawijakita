@extends('layouts.app')

@section('title', 'Laporan Setoran - Sistem Palawija')
@section('header', 'Laporan Setoran')

@section('content')
<div class="space-y-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-primary-dark tracking-tight">Riwayat Setoran Saya</h2>
            <p class="text-text/50 text-sm font-medium">Pantau data komoditas yang telah Anda kirimkan ke gudang.</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <x-filter-bar 
        :action="route('petani.setoran')" 
        :filters="[
            ['name' => 'barang_id', 'label' => 'Filter Komoditas', 'type' => 'select', 'options' => $barangs->pluck('nama_barang', 'id')],
        ]" 
    />

    <x-card icon="download">
        <x-table :headers="['Waktu Masuk', 'Komoditas', 'Nomor Label', 'Berat (Kg)', 'Status Proses']">
            @forelse($data as $item)
                <tr class="group hover:bg-slate-50/50 transition-colors">
                    <td class="py-5 px-6 border-b border-primary/5">
                        <div class="flex flex-col">
                            <span class="text-xs font-black text-primary-dark">{{ $item->created_at->format('d M Y') }}</span>
                            <span class="text-[10px] font-bold text-text/30 uppercase tracking-widest">{{ $item->created_at->format('H:i') }} WIB</span>
                        </div>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5">
                        <span class="text-sm font-black text-primary-dark tracking-tight">{{ $item->barang->nama_barang }}</span>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5">
                        <span class="inline-flex items-center px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-black uppercase tracking-widest border border-slate-200 shadow-sm">
                            #{{ $item->no_label }}
                        </span>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5 text-right font-black text-primary-dark">
                        {{ number_format($item->bobot_tersisa, 2, ',', '.') }} <span class="text-[10px] opacity-30 uppercase">Kg</span>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5">
                        @if($item->status_bayar === 'lunas')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-black uppercase tracking-widest border border-green-200">
                                <i data-lucide="check-circle" class="w-3 h-3"></i> Lunas (Tunai)
                            </span>
                        @elseif($item->hutang)
                            @if($item->hutang->status === 'lunas')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-black uppercase tracking-widest border border-green-200">
                                    <i data-lucide="shield-check" class="w-3 h-3"></i> Hutang Lunas
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-[10px] font-black uppercase tracking-widest border border-blue-200">
                                    <i data-lucide="clock" class="w-3 h-3"></i> Diproses (Hutang)
                                </span>
                            @endif
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-amber-100 animate-pulse">
                                <i data-lucide="timer" class="w-3 h-3"></i> Menunggu
                            </span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-20 text-center">
                        <div class="flex flex-col items-center justify-center gap-3 opacity-20">
                            <i data-lucide="inbox" class="w-16 h-16"></i>
                            <p class="font-black uppercase tracking-widest text-xs">Belum ada riwayat setoran.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </x-table>
        
        @if($data->hasPages())
            <div class="px-8 py-6 bg-background/30 border-t border-primary/5">
                {{ $data->links() }}
            </div>
        @endif
    </x-card>
</div>
@endsection
