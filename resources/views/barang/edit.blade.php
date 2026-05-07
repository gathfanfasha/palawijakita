@extends('layouts.app')

@section('title', 'Edit Barang - Sistem Palawija')
@section('header', 'Master Data Barang')

@section('content')
<div class="max-w-4xl">
    <div class="mb-8">
        <a href="{{ route('barang.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-primary/10 rounded-xl text-primary font-black text-[10px] uppercase tracking-widest hover:bg-primary hover:text-white transition-all duration-300 shadow-sm">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar
        </a>
    </div>

    <x-card title="Update Informasi Barang" icon="package">
        <form action="{{ route('barang.update', $barang) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <div class="space-y-2">
                <label for="nama_barang" class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Nama Jenis Barang <span class="text-red-500">*</span></label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                        <i data-lucide="type" class="w-5 h-5"></i>
                    </div>
                    <input type="text" name="nama_barang" id="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" 
                        class="w-full pl-14 pr-5 py-4 bg-background border border-primary/10 rounded-2xl text-lg font-black text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm @error('nama_barang') border-red-500 @enderror"
                        placeholder="Contoh: Jagung Pipil" required>
                </div>
                @error('nama_barang')
                    <p class="mt-1 text-[10px] text-red-500 font-black uppercase ml-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <div class="space-y-2">
                    <label for="masa_simpan_hari" class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Masa Simpan Standar <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                        </div>
                        <input type="number" name="masa_simpan_hari" id="masa_simpan_hari" value="{{ old('masa_simpan_hari', $barang->masa_simpan_hari) }}" 
                            class="w-full pl-14 pr-16 py-4 bg-background border border-primary/10 rounded-2xl text-lg font-black text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm @error('masa_simpan_hari') border-red-500 @enderror" required>
                        <span class="absolute right-5 top-1/2 -translate-y-1/2 text-text/20 font-black">Hari</span>
                    </div>
                    @error('masa_simpan_hari')
                        <p class="mt-1 text-[10px] text-red-500 font-black uppercase ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="alert_before_expiry" class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Alert Kadaluarsa (Alarm) <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                            <i data-lucide="bell" class="w-5 h-5"></i>
                        </div>
                        <input type="number" name="alert_before_expiry" id="alert_before_expiry" value="{{ old('alert_before_expiry', $barang->alert_before_expiry) }}" 
                            class="w-full pl-14 pr-16 py-4 bg-background border border-primary/10 rounded-2xl text-lg font-black text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm @error('alert_before_expiry') border-red-500 @enderror" required>
                        <span class="absolute right-5 top-1/2 -translate-y-1/2 text-text/20 font-black">Hari</span>
                    </div>
                    <p class="mt-2 text-[10px] text-text/40 font-bold italic leading-relaxed uppercase tracking-tight ml-1">Kirim notifikasi X hari sebelum expired.</p>
                    @error('alert_before_expiry')
                        <p class="mt-1 text-[10px] text-red-500 font-black uppercase ml-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="max_storage_days" class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Batas Maksimal Penyimpanan <span class="text-red-500">*</span></label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                        <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                    </div>
                    <input type="number" name="max_storage_days" id="max_storage_days" value="{{ old('max_storage_days', $barang->max_storage_days) }}" 
                        class="w-full pl-14 pr-16 py-4 bg-background border border-primary/10 rounded-2xl text-lg font-black text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm @error('max_storage_days') border-red-500 @enderror" required>
                    <span class="absolute right-5 top-1/2 -translate-y-1/2 text-text/20 font-black">Hari</span>
                </div>
                @error('max_storage_days')
                    <p class="mt-1 text-[10px] text-red-500 font-black uppercase ml-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-6 flex flex-col md:flex-row gap-4">
                <button type="submit" class="flex-[2] py-5 bg-primary hover:bg-primary-dark text-white font-black text-xs uppercase tracking-widest rounded-2xl shadow-xl shadow-primary/20 transition-all duration-300 hover:-translate-y-1 flex items-center justify-center gap-3">
                    <i data-lucide="save" class="w-5 h-5"></i> Simpan Perubahan Barang
                </button>
                <a href="{{ route('barang.index') }}" class="flex-1 py-5 bg-slate-50 hover:bg-red-50 text-text/40 hover:text-red-500 font-black text-xs uppercase tracking-widest rounded-2xl transition-all duration-300 flex items-center justify-center gap-2">
                    Batal
                </a>
            </div>
        </form>
    </x-card>
</div>
@endsection
