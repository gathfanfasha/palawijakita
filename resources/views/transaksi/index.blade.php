@extends('layouts.app')

@section('title', 'Data Transaksi - Sistem Palawija')
@section('header', 'Data Transaksi')

@section('content')
<div x-data="{ 
    detailOpen: false, 
    previewOpen: false,
    previewUrl: '',
    selected: null,
    openDetail(item) {
        this.selected = item;
        this.detailOpen = true;
        setTimeout(() => lucide.createIcons(), 50);
    },
    openPreview(url) {
        this.previewUrl = url;
        this.previewOpen = true;
    }
}" class="space-y-10">
    
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6 lg:gap-8">
        <x-stat-card 
            title="Total Pengeluaran" 
            value="Rp {{ number_format($summary['total_cash_out'], 0, ',', '.') }}" 
            color="red" 
            icon="banknote"
        />
        <x-stat-card 
            title="Total Pemasukan" 
            value="Rp {{ number_format($summary['total_income'], 0, ',', '.') }}" 
            color="secondary" 
            icon="trending-up"
        />
        <x-stat-card 
            title="Vol. Masuk" 
            value="{{ number_format($summary['total_vol_masuk'], 2, ',', '.') }} Kg" 
            color="primary" 
            icon="download"
        />
        <x-stat-card 
            title="Vol. Keluar" 
            value="{{ number_format($summary['total_vol_keluar'], 2, ',', '.') }} Kg" 
            color="amber" 
            icon="upload"
        />
        <x-stat-card 
            title="Stok Bersih" 
            value="{{ number_format($summary['net_stock'], 2, ',', '.') }} Kg" 
            color="blue" 
            icon="package"
        />
    </div>

    <!-- Filter Bar -->
    <x-filter-bar 
        :action="route('transactions.index')" 
        :filters="[
            ['name' => 'petani_id', 'label' => 'Pihak Mitra', 'type' => 'select', 'options' => $petanis],
            ['name' => 'item_id', 'label' => 'Komoditas', 'type' => 'select', 'options' => $barangs],
            ['name' => 'start_date', 'label' => 'Dari Tanggal', 'type' => 'date'],
            ['name' => 'end_date', 'label' => 'Sampai Tanggal', 'type' => 'date'],
        ]" 
    />

    <!-- Transaction Table -->
    <x-card icon="activity">
        <x-table :headers="['Waktu', 'Tipe', 'Keterangan', 'Pihak Terkait', 'Volume', 'Uang', 'Admin', 'Detail']">
            @forelse($transactions as $trx)
                <tr class="group hover:bg-slate-50/50 transition-colors">
                    <td class="py-5 px-6 border-b border-primary/5">
                        <div class="flex flex-col">
                            <span class="text-xs font-bold text-text/60 italic">{{ \Carbon\Carbon::parse($trx['date'])->format('d M Y') }}</span>
                            <span class="text-[10px] font-black text-primary/40">{{ \Carbon\Carbon::parse($trx['date'])->format('H:i') }}</span>
                        </div>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5">
                        @if($trx['type'] === 'masuk')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-primary/10 text-primary rounded-full text-[10px] font-black uppercase tracking-widest border border-primary/10">
                                <i data-lucide="arrow-down-left" class="w-3 h-3"></i> Masuk
                            </span>
                        @elseif($trx['type'] === 'keluar')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-amber-100">
                                <i data-lucide="arrow-up-right" class="w-3 h-3"></i> Keluar
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-50 text-red-500 rounded-full text-[10px] font-black uppercase tracking-widest border border-red-100">
                                <i data-lucide="credit-card" class="w-3 h-3"></i> Cicilan
                            </span>
                        @endif
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5">
                        <span class="text-sm font-black text-primary-dark tracking-tight">{{ $trx['item'] }}</span>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5">
                        <span class="text-sm font-bold text-text/70">{{ $trx['party'] }}</span>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5 text-right font-black text-primary-dark">
                        @if($trx['weight'] > 0)
                            {{ number_format($trx['weight'], 2, ',', '.') }} <span class="text-[10px] opacity-30">Kg</span>
                        @else
                            <span class="text-[10px] font-bold text-text/20 uppercase">-</span>
                        @endif
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5 text-right">
                        @if($trx['financial_amount'] > 0)
                            <span class="text-sm font-black {{ $trx['financial_type'] === 'pemasukan' ? 'text-secondary' : 'text-red-500' }}">
                                {{ $trx['financial_type'] === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($trx['financial_amount'], 0, ',', '.') }}
                            </span>
                        @else
                            <span class="text-[10px] font-bold text-text/20 uppercase tracking-widest">-</span>
                        @endif
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5">
                        <span class="text-[10px] font-bold text-text/40 uppercase tracking-tight">{{ $trx['admin'] }}</span>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5 text-center">
                        <button @click="openDetail({{ json_encode($trx) }})" class="p-2 bg-primary/5 hover:bg-primary text-primary hover:text-white rounded-lg transition-all duration-300 shadow-sm group-hover:scale-110">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-12 text-center">
                        <div class="flex flex-col items-center justify-center gap-3 opacity-20">
                            <i data-lucide="activity" class="w-16 h-16"></i>
                            <p class="font-black uppercase tracking-widest text-xs">Belum ada riwayat transaksi.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </x-table>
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
                class="bg-white rounded-[48px] shadow-2xl w-full max-w-4xl overflow-hidden animate-in zoom-in slide-in-from-bottom-12 duration-700 relative flex flex-col md:flex-row min-h-[500px]"
            >
                <!-- Left Side: Header & Status -->
                <div :class="{
                    'bg-primary': selected?.type === 'masuk',
                    'bg-amber-500': selected?.type === 'keluar',
                    'bg-red-500': selected?.type === 'pembayaran_hutang'
                }" class="md:w-1/3 p-8 md:p-12 text-white relative overflow-hidden flex flex-col justify-between shrink-0">
                    <!-- Background Pattern -->
                    <div class="absolute inset-0 opacity-10 pointer-events-none">
                        <i :data-lucide="selected?.type === 'masuk' ? 'download' : (selected?.type === 'keluar' ? 'upload' : 'credit-card')" class="absolute -bottom-10 -right-10 w-64 h-64"></i>
                    </div>

                    <div class="relative z-10">
                        <div class="p-4 bg-white/10 rounded-2xl w-fit mb-8 border border-white/10">
                            <i :data-lucide="selected?.type === 'masuk' ? 'file-input' : (selected?.type === 'keluar' ? 'file-output' : 'receipt')" class="w-8 h-8 text-white"></i>
                        </div>
                        <p class="text-[10px] font-black uppercase tracking-[0.3em] mb-2 opacity-60" x-text="'Transaksi ' + selected?.type.replace('_', ' ')"></p>
                        <h3 class="text-3xl font-black tracking-tighter leading-tight" x-text="selected?.item"></h3>
                        
                        <div class="mt-8 space-y-6">
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 mb-1">Nomor Label / Batch</p>
                                <p class="text-xl font-black italic">#<span x-text="selected?.label"></span></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 mb-1">Waktu Transaksi</p>
                                <p class="text-lg font-bold" x-text="selected?.date ? new Date(selected.date).toLocaleString('id-ID', {day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'}) : ''"></p>
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 pt-12 border-t border-white/10">
                        <div class="flex items-center gap-3 text-white/40 italic text-[10px] font-bold">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                            <span>Audit Log System #<span x-text="selected?.id"></span></span>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Content Details -->
                <div class="flex-1 p-8 md:p-12 lg:p-16 relative bg-white overflow-y-auto max-h-[90vh] md:max-h-none">
                    <button @click="detailOpen = false" class="absolute top-8 right-8 p-3 text-text/20 hover:text-red-500 hover:bg-red-50 rounded-2xl transition-all z-20">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>

                    <div class="space-y-10">
                        <div>
                            <h4 class="text-2xl font-black text-primary-dark tracking-tight">Rincian Transaksi</h4>
                            <p class="text-text/40 text-sm font-medium mt-1">Informasi lengkap mengenai arus barang dan finansial.</p>
                        </div>

                        <div class="grid grid-cols-2 gap-8">
                            <div>
                                <p class="text-[10px] font-black text-text/30 uppercase tracking-widest mb-1">Pihak Mitra</p>
                                <p class="text-lg font-black text-primary-dark" x-text="selected?.party"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-text/30 uppercase tracking-widest mb-1">Volume Barang</p>
                                <p class="text-lg font-black text-primary-dark"><span x-text="selected?.weight || '0'"></span> Kg</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-text/30 uppercase tracking-widest mb-1">Nilai Finansial</p>
                                <p :class="selected?.financial_type === 'pemasukan' ? 'text-secondary' : 'text-red-500'" class="text-lg font-black">
                                    <span x-text="selected?.financial_type === 'pemasukan' ? '+' : '-'"></span> Rp <span x-text="new Intl.NumberFormat('id-ID').format(selected?.financial_amount || 0)"></span>
                                </p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-text/30 uppercase tracking-widest mb-1">Status / Admin</p>
                                <div class="flex flex-col gap-1">
                                    <span :class="selected?.payment_status === 'lunas' || selected?.payment_status === 'Lunas (Jual)' ? 'text-secondary' : 'text-red-500'" 
                                        class="text-xs font-black uppercase tracking-widest" x-text="selected?.payment_status"></span>
                                    <p class="text-[10px] font-bold text-text/40 uppercase" x-text="'Petugas: ' + selected?.admin"></p>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 pt-10">
                            <p class="text-[10px] font-black text-text/30 uppercase tracking-widest mb-6 flex items-center gap-2">
                                <i data-lucide="camera" class="w-3 h-3"></i> Dokumentasi Visual
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <!-- Foto Timbang -->
                                <template x-if="selected?.raw_data?.foto_bukti">
                                    <div class="space-y-3">
                                        <p class="text-[9px] font-black text-text/40 uppercase tracking-tighter italic">Foto Pendukung:</p>
                                        <div @click="openPreview('/storage/' + selected.raw_data.foto_bukti)" class="rounded-3xl overflow-hidden border-2 border-slate-50 shadow-sm aspect-video cursor-pointer group hover:ring-4 hover:ring-primary/10 transition-all">
                                            <img :src="'/storage/' + selected.raw_data.foto_bukti" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        </div>
                                    </div>
                                </template>
                                <!-- Nota Bayar / Penerimaan -->
                                <template x-if="selected?.raw_data?.nota_bayar || selected?.raw_data?.nota_penerimaan">
                                    <div class="space-y-3">
                                        <p class="text-[9px] font-black text-secondary uppercase tracking-tighter italic">Nota Transaksi:</p>
                                        <div @click="openPreview('/storage/' + (selected.raw_data.nota_bayar || selected.raw_data.nota_penerimaan))" class="rounded-3xl overflow-hidden border-2 border-secondary/10 shadow-sm aspect-video ring-8 ring-secondary/5 cursor-pointer group hover:ring-[12px] transition-all">
                                            <img :src="'/storage/' + (selected.raw_data.nota_bayar || selected.raw_data.nota_penerimaan)" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <template x-if="selected?.raw_data?.catatan">
                            <div class="bg-slate-50 p-6 rounded-3xl border border-slate-100">
                                <p class="text-[10px] font-black text-text/30 uppercase tracking-widest mb-2">Catatan</p>
                                <p class="text-sm font-medium text-text/60 italic leading-relaxed" x-text="selected.raw_data.catatan"></p>
                            </div>
                        </template>
                    </div>

                    <div class="mt-12 flex justify-end">
                        <button @click="detailOpen = false" class="px-10 py-4 bg-slate-100 hover:bg-red-50 text-text/30 hover:text-red-500 font-black text-[10px] uppercase tracking-widest rounded-2xl transition-all duration-300">
                            Tutup Jendela Detail
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Image Modal -->
    <div 
        x-show="previewOpen" 
        class="fixed inset-0 z-[110] flex items-center justify-center p-4 md:p-8"
        style="display: none;"
        x-cloak
    >
        <!-- Backdrop -->
        <div 
            class="fixed inset-0 bg-black/95 backdrop-blur-md transition-opacity" 
            @click="previewOpen = false"
        ></div>

        <!-- Content -->
        <div class="relative max-w-5xl w-full h-full flex flex-col items-center justify-center gap-6 animate-in zoom-in duration-500">
            <!-- Action Bar -->
            <div class="absolute top-0 right-0 left-0 flex justify-between items-center p-4 md:p-0">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-white/10 rounded-xl backdrop-blur-md">
                        <i data-lucide="image" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-white/50 text-xs font-black uppercase tracking-widest">Full Preview Dokumentasi</span>
                </div>
                
                <div class="flex items-center gap-2">
                    <a :href="previewUrl" download class="flex items-center gap-2 px-6 py-3 bg-white hover:bg-secondary text-primary-dark hover:text-white rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all duration-300 shadow-xl group">
                        <i data-lucide="download" class="w-4 h-4 group-hover:scale-110 transition-transform"></i>
                        Simpan Gambar
                    </a>
                    <button @click="previewOpen = false" class="p-3 bg-white/10 hover:bg-red-500 text-white rounded-2xl transition-all duration-300">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>

            <!-- Image Container -->
            <div class="flex-1 w-full flex items-center justify-center overflow-hidden">
                <img :src="previewUrl" class="max-w-full max-h-full object-contain rounded-[32px] shadow-2xl border border-white/10">
            </div>

            <!-- Footer Info -->
            <div class="text-center">
                <p class="text-white/30 text-[10px] font-bold uppercase tracking-[0.3em]">Gunakan tombol di atas untuk mengunduh berkas asli.</p>
            </div>
        </div>
    </div>

</div>
@endsection
