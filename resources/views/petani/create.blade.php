@extends('layouts.app')

@section('title', 'Tambah Petani - Sistem Palawija')
@section('header', 'Master Data Petani')

@section('content')
<div class="max-w-4xl">
    <div class="mb-8">
        <a href="{{ route('petani.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-primary/10 rounded-xl text-primary font-black text-[10px] uppercase tracking-widest hover:bg-primary hover:text-white transition-all duration-300 shadow-sm">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar
        </a>
    </div>

    <x-card title="Pendaftaran Petani Baru" icon="user-plus">
        <form action="{{ route('petani.store') }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="relative py-2">
                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                    <div class="w-full border-t border-primary/5"></div>
                </div>
                <div class="relative flex justify-start">
                    <span class="bg-white pr-4 text-[10px] font-black text-primary uppercase tracking-[0.3em]">Bagian 1: Informasi Profil</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Nama Lengkap Petani <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                            <i data-lucide="user" class="w-5 h-5"></i>
                        </div>
                        <input type="text" name="nama_petani" value="{{ old('nama_petani') }}" 
                            class="w-full pl-14 pr-5 py-4 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm" required>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                        </div>
                        <input type="text" name="kontak" value="{{ old('kontak') }}" 
                            class="w-full pl-14 pr-5 py-4 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm" placeholder="0812..." required>
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Alamat Tinggal <span class="text-red-500">*</span></label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                        <i data-lucide="map-pin" class="w-5 h-5"></i>
                    </div>
                    <input type="text" name="alamat" value="{{ old('alamat') }}" 
                        class="w-full pl-14 pr-5 py-4 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm" required>
                </div>
            </div>

            <div class="relative py-2 mt-4">
                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                    <div class="w-full border-t border-primary/5"></div>
                </div>
                <div class="relative flex justify-start">
                    <span class="bg-white pr-4 text-[10px] font-black text-primary uppercase tracking-[0.3em]">Bagian 2: Akses Keamanan</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Alamat Email (User ID) <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" 
                            class="w-full pl-14 pr-5 py-4 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm" placeholder="petani@email.com" required>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Password Login <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                            <i data-lucide="lock" class="w-5 h-5"></i>
                        </div>
                        <input type="password" name="password" 
                            class="w-full pl-14 pr-5 py-4 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm" placeholder="Minimal 6 karakter" required>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-primary/5 flex flex-col md:flex-row gap-4">
                <button type="submit" class="flex-[2] py-5 bg-primary hover:bg-primary-dark text-white font-black text-xs uppercase tracking-widest rounded-2xl shadow-xl shadow-primary/20 transition-all duration-300 hover:-translate-y-1 flex items-center justify-center gap-3">
                    <i data-lucide="user-plus" class="w-5 h-5"></i> Simpan & Buat Akun Petani
                </button>
                <a href="{{ route('petani.index') }}" class="flex-1 py-5 bg-slate-50 hover:bg-red-50 text-text/40 hover:text-red-500 font-black text-xs uppercase tracking-widest rounded-2xl transition-all duration-300 flex items-center justify-center gap-2">
                    Batal
                </a>
            </div>
        </form>
    </x-card>
</div>
@endsection
