@extends('layouts.app')

@section('title', 'Rekap Hutang - Sistem Palawija')
@section('header', 'Manajemen Piutang & Hutang')

@section('content')
<div class="space-y-10" x-data="{ 
    paymentModalOpen: false, 
    selectedHutang: { id: '', name: '', sisa: 0 }
}">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-black text-primary-dark tracking-tight">Data Rekap Hutang</h2>
            <p class="text-text/50 text-sm font-medium">Monitoring kewajiban pembayaran kepada petani.</p>
        </div>
        <a href="{{ route('hutang.export', request()->all()) }}" class="px-6 py-3 bg-red-500 hover:bg-red-600 text-white text-xs font-black uppercase tracking-widest rounded-2xl shadow-lg shadow-red-500/20 transition-all duration-300 hover:-translate-y-1 flex items-center gap-2">
            <i data-lucide="file-text" class="w-4 h-4"></i> Export PDF
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
        <x-stat-card 
            title="Total Hutang" 
            value="Rp {{ number_format($summary['total_hutang'], 0, ',', '.') }}" 
            color="primary" 
            icon="wallet"
        />
        <x-stat-card 
            title="Total Terbayar" 
            value="Rp {{ number_format($summary['total_terbayar'], 0, ',', '.') }}" 
            color="secondary" 
            icon="check-circle"
        />
        <x-stat-card 
            title="Sisa Tagihan" 
            value="Rp {{ number_format($summary['total_sisa'], 0, ',', '.') }}" 
            color="red" 
            icon="alert-circle"
        />
    </div>

    <!-- Filter Bar -->
    <x-filter-bar 
        :action="route('hutang.index')" 
        :filters="[
            ['name' => 'petani_id', 'label' => 'Petani', 'type' => 'select', 'options' => $petanis],
            ['name' => 'item_id', 'label' => 'Barang', 'type' => 'select', 'options' => $barangs],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => $statuses],
            ['name' => 'start_date', 'label' => 'Dari Tanggal', 'type' => 'date'],
            ['name' => 'end_date', 'label' => 'Sampai Tanggal', 'type' => 'date'],
        ]" 
    />

    <!-- Table -->
    <x-card icon="list">
        <x-table :headers="['Petani', 'Barang', 'Jatuh Tempo', 'Total Tagihan', 'Sisa Tagihan', 'Status', 'Aksi']">
            @forelse($hutangs as $hutang)
                <tr class="group hover:bg-slate-50/50 transition-colors">
                    <td class="py-5 px-6 border-b border-primary/5">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="font-black text-primary-dark tracking-tight">{{ $hutang->stokMasuk->petani->nama_petani }}</p>
                                <p class="text-[10px] text-text/40 font-bold uppercase tracking-widest">{{ $hutang->stokMasuk->petani->no_wa }}</p>
                            </div>
                            @php
                                $phone = preg_replace('/[^0-9]/', '', $hutang->stokMasuk->petani->no_wa ?? $hutang->stokMasuk->petani->kontak);
                                if (str_starts_with($phone, '0')) {
                                    $phone = '62' . substr($phone, 1);
                                }
                                $message = "Halo " . $hutang->stokMasuk->petani->nama_petani . ", kami ingin mengonfirmasi terkait tagihan Anda untuk barang " . $hutang->stokMasuk->barang->nama_barang . " (Label: " . $hutang->stokMasuk->no_label . ") sebesar Rp " . number_format($hutang->sisa_tagihan, 0, ',', '.') . ".";
                            @endphp
                            <a href="https://wa.me/{{ $phone }}?text={{ urlencode($message) }}" target="_blank" class="p-2 bg-green-500/10 text-green-600 rounded-xl hover:bg-green-500 hover:text-white transition-all duration-300 shadow-sm" title="Hubungi via WhatsApp">
                                <i data-lucide="message-circle" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5">
                        <p class="text-sm font-bold text-text/70">{{ $hutang->stokMasuk->barang->nama_barang }}</p>
                        <p class="text-[10px] text-text/30 font-black uppercase tracking-tight">Label: {{ $hutang->stokMasuk->no_label }}</p>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5">
                        <span class="text-xs font-bold text-text/60 italic">{{ \Carbon\Carbon::parse($hutang->tgl_jatuh_tempo)->format('d M Y') }}</span>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5 text-right">
                        <span class="text-sm font-black text-text/70">Rp {{ number_format($hutang->total_tagihan, 0, ',', '.') }}</span>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5 text-right">
                        <span class="text-sm font-black text-red-500">Rp {{ number_format($hutang->sisa_tagihan, 0, ',', '.') }}</span>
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
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $statusColors[$hutang->status] ?? 'bg-background text-text/40' }}">
                            {{ str_replace('_', ' ', ucfirst($hutang->status)) }}
                        </span>
                    </td>
                    <td class="py-5 px-6 border-b border-primary/5 text-center">
                        @if($hutang->status !== 'lunas')
                            <button x-on:click='selectedHutang = { id: {{ $hutang->id }}, name: @json($hutang->stokMasuk->petani->nama_petani), sisa: {{ $hutang->sisa_tagihan }} }; paymentModalOpen = true; $nextTick(() => lucide.createIcons())' 
                                class="px-4 py-2 bg-primary text-white text-[10px] font-black uppercase tracking-widest rounded-xl shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all duration-300 hover:-translate-y-0.5 active:scale-95">
                                Bayar
                            </button>
                        @else
                            <i data-lucide="check-circle-2" class="w-5 h-5 text-secondary mx-auto"></i>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-12 text-center">
                        <div class="flex flex-col items-center justify-center gap-3 opacity-20">
                            <i data-lucide="search" class="w-16 h-16"></i>
                            <p class="font-black uppercase tracking-widest text-xs">Tidak ada data hutang ditemukan.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </x-table>
        
        @if($hutangs->hasPages())
            <div class="px-8 py-6 bg-background/30 border-t border-primary/5">
                {{ $hutangs->links() }}
            </div>
        @endif
    </x-card>

    <!-- Payment Modal -->
    <div id="paymentModal" 
        class="fixed inset-0 z-[100] overflow-y-auto" 
        x-show="paymentModalOpen" 
        x-cloak
        style="display: none;"
    >
        <!-- Backdrop -->
        <div 
            class="fixed inset-0 bg-primary-dark/80 backdrop-blur-xl transition-opacity" 
            @click="paymentModalOpen = false"
        ></div>

        <!-- Modal Content Container -->
        <div class="flex min-h-full items-center justify-center p-4 md:p-6">
            <div class="bg-white rounded-[48px] shadow-2xl w-full max-w-4xl overflow-hidden animate-in zoom-in slide-in-from-bottom-12 duration-700 relative flex flex-col md:flex-row min-h-[500px]"
                 x-show="paymentModalOpen"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
            >
                
                <!-- Left Side: Info Summary (Primary Color) -->
                <div class="md:w-1/3 bg-primary p-6 lg:p-10 md:p-12 text-white relative overflow-hidden flex flex-col justify-between shrink-0">
                    <!-- Pattern Overlay -->
                    <div class="absolute inset-0 opacity-10 pointer-events-none">
                        <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                                    <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1"/>
                                </pattern>
                            </defs>
                            <rect width="100%" height="100%" fill="url(#grid)" />
                        </svg>
                    </div>

                    <div class="relative z-10">
                        <div class="p-4 bg-white/10 rounded-2xl w-fit mb-8">
                            <i data-lucide="receipt" class="w-8 h-8 text-secondary"></i>
                        </div>
                        <h3 class="text-3xl font-black tracking-tight mb-2">Informasi Tagihan</h3>
                        <p class="text-white/60 text-sm font-medium">Lakukan verifikasi data petani sebelum memproses pembayaran.</p>
                        
                        <div class="mt-12 space-y-8">
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 mb-2">Penerima Dana</p>
                                <p class="text-xl font-black" x-text="selectedHutang.name"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 mb-2">Status Saat Ini</p>
                                <span class="px-3 py-1 bg-white/10 rounded-lg text-[10px] font-black uppercase tracking-widest text-secondary border border-secondary/20">Belum Lunas</span>
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 pt-12 border-t border-white/10">
                        <div class="flex items-center gap-3 text-white/40 italic text-[10px] font-bold">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                            <span>Transaksi Terenkripsi & Aman</span>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Action Form -->
                <div class="flex-1 p-6 lg:p-10 md:p-16 relative bg-white overflow-y-auto">
                    <button @click="paymentModalOpen = false" class="absolute top-8 right-8 p-3 text-text/20 hover:text-red-500 hover:bg-red-50 rounded-2xl transition-all">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>

                    <div class="mb-12">
                        <h4 class="text-2xl font-black text-primary-dark tracking-tight">Proses Pembayaran</h4>
                        <p class="text-text/40 text-sm font-medium mt-1 text-balance">Masukkan nominal uang yang diserahkan ke petani.</p>
                    </div>

                    <form action="{{ route('hutang.pay') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
                        @csrf
                        <input type="hidden" name="hutang_id" x-model="selectedHutang.id">
                        
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Nominal Kewajiban</label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="relative group">
                                    <p class="absolute -top-3 left-4 bg-white px-2 text-[9px] font-black text-red-500/60 uppercase tracking-widest z-10">Sisa Tagihan</p>
                                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-red-500 font-black">
                                        Rp
                                    </div>
                                    <input type="text" :value="new Intl.NumberFormat('id-ID').format(selectedHutang.sisa)" class="w-full pl-14 pr-5 py-4 bg-red-50/50 border border-red-100 rounded-2xl text-lg font-black text-red-600 focus:outline-none shadow-inner" readonly>
                                </div>

                                <div class="relative group">
                                    <p class="absolute -top-3 left-4 bg-white px-2 text-[9px] font-black text-primary uppercase tracking-widest z-10">Bayar Berapa?</p>
                                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                                        <span class="font-black">Rp</span>
                                    </div>
                                    <x-currency-input 
                                        name="nominal" 
                                        id="nominal" 
                                        required 
                                        x-model="selectedHutang.sisa"
                                        class="w-full pl-14 pr-5 py-4 bg-background border border-primary/10 rounded-2xl text-lg font-black text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm" 
                                        placeholder="0" 
                                    />
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-3">
                                <label for="tgl_bayar" class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Waktu Pembayaran</label>
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                                        <i data-lucide="calendar" class="w-5 h-5"></i>
                                    </div>
                                    <input type="date" name="tgl_bayar" id="tgl_bayar" required value="{{ date('Y-m-d') }}"
                                        class="w-full pl-14 pr-5 py-4 bg-background border border-primary/10 rounded-2xl text-sm font-black text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm">
                                </div>
                            </div>

                            <div class="space-y-3">
                                <label for="nota_bayar" class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Upload Nota Bayar <span class="text-red-500">*</span></label>
                                <div class="relative group">
                                    <input type="file" name="nota_bayar" id="nota_bayar" accept="image/*" required
                                        class="w-full px-4 py-3 bg-background border border-primary/10 rounded-2xl text-xs font-bold text-primary-dark file:mr-4 file:py-1 file:px-3 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:bg-primary/10 file:text-primary hover:file:bg-primary hover:file:text-white transition-all cursor-pointer">
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50 p-6 rounded-[24px] border border-primary/5 flex items-center gap-5">
                            <div class="flex-shrink-0 w-10 h-10 lg:w-12 lg:h-12 bg-white rounded-xl flex items-center justify-center text-cta shadow-sm border border-primary/5">
                                <i data-lucide="alert-circle" class="w-6 h-6"></i>
                            </div>
                            <p class="text-[10px] text-text/50 font-bold leading-relaxed">
                                Pastikan bukti fisik (nota/kuitansi) telah ditandatangani oleh kedua belah pihak sebelum menyimpan transaksi ini.
                            </p>
                        </div>

                        <div class="flex flex-col md:flex-row gap-4 pt-6">
                            <button type="button" @click="paymentModalOpen = false" 
                                class="px-8 py-5 text-text/30 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] hover:bg-red-50 hover:text-red-500 transition-all duration-300">
                                Batalkan
                            </button>
                            <button type="submit" 
                                class="flex-1 px-8 py-5 bg-primary hover:bg-primary-dark text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-2xl shadow-primary/30 transition-all duration-300 hover:-translate-y-1 flex items-center justify-center gap-3">
                                <i data-lucide="check-circle" class="w-4 h-4"></i> Konfirmasi & Simpan Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
@endpush

@endsection
