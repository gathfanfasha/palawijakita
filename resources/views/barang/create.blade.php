@extends('layouts.app')

@section('title', 'Tambah Barang Baru - Sistem Palawija')
@section('header', 'Data Master Barang')

@section('content')
<div class="max-w-4xl">
    <div class="mb-8">
        <a href="{{ route('barang.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-primary/10 rounded-xl text-primary font-black text-[10px] uppercase tracking-widest hover:bg-primary hover:text-white transition-all duration-300 shadow-sm">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar
        </a>
    </div>

    <x-card title="Pendaftaran Barang Baru" icon="package-plus">
        <form action="{{ route('barang.store') }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="space-y-2">
                <label class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Nama Master Barang <span class="text-red-500">*</span></label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                        <i data-lucide="package" class="w-5 h-5"></i>
                    </div>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" 
                        class="w-full pl-14 pr-5 py-4 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm" placeholder="Contoh: Jagung Hibrida, Kedelai Super" required>
                </div>
                @error('nama_barang') <p class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Masa Simpan (Hari) <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                            <i data-lucide="calendar-range" class="w-5 h-5"></i>
                        </div>
                        <input type="number" name="masa_simpan_hari" value="{{ old('masa_simpan_hari', 30) }}" 
                            class="w-full pl-14 pr-16 py-4 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm" required>
                        <div class="absolute inset-y-0 right-0 pr-5 flex items-center pointer-events-none text-text/30 font-bold text-xs">
                            HARI
                        </div>
                    </div>
                    <p class="text-[10px] text-text/40 font-bold italic ml-1">* Digunakan untuk estimasi tanggal kadaluarsa otomatis.</p>
                    @error('masa_simpan_hari') <p class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Peringatan Kadaluarsa <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                            <i data-lucide="bell-ring" class="w-5 h-5"></i>
                        </div>
                        <input type="number" name="alert_before_expiry" value="{{ old('alert_before_expiry', 7) }}" 
                            class="w-full pl-14 pr-16 py-4 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm" required>
                        <div class="absolute inset-y-0 right-0 pr-5 flex items-center pointer-events-none text-text/30 font-bold text-xs">
                            HARI
                        </div>
                    </div>
                    <p class="text-[10px] text-text/40 font-bold italic ml-1">* Alarm muncul X hari sebelum kadaluarsa.</p>
                    @error('alert_before_expiry') <p class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Batas Maksimal Penyimpanan <span class="text-red-500">*</span></label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                        <i data-lucide="timer" class="w-5 h-5"></i>
                    </div>
                    <input type="number" name="max_storage_days" value="{{ old('max_storage_days', 30) }}" 
                        class="w-full pl-14 pr-16 py-4 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm" required>
                    <div class="absolute inset-y-0 right-0 pr-5 flex items-center pointer-events-none text-text/30 font-bold text-xs">
                        HARI
                    </div>
                </div>
                <p class="text-[10px] text-text/40 font-bold italic ml-1">* Batas waktu maksimal barang boleh berada di gudang.</p>
                @error('max_storage_days') <p class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-8 border-t border-primary/5 flex flex-col md:flex-row gap-4">
                <button type="submit" class="flex-[2] py-5 bg-primary hover:bg-primary-dark text-white font-black text-xs uppercase tracking-widest rounded-2xl shadow-xl shadow-primary/20 transition-all duration-300 hover:-translate-y-1 flex items-center justify-center gap-3">
                    <i data-lucide="package-check" class="w-5 h-5"></i> Simpan Data Barang
                </button>
                <a href="{{ route('barang.index') }}" class="flex-1 py-5 bg-slate-50 hover:bg-red-50 text-text/40 hover:text-red-500 font-black text-xs uppercase tracking-widest rounded-2xl transition-all duration-300 flex items-center justify-center gap-2">
                    Batal
                </a>
            </div>
        </form>
    </x-card>
</div>
@endsection
