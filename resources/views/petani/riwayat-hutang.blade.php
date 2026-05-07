@extends('layouts.app')

@section('title', 'Riwayat Keuangan - Sistem Palawija')
@section('header', 'Riwayat Keuangan')

@section('content')
<div x-data="{ 
    detailOpen: false, 
    selected: null,
    openDetail(item) {
        this.selected = item;
        this.detailOpen = true;
        setTimeout(() => lucide.createIcons(), 50);
    }
}" class="space-y-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-primary-dark tracking-tight">Status Tagihan Saya</h2>
            <p class="text-text/50 text-sm font-medium">Lacak pelunasan dana dari setiap setoran barang Anda.</p>
        </div>
    </div>

    <x-card icon="banknote">
        <x-table :headers="['Tgl Tagihan', 'Komoditas', 'Total Dana', 'Sisa Belum Dibayar', 'Status Pelunasan', 'Detail & Aksi']">
            @forelse($data as $item)
                <tr class="group hover:bg-slate-50/50 transition-colors">
                    <td class="py-5 px-6 border-b border-primary/5">
                        <span class="text-xs font-bold text-text/60 italic">{{ $item->created_at->format('d M Y') }}</span>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5">
                        <p class="text-sm font-black text-primary-dark tracking-tight">{{ $item->stokMasuk->barang->nama_barang }}</p>
                        <p class="text-[10px] text-text/30 font-bold uppercase tracking-tight">Label: {{ $item->stokMasuk->no_label }}</p>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5 text-right font-black text-primary-dark">
                        Rp {{ number_format($item->total_tagihan, 0, ',', '.') }}
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5 text-right font-black text-red-500">
                        @if($item->sisa_tagihan > 0)
                            Rp {{ number_format($item->sisa_tagihan, 0, ',', '.') }}
                        @else
                            <span class="text-secondary">LUNAS</span>
                        @endif
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5 text-center">
                        @if($item->status === 'lunas')
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-black uppercase tracking-widest border border-green-200">
                                <i data-lucide="check-circle" class="w-3 h-3 inline mr-1"></i> Selesai
                            </span>
                        @elseif($item->status === 'waiting_confirmation')
                            <span class="px-3 py-1 bg-amber-50 text-amber-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-amber-100 animate-pulse">
                                <i data-lucide="help-circle" class="w-3 h-3 inline mr-1"></i> Verifikasi Anda
                            </span>
                        @elseif($item->status === 'disputed')
                            <span class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-red-100">
                                <i data-lucide="alert-triangle" class="w-3 h-3 inline mr-1"></i> Dispute
                            </span>
                        @else
                            <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-blue-100">
                                <i data-lucide="clock" class="w-3 h-3 inline mr-1"></i> Berjalan
                            </span>
                        @endif
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5 text-center">
                        <button @click="openDetail({{ json_encode($item) }})" class="p-2 bg-primary/5 hover:bg-primary text-primary hover:text-white rounded-lg transition-all duration-300 shadow-sm group-hover:scale-110" title="Lihat Rincian & Nota">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-20 text-center">
                        <div class="flex flex-col items-center justify-center gap-3 opacity-20">
                            <i data-lucide="receipt" class="w-16 h-16"></i>
                            <p class="font-black uppercase tracking-widest text-xs">Belum ada catatan tagihan.</p>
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

    <!-- Detail Modal -->
    <div 
        x-show="detailOpen" 
        class="fixed inset-0 z-[100] overflow-y-auto"
        style="display: none;"
        x-cloak
    >
        <!-- Backdrop -->
        <div 
            class="fixed inset-0 bg-primary-dark/80 backdrop-blur-xl transition-opacity" 
            @click="detailOpen = false"
        ></div>

        <!-- Modal Content Container -->
        <div class="flex min-h-full items-center justify-center p-4 md:p-6">
            <!-- Modal Content Box -->
            <div 
                @click.away="detailOpen = false"
                class="bg-white rounded-[48px] shadow-2xl w-full max-w-4xl overflow-hidden animate-in zoom-in slide-in-from-bottom-12 duration-700 relative flex flex-col md:flex-row max-h-[90vh]"
            >
                <!-- Left Side: Header & Status -->
                <div class="md:w-1/3 bg-primary p-8 md:p-12 text-white relative overflow-hidden flex flex-col justify-between shrink-0">
                    <div class="absolute inset-0 opacity-10 pointer-events-none">
                        <i data-lucide="banknote" class="absolute -bottom-10 -right-10 w-64 h-64"></i>
                    </div>

                    <div class="relative z-10">
                        <div class="p-4 bg-white/10 rounded-2xl w-fit mb-8 border border-white/10">
                            <i data-lucide="receipt" class="w-8 h-8 text-secondary"></i>
                        </div>
                        <p class="text-[10px] font-black uppercase tracking-[0.3em] mb-2 opacity-60">Rincian Tagihan</p>
                        <h3 class="text-3xl font-black tracking-tighter leading-tight" x-text="selected?.stok_masuk?.barang?.nama_barang"></h3>
                        
                        <div class="mt-8 space-y-6">
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 mb-1">Total Tagihan</p>
                                <p class="text-2xl font-black">Rp <span x-text="new Intl.NumberFormat('id-ID').format(selected?.total_tagihan || 0)"></span></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 mb-1">Sisa Tagihan</p>
                                <p class="text-xl font-black text-secondary">Rp <span x-text="new Intl.NumberFormat('id-ID').format(selected?.sisa_tagihan || 0)"></span></p>
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 pt-12 border-t border-white/10">
                        <div class="flex items-center gap-3 text-white/40 italic text-[10px] font-bold">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                            <span>Audit Keuangan Terverifikasi</span>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Action & Proof -->
                <div class="flex-1 p-8 md:p-12 lg:p-16 relative bg-white overflow-y-auto">
                    <button @click="detailOpen = false" class="absolute top-8 right-8 p-3 text-text/20 hover:text-red-50 hover:bg-red-50 rounded-2xl transition-all z-20">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>

                    <div class="space-y-10">
                        <div>
                            <h4 class="text-2xl font-black text-primary-dark tracking-tight">Bukti Pembayaran</h4>
                            <p class="text-text/40 text-sm font-medium mt-1 text-balance">Daftar nota dan riwayat uang yang telah diserahkan oleh gudang.</p>
                        </div>

                        <!-- Payment Proof List -->
                        <div class="space-y-6">
                            <template x-if="selected?.pembayarans?.length > 0">
                                <div class="grid grid-cols-1 gap-4">
                                    <template x-for="pay in selected.pembayarans" :key="pay.id">
                                        <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100 space-y-4">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <p class="text-[10px] font-black text-text/30 uppercase tracking-widest">Tanggal Bayar</p>
                                                    <p class="text-sm font-black text-primary-dark" x-text="pay.tgl_bayar"></p>
                                                </div>
                                                <div class="text-right">
                                                    <p class="text-[10px] font-black text-text/30 uppercase tracking-widest">Nominal</p>
                                                    <p class="text-lg font-black text-secondary">Rp <span x-text="new Intl.NumberFormat('id-ID').format(pay.nominal)"></span></p>
                                                </div>
                                            </div>
                                            
                                            <template x-if="pay.nota_bayar">
                                                <div class="pt-4 border-t border-slate-200">
                                                    <p class="text-[9px] font-black text-text/40 uppercase italic mb-3">Foto Nota / Kuitansi:</p>
                                                    <a :href="'/storage/' + pay.nota_bayar" target="_blank" class="block rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:opacity-90 transition-opacity">
                                                        <img :src="'/storage/' + pay.nota_bayar" class="w-full aspect-video object-cover">
                                                    </a>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <template x-if="!selected?.pembayarans?.length">
                                <div class="py-12 text-center bg-slate-50 rounded-3xl border border-dashed border-slate-200">
                                    <p class="text-xs font-bold text-text/30 uppercase tracking-widest">Belum ada pembayaran tercatat.</p>
                                </div>
                            </template>
                        </div>

                        <!-- Action Buttons -->
                        <template x-if="selected?.status === 'waiting_confirmation'">
                            <div class="pt-8 border-t border-slate-100">
                                <p class="text-xs font-black text-primary-dark mb-4">Apakah Anda sudah menerima seluruh dana di atas?</p>
                                <div class="flex flex-col sm:flex-row gap-3">
                                    <form :action="'/hutang/approve/' + selected.id" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full py-4 bg-secondary text-white rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-secondary/20 hover:bg-secondary-dark transition-all active:scale-95">
                                            Ya, Saya Sudah Terima
                                        </button>
                                    </form>
                                    <form :action="'/hutang/dispute/' + selected.id" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full py-4 bg-red-500 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-red-500/20 hover:bg-red-600 transition-all active:scale-95">
                                            Ada Masalah (Dispute)
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
