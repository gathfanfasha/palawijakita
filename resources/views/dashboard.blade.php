@extends('layouts.app')

@section('title', 'Dashboard - Sistem Palawija')
@section('header', 'Dashboard')

@section('content')
<div x-data="{ 
    previewOpen: false, 
    previewUrl: '',
    openPreview(url) {
        this.previewUrl = url;
        this.previewOpen = true;
    }
}">
    @if(session('instructions'))
        <div class="mb-6 lg:mb-10 p-6 lg:p-8 bg-white border border-primary/20 rounded-[32px] shadow-sm relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-6 lg:p-8 opacity-10 group-hover:rotate-12 transition-transform duration-500">
                <i data-lucide="clipboard-list" class="w-24 h-24 text-primary"></i>
            </div>
            <h3 class="text-2xl font-black text-primary-dark mb-6 flex items-center gap-3">
                <div class="p-2 bg-primary/10 rounded-xl text-primary">
                    <i data-lucide="clipboard-list" class="w-6 h-6"></i>
                </div>
                Instruksi Pengambilan Barang (FIFO)
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach(session('instructions') as $inst)
                    <div class="bg-background/50 p-6 rounded-2xl border border-primary/5 shadow-sm hover:border-primary/20 transition-all duration-300">
                        <p class="text-[10px] text-text/40 uppercase font-black tracking-widest mb-1">Label ID</p>
                        <p class="text-3xl font-black text-primary mb-4">{{ $inst['no_label'] }}</p>
                        <div class="flex justify-between items-center pt-4 border-t border-primary/10">
                            <div>
                                <p class="text-[10px] text-text/40 font-bold uppercase">Ambil</p>
                                <p class="text-lg font-black text-primary-dark">{{ $inst['bobot_diambil'] }} <span class="text-xs font-bold text-text/30">Kg</span></p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] text-text/40 font-bold uppercase">Sisa</p>
                                <p class="text-sm font-bold text-text/60">{{ $inst['sisa_di_label'] }} Kg</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-8 flex items-center gap-2 text-sm text-primary/60 font-semibold italic">
                <i data-lucide="info" class="w-4 h-4"></i>
                <span>Pastikan mengambil barang sesuai Label ID di atas untuk menjaga akurasi FIFO.</span>
            </div>
        </div>
    @endif

    @if(Auth::user()->isAdminGudang() || Auth::user()->isSuperAdmin())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 mb-6 lg:mb-10">
            <x-stat-card 
                title="Total Stok Jagung" 
                value="{{ number_format($total_jagung, 0, ',', '.') }}" 
                unit="Kg" 
                color="primary" 
                icon="package"
            />
            <x-stat-card 
                title="Total Stok Kedelai" 
                value="{{ number_format($total_kedelai, 0, ',', '.') }}" 
                unit="Kg" 
                color="secondary" 
                icon="database"
            />
            <x-stat-card 
                title="Total Hutang Petani" 
                value="Rp {{ number_format($total_hutang, 0, ',', '.') }}" 
                color="red" 
                icon="wallet"
            />
        </div>

        @if(count($disputed_debts) > 0)
            <div class="mb-6 lg:mb-10">
                <x-card title="Pembayaran Disputed" icon="alert-triangle" class="border-red-100 bg-red-50/30">
                    <x-table :headers="['Tanggal', 'Petani', 'Barang', 'Nominal', 'Aksi']">
                        @foreach($disputed_debts as $debt)
                            <tr class="group hover:bg-red-50/50 transition-colors">
                                <td class="py-5 px-6 text-text/60 font-medium border-b border-red-100/50">{{ $debt->updated_at->format('d M Y') }}</td>
                                <td class="py-5 px-6 text-primary-dark font-black border-b border-red-100/50">{{ $debt->stokMasuk->petani->nama_petani }}</td>
                                <td class="py-5 px-6 text-text/70 border-b border-red-100/50">{{ $debt->stokMasuk->barang->nama_barang }}</td>
                                <td class="py-5 px-6 text-red-600 font-black border-b border-red-100/50">Rp {{ number_format($debt->total_tagihan, 0, ',', '.') }}</td>
                                <td class="py-5 px-6 border-b border-red-100/50">
                                    @php
                                        $phone = preg_replace('/[^0-9]/', '', $debt->stokMasuk->petani->no_wa ?? $debt->stokMasuk->petani->kontak);
                                        if (str_starts_with($phone, '0')) {
                                            $phone = '62' . substr($phone, 1);
                                        }
                                        $message = "Halo " . $debt->stokMasuk->petani->nama_petani . ", kami ingin mengonfirmasi terkait pembayaran yang di-dispute untuk barang " . $debt->stokMasuk->barang->nama_barang . " (Label: " . $debt->stokMasuk->no_label . ").";
                                    @endphp
                                    <a href="https://wa.me/{{ $phone }}?text={{ urlencode($message) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-xl text-xs font-black shadow-lg shadow-green-500/20 transition-all duration-300 hover:-translate-y-0.5">
                                        <i data-lucide="message-square" class="w-3.5 h-3.5"></i> Hubungi Petani
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                </x-card>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
            <x-card title="Stok Masuk Terbaru" icon="file-input">
                <x-table :headers="['Waktu', 'Data Transaksi', 'Label', 'Jumlah', 'Admin & Bukti']">
                    @forelse($aktivitas_terbaru as $aktivitas)
                        <tr class="group hover:bg-slate-50/50 transition-colors">
                            <td class="py-5 px-6 border-b border-primary/5">
                                <p class="text-primary-dark font-black text-sm">{{ \Carbon\Carbon::parse($aktivitas->tgl_masuk)->format('d M Y') }}</p>
                                <p class="text-[10px] text-text/40 font-bold">{{ $aktivitas->created_at->format('H:i') }} WIB</p>
                            </td>
                            <td class="py-5 px-6 border-b border-primary/5">
                                <p class="text-primary-dark font-black">{{ $aktivitas->petani->nama_petani }}</p>
                                <p class="text-[10px] text-text/40 uppercase font-bold tracking-tight">{{ $aktivitas->barang->nama_barang }}</p>
                            </td>
                            <td class="py-5 px-6 border-b border-primary/5">
                                <span class="px-3 py-1 bg-primary/10 text-primary rounded-lg text-xs font-black uppercase tracking-tight">{{ $aktivitas->no_label }}</span>
                            </td>
                            <td class="py-5 px-6 border-b border-primary/5">
                                <p class="text-primary font-black">+{{ $aktivitas->bobot_tersisa }} <span class="text-[10px] text-text/30">Kg</span></p>
                                @if($aktivitas->status_bayar == 'lunas')
                                    <span class="text-[10px] font-black uppercase text-secondary tracking-widest">Lunas</span>
                                @else
                                    <span class="text-[10px] font-black uppercase text-red-600 tracking-widest">Hutang</span>
                                @endif
                            </td>
                            <td class="py-5 px-6 border-b border-primary/5">
                                <div class="flex items-center gap-3">
                                    <div class="text-right">
                                        <p class="text-[10px] text-text/40 font-bold uppercase">Diterima Oleh</p>
                                        <p class="text-xs font-black text-primary-dark">{{ $aktivitas->admin->name ?? 'System' }}</p>
                                    </div>
                                    @if($aktivitas->foto_bukti)
                                        <button @click="openPreview('{{ asset('storage/' . $aktivitas->foto_bukti) }}')" class="w-8 h-8 lg:w-10 lg:h-10 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden group/img relative cursor-pointer">
                                            <img src="{{ asset('storage/' . $aktivitas->foto_bukti) }}" class="w-full h-full object-cover group-hover/img:scale-110 transition-transform">
                                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover/img:opacity-100 flex items-center justify-center transition-opacity">
                                                <i data-lucide="eye" class="w-4 h-4 text-white"></i>
                                            </div>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-text/30 font-bold italic">Belum ada aktivitas stok masuk.</td>
                        </tr>
                    @endforelse
                </x-table>
            </x-card>

            <x-card title="Riwayat Stok Keluar" icon="file-output">
                <x-table :headers="['Waktu', 'Barang', 'Jumlah', 'Admin & Bukti']">
                    @forelse($stok_keluar_terbaru as $keluar)
                        <tr class="group hover:bg-slate-50/50 transition-colors">
                            <td class="py-5 px-6 border-b border-primary/5">
                                <p class="text-primary-dark font-black text-sm">{{ \Carbon\Carbon::parse($keluar->tgl_keluar)->format('d M Y') }}</p>
                                <p class="text-[10px] text-text/40 font-bold">{{ $keluar->created_at->format('H:i') }} WIB</p>
                            </td>
                            <td class="py-5 px-6 border-b border-primary/5">
                                <p class="text-primary-dark font-black">{{ $keluar->barang->nama_barang }}</p>
                                <p class="text-[10px] text-text/40 italic">{{ $keluar->catatan ?? '-' }}</p>
                            </td>
                            <td class="py-5 px-6 border-b border-primary/5">
                                <p class="text-cta font-black">-{{ $keluar->bobot_keluar }} <span class="text-[10px] text-text/30">Kg</span></p>
                                <p class="text-[10px] text-text/40 font-bold uppercase">Label: {{ $keluar->stokMasuk->no_label }}</p>
                            </td>
                            <td class="py-5 px-6 border-b border-primary/5">
                                <div class="flex items-center gap-3">
                                    <div class="text-right">
                                        <p class="text-[10px] text-text/40 font-bold uppercase">Dikeluarkan Oleh</p>
                                        <p class="text-xs font-black text-primary-dark">{{ $keluar->admin->name ?? 'System' }}</p>
                                    </div>
                                    @if($keluar->foto_bukti)
                                        <button @click="openPreview('{{ asset('storage/' . $keluar->foto_bukti) }}')" class="w-8 h-8 lg:w-10 lg:h-10 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden group/img relative cursor-pointer">
                                            <img src="{{ asset('storage/' . $keluar->foto_bukti) }}" class="w-full h-full object-cover group-hover/img:scale-110 transition-transform">
                                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover/img:opacity-100 flex items-center justify-center transition-opacity">
                                                <i data-lucide="eye" class="w-4 h-4 text-white"></i>
                                            </div>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-text/30 font-bold italic">Belum ada riwayat stok keluar.</td>
                        </tr>
                    @endforelse
                </x-table>
            </x-card>
        </div>
    @elseif(Auth::user()->isPetani())
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 mb-6 lg:mb-10">
            <x-stat-card 
                title="Setoran Saya (Bulan Ini)" 
                value="{{ number_format($total_setoran_saya, 0, ',', '.') }}" 
                unit="Kg" 
                color="primary" 
                icon="file-input"
            />
            <x-stat-card 
                title="Sisa Tagihan Saya" 
                value="Rp {{ number_format($sisa_hutang_saya, 0, ',', '.') }}" 
                color="red" 
                icon="wallet"
            />
        </div>

        @if(count($waiting_confirmation) > 0)
            <div class="mb-6 lg:mb-10">
                <form action="{{ route('hutang.batch-approve') }}" method="POST">
                    @csrf
                    <x-card title="Menunggu Konfirmasi Pembayaran" icon="credit-card">
                        <x-slot name="header">
                            <div class="flex justify-between items-center w-full">
                                <h3 class="text-xl font-black text-primary-dark tracking-tight flex items-center gap-3">
                                    <div class="p-2 bg-primary/10 rounded-xl text-primary">
                                        <i data-lucide="credit-card" class="w-5 h-5"></i>
                                    </div>
                                    Konfirmasi Pembayaran
                                </h3>
                                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-secondary hover:bg-primary text-white rounded-xl font-black text-xs shadow-lg shadow-secondary/20 transition-all duration-300 hover:-translate-y-1">
                                    <i data-lucide="check-check" class="w-4 h-4"></i> Setujui Semua
                                </button>
                            </div>
                        </x-slot>
                        <x-table :headers="['', 'Tanggal', 'Barang', 'Nominal', 'Aksi']">
                            @foreach($waiting_confirmation as $debt)
                                <tr class="group hover:bg-slate-50/50 transition-colors">
                                    <td class="py-5 px-6 border-b border-primary/5">
                                        <input type="checkbox" name="hutang_ids[]" value="{{ $debt->id }}" class="w-5 h-5 rounded-lg border-primary/20 text-primary focus:ring-primary/20 transition-all cursor-pointer">
                                    </td>
                                    <td class="py-5 px-6 text-text/60 font-medium border-b border-primary/5">{{ $debt->updated_at->format('d M Y') }}</td>
                                    <td class="py-5 px-6 text-primary-dark font-black border-b border-primary/5">{{ $debt->stokMasuk->barang->nama_barang }}</td>
                                    <td class="py-5 px-6 text-secondary font-black border-b border-primary/5">Rp {{ number_format($debt->total_tagihan - $debt->sisa_tagihan, 0, ',', '.') }}</td>
                                    <td class="py-5 px-6 border-b border-primary/5 flex gap-2">
                                        <button type="button" onclick="event.preventDefault(); document.getElementById('approve-{{ $debt->id }}').submit();" class="px-3 py-1.5 bg-secondary/10 text-secondary hover:bg-secondary hover:text-white rounded-lg text-[10px] font-black uppercase tracking-widest transition-all">Setujui</button>
                                        <button type="button" onclick="event.preventDefault(); document.getElementById('dispute-{{ $debt->id }}').submit();" class="px-3 py-1.5 bg-red-100 text-red-600 hover:bg-red-600 hover:text-white rounded-lg text-[10px] font-black uppercase tracking-widest transition-all">Dispute</button>
                                    </td>
                                </tr>
                            @endforeach
                        </x-table>
                    </x-card>
                </form>

                @foreach($waiting_confirmation as $debt)
                    <form id="approve-{{ $debt->id }}" action="{{ route('hutang.approve', $debt->id) }}" method="POST" class="hidden">@csrf</form>
                    <form id="dispute-{{ $debt->id }}" action="{{ route('hutang.dispute', $debt->id) }}" method="POST" class="hidden">@csrf</form>
                @endforeach
            </div>
        @endif

        <x-card title="Riwayat Setoran Pribadi" icon="history">
            <x-table :headers="['Tanggal Setor', 'Jenis Palawija', 'Label', 'Jumlah Setoran', 'Status Pembayaran']">
                @forelse($aktivitas_terbaru as $aktivitas)
                    <tr class="group hover:bg-slate-50/50 transition-colors">
                        <td class="py-5 px-6 text-text/60 font-medium border-b border-primary/5">{{ \Carbon\Carbon::parse($aktivitas->tgl_masuk)->format('d M Y') }}</td>
                        <td class="py-5 px-6 text-primary-dark font-black border-b border-primary/5">{{ $aktivitas->barang->nama_barang }}</td>
                        <td class="py-5 px-6 border-b border-primary/5">
                            <span class="px-3 py-1 bg-primary/10 text-primary rounded-lg text-xs font-black uppercase tracking-tight">{{ $aktivitas->no_label }}</span>
                        </td>
                        <td class="py-5 px-6 text-primary font-black border-b border-primary/5">+{{ $aktivitas->bobot_tersisa }} <span class="text-[10px] text-text/30">Kg</span></td>
                        <td class="py-5 px-6 border-b border-primary/5">
                            @if($aktivitas->status_bayar == 'lunas')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-secondary/10 text-secondary rounded-full text-[10px] font-black uppercase tracking-widest">
                                    <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Lunas
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-100 text-red-600 rounded-full text-[10px] font-black uppercase tracking-widest">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> Hutang
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-text/30 font-bold italic">Belum ada riwayat setoran pribadi.</td>
                    </tr>
                @endforelse
            </x-table>
        </x-card>
    @endif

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
