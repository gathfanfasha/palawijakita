@extends('layouts.app')

@section('title', 'Pengaturan Sistem - Sistem Palawija')
@section('header', 'Konfigurasi Sistem')

@section('content')
<div class="space-y-10">
    <div class="max-w-5xl">
        <div class="mb-6 lg:mb-10">
            <h2 class="text-2xl font-black text-primary-dark tracking-tight">Alarm & Threshold Stok</h2>
            <p class="text-text/50 text-sm font-medium">Atur batas waktu penyimpanan untuk notifikasi otomatis via WhatsApp.</p>
        </div>

        <x-card icon="settings">
            <form action="{{ route('settings.update') }}" method="POST" class="space-y-8">
                @csrf
                
                @if(auth()->user()->isSuperAdmin())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-8 border-b border-primary/5">
                    <div class="flex flex-col gap-1.5">
                        <label class="font-black text-primary-dark text-xs uppercase tracking-widest">Fonnte Token (API Key)</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                                <i data-lucide="key" class="w-4 h-4"></i>
                            </div>
                            <input type="text" name="fonnte_token" value="{{ $fonnte_token }}" 
                                class="w-full bg-slate-50/50 border border-primary/10 rounded-2xl py-4 pl-12 pr-4 font-bold text-sm text-primary-dark focus:outline-none focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all"
                                placeholder="Masukkan Token Fonnte..." required>
                        </div>
                        <p class="text-[10px] text-text/30 font-bold italic mt-1">Dapatkan token di dashboard fonnte.com</p>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="font-black text-primary-dark text-xs uppercase tracking-widest">Fallback Nomor WA Admin</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                                <i data-lucide="phone" class="w-4 h-4"></i>
                            </div>
                            <input type="text" name="admin_wa_number" value="{{ $admin_wa_number }}" 
                                class="w-full bg-slate-50/50 border border-primary/10 rounded-2xl py-4 pl-12 pr-4 font-bold text-sm text-primary-dark focus:outline-none focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all"
                                placeholder="Contoh: 628123456789" required>
                        </div>
                        <p class="text-[10px] text-text/30 font-bold italic mt-1">Digunakan jika tidak ada nomor di profil admin</p>
                    </div>
                </div>
                @endif

                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left border-separate border-spacing-0">
                        <thead>
                            <tr>
                                <th class="pb-5 px-6 font-black text-xs uppercase tracking-widest text-text/40 border-b border-primary/5">Komoditas</th>
                                <th class="pb-5 px-6 font-black text-xs uppercase tracking-widest text-text/40 border-b border-primary/5 text-center">Batas Maks. Simpan</th>
                                <th class="pb-5 px-6 font-black text-xs uppercase tracking-widest text-text/40 border-b border-primary/5 text-center">Alarm Sebelum (H-n)</th>
                                <th class="pb-5 px-6 font-black text-xs uppercase tracking-widest text-text/40 border-b border-primary/5">Informasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-primary/5">
                            @foreach($barangs as $barang)
                                <tr class="group hover:bg-slate-50/50 transition-colors">
                                    <td class="py-6 px-6">
                                        <div class="flex items-center gap-4">
                                            <div class="h-8 w-8 lg:h-10 lg:w-10 lg:h-12 lg:w-12 bg-primary/10 rounded-2xl flex items-center justify-center text-primary font-black shadow-inner">
                                                {{ strtoupper(substr($barang->nama_barang, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-black text-primary-dark leading-tight">{{ $barang->nama_barang }}</p>
                                                <p class="text-[10px] text-text/30 font-bold uppercase tracking-widest mt-1">ID: #{{ str_pad($barang->id, 3, '0', STR_PAD_LEFT) }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-6 px-6">
                                        <div class="flex items-center justify-center gap-3 bg-slate-50/50 p-2 rounded-2xl border border-primary/5 group-hover:bg-white transition-colors">
                                            <input type="number" name="thresholds[{{ $barang->id }}][max_storage_days]" 
                                                value="{{ $barang->max_storage_days }}" 
                                                class="w-20 bg-transparent text-center font-black text-primary focus:outline-none text-lg"
                                                min="1" required>
                                            <span class="text-[10px] font-black text-text/30 uppercase tracking-widest pr-2">Hari</span>
                                        </div>
                                    </td>
                                    <td class="py-6 px-6">
                                        <div class="flex items-center justify-center gap-3 bg-cta/5 p-2 rounded-2xl border border-cta/10 group-hover:bg-white transition-colors">
                                            <input type="number" name="thresholds[{{ $barang->id }}][alert_before_expiry]" 
                                                value="{{ $barang->alert_before_expiry }}" 
                                                class="w-20 bg-transparent text-center font-black text-cta focus:outline-none text-lg"
                                                min="0" required>
                                            <span class="text-[10px] font-black text-cta/40 uppercase tracking-widest pr-2">Hari</span>
                                        </div>
                                    </td>
                                    <td class="py-6 px-6">
                                        <div class="flex items-center gap-2 text-text/30 font-bold italic text-xs">
                                            <i data-lucide="info" class="w-3.5 h-3.5"></i>
                                            <span>Sistem Otomatis</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pt-10 border-t border-primary/5 flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="flex items-center gap-4 group">
                        <div class="p-3 bg-cta/10 rounded-2xl group-hover:bg-cta group-hover:text-white transition-all duration-500">
                            <i data-lucide="bell-ring" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h5 class="font-black text-primary-dark text-sm">Tes Notifikasi Sistem</h5>
                            <p class="text-[10px] text-text/40 font-bold uppercase tracking-widest mt-0.5">Kirim alarm stok & hutang manual</p>
                        </div>
                        <a href="{{ route('wa.alert') }}" class="ml-2 px-6 py-2.5 bg-white border-2 border-cta/20 text-cta rounded-xl font-black uppercase tracking-widest text-[10px] hover:bg-cta hover:text-white hover:border-cta transition-all duration-300 active:scale-95 shadow-sm">
                            Jalankan Sekarang
                        </a>
                    </div>
                    
                    <button type="submit" class="w-full md:w-auto px-10 py-4 bg-primary text-white rounded-[20px] font-black uppercase tracking-widest text-xs shadow-2xl shadow-primary/30 hover:bg-primary-dark hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3 active:scale-95">
                        <i data-lucide="save" class="w-4 h-4"></i> Simpan Konfigurasi
                    </button>
                </div>
            </form>
        </x-card>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 mt-6 lg:mt-10">
            <div class="bg-white p-6 lg:p-8 rounded-[32px] border border-cta/10 shadow-sm relative overflow-hidden group">
                <div class="absolute -top-4 -right-4 p-6 lg:p-8 opacity-5 group-hover:rotate-12 transition-transform duration-700">
                    <i data-lucide="lightbulb" class="w-24 h-24 text-cta"></i>
                </div>
                <h4 class="text-cta font-black tracking-tight text-lg flex items-center gap-3 mb-4">
                    <div class="p-2 bg-cta/10 rounded-xl">
                        <i data-lucide="lightbulb" class="w-5 h-5"></i>
                    </div>
                    Panduan Threshold
                </h4>
                <p class="text-text/60 text-sm font-medium leading-relaxed">
                    <strong class="text-cta">Batas Maks. Simpan</strong> adalah durasi ideal komoditas berada di gudang sebelum kualitas menurun. <br><br>
                    <strong class="text-cta">Alarm Sebelum</strong> memicu pengiriman pesan WhatsApp kepada tim pengawas sebelum batas simpan tercapai.
                </p>
            </div>
            
            <div class="bg-white p-6 lg:p-8 rounded-[32px] border border-primary/10 shadow-sm relative overflow-hidden group">
                <div class="absolute -top-4 -right-4 p-6 lg:p-8 opacity-5 group-hover:rotate-12 transition-transform duration-700">
                    <i data-lucide="bot" class="w-24 h-24 text-primary"></i>
                </div>
                <h4 class="text-primary font-black tracking-tight text-lg flex items-center gap-3 mb-4">
                    <div class="p-2 bg-primary/10 rounded-xl">
                        <i data-lucide="bot" class="w-5 h-5"></i>
                    </div>
                    Otomasi WhatsApp
                </h4>
                <p class="text-text/60 text-sm font-medium leading-relaxed">
                    Sistem akan memindai stok setiap jam. Notifikasi akan dikirimkan ke nomor yang terdaftar di <strong class="text-primary font-black">Profil Saya</strong>. Pastikan integrasi bot dalam keadaan aktif.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
