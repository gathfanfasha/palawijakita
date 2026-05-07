@extends('layouts.app')

@section('title', 'Riwayat Pembayaran - Sistem Palawija')
@section('header', 'Audit Pembayaran')

@section('content')
<div class="space-y-10">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-black text-primary-dark tracking-tight">Riwayat Transaksi Keluar</h2>
            <p class="text-text/50 text-sm font-medium">Lacak semua bukti pembayaran yang telah disalurkan kepada petani.</p>
        </div>
        <a href="{{ route('pembayaran.export', request()->all()) }}" class="px-6 py-3 bg-red-500 hover:bg-red-600 text-white text-xs font-black uppercase tracking-widest rounded-2xl shadow-lg shadow-red-500/20 transition-all duration-300 hover:-translate-y-1 flex items-center gap-2">
            <i data-lucide="file-text" class="w-4 h-4"></i> Export PDF
        </a>
    </div>

    <!-- Filter Bar -->
    <x-filter-bar 
        :action="route('pembayaran.index')" 
        :filters="[
            ['name' => 'petani_id', 'label' => 'Petani', 'type' => 'select', 'options' => $petanis],
            ['name' => 'item_id', 'label' => 'Barang', 'type' => 'select', 'options' => $barangs],
            ['name' => 'start_date', 'label' => 'Dari Tanggal', 'type' => 'date'],
            ['name' => 'end_date', 'label' => 'Sampai Tanggal', 'type' => 'date'],
        ]" 
    />

    <!-- Table -->
    <x-card icon="credit-card">
        <x-table :headers="['Tanggal Bayar', 'Petani', 'Barang', 'Nominal', 'Status Hutang']">
            @forelse($pembayarans as $pembayaran)
                <tr class="group hover:bg-slate-50/50 transition-colors">
                    <td class="py-5 px-6 border-b border-primary/5 text-sm font-bold text-text/60 italic">
                        {{ \Carbon\Carbon::parse($pembayaran->tgl_bayar)->format('d M Y') }}
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5">
                        <p class="font-black text-primary-dark tracking-tight">{{ $pembayaran->hutang->stokMasuk->petani->nama_petani }}</p>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5">
                        <p class="text-sm font-bold text-text/70">{{ $pembayaran->hutang->stokMasuk->barang->nama_barang }}</p>
                        <p class="text-[10px] text-text/30 font-black uppercase tracking-tight">Label: {{ $pembayaran->hutang->stokMasuk->no_label }}</p>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5 text-right">
                        <span class="text-lg font-black text-secondary">Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</span>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5 text-center">
                        @php
                            $statusColors = [
                                'belum_lunas' => 'bg-cta/10 text-cta border-cta/10',
                                'waiting_confirmation' => 'bg-primary/10 text-primary border-primary/10',
                                'disputed' => 'bg-red-50 text-red-600 border-red-100',
                                'lunas' => 'bg-secondary/10 text-secondary border-secondary/10',
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $statusColors[$pembayaran->hutang->status] ?? 'bg-background text-text/40' }}">
                            {{ str_replace('_', ' ', ucfirst($pembayaran->hutang->status)) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-12 text-center">
                        <div class="flex flex-col items-center justify-center gap-3 opacity-20">
                            <i data-lucide="receipt-text" class="w-16 h-16"></i>
                            <p class="font-black uppercase tracking-widest text-xs">Tidak ada riwayat pembayaran ditemukan.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </x-table>
        
        @if($pembayarans->hasPages())
            <div class="px-8 py-6 bg-background/30 border-t border-primary/5">
                {{ $pembayarans->links() }}
            </div>
        @endif
    </x-card>
</div>
@endsection
