@extends('layouts.app')

@section('title', 'Profil Saya - Sistem Palawija')
@section('header', 'Profil Saya')

@section('content')
<div class="max-w-4xl">
    <x-card title="Pengaturan Informasi Profil" icon="user">
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <div class="space-y-2 flex flex-col">
                    <label for="name" class="text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                            <i data-lucide="user" class="w-5 h-5"></i>
                        </div>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" 
                            class="w-full pl-12 pr-4 py-3 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all" 
                            required>
                    </div>
                    @error('name') <p class="text-[10px] text-red-500 font-bold mt-1 ml-1 uppercase">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2 flex flex-col">
                    <label for="email" class="text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Alamat Email <span class="text-red-500">*</span></label>
                    <div class="relative group text-text/30">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none group-focus-within:text-primary transition-colors">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </div>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" 
                            class="w-full pl-12 pr-4 py-3 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all" 
                            required>
                    </div>
                    @error('email') <p class="text-[10px] text-red-500 font-bold mt-1 ml-1 uppercase">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2 flex flex-col">
                <label for="no_wa" class="text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Nomor WhatsApp</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-primary font-black text-sm">
                        +62
                    </div>
                    <input type="text" name="no_wa" id="no_wa" value="{{ old('no_wa', str_replace('+62', '', $user->no_wa)) }}" 
                        class="w-full pl-14 pr-4 py-3 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all" 
                        placeholder="81234567890">
                </div>
                <div class="flex items-center gap-2 mt-1 ml-1">
                    <i data-lucide="info" class="w-3.5 h-3.5 text-primary/40"></i>
                    <p class="text-[10px] text-text/40 font-bold italic uppercase tracking-tight">Digunakan untuk notifikasi sistem dan koordinasi.</p>
                </div>
                @error('no_wa') <p class="text-[10px] text-red-500 font-bold mt-1 ml-1 uppercase">{{ $message }}</p> @enderror
            </div>

            <div class="relative py-4">
                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                    <div class="w-full border-t border-primary/5"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="bg-white px-4 text-[10px] font-black text-text/30 uppercase tracking-[0.3em]">Keamanan</span>
                </div>
            </div>

            <div class="bg-primary/5 p-5 rounded-2xl border border-primary/10 flex items-start gap-4">
                <div class="p-2 bg-white rounded-xl text-primary shadow-sm">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-xs font-black text-primary-dark uppercase tracking-tight">Update Password</p>
                    <p class="text-[10px] text-primary/60 font-bold">Kosongkan kolom di bawah jika Anda tidak ingin mengganti password saat ini.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <div class="space-y-2 flex flex-col">
                    <label for="password" class="text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Password Baru</label>
                    <div class="relative group text-text/30">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none group-focus-within:text-primary transition-colors">
                            <i data-lucide="lock" class="w-5 h-5"></i>
                        </div>
                        <input type="password" name="password" id="password" 
                            class="w-full pl-12 pr-4 py-3 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all">
                    </div>
                    @error('password') <p class="text-[10px] text-red-500 font-bold mt-1 ml-1 uppercase">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2 flex flex-col">
                    <label for="password_confirmation" class="text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Konfirmasi Password Baru</label>
                    <div class="relative group text-text/30">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none group-focus-within:text-primary transition-colors">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                        </div>
                        <input type="password" name="password_confirmation" id="password_confirmation" 
                            class="w-full pl-12 pr-4 py-3 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all">
                    </div>
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full md:w-auto px-12 py-4 bg-primary hover:bg-primary-dark text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-primary/20 transition-all duration-300 hover:-translate-y-1 flex items-center justify-center gap-3">
                    <i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </x-card>
</div>
@endsection
