@extends('layouts.app')

@section('title', 'Data Petani - Sistem Palawija')
@section('header', 'Master Data Petani')

@section('content')
<div class="mb-6 lg:mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h2 class="text-2xl font-black text-primary-dark tracking-tight">Daftar Rekanan Petani</h2>
        <p class="text-text/50 text-sm font-medium">Kelola data petani dan informasi kontak untuk notifikasi.</p>
    </div>
    <a href="{{ route('petani.create') }}" class="px-6 py-3 bg-primary hover:bg-primary-dark text-white text-sm font-black rounded-2xl shadow-lg shadow-primary/20 transition-all duration-300 hover:-translate-y-1 active:scale-95 flex items-center gap-2">
        <i data-lucide="user-plus" class="w-5 h-5"></i> Tambah Petani Baru
    </a>
</div>

<x-card icon="users">
    <x-table :headers="['Nama Petani', 'Kontak (WA)', 'Alamat', 'Akses Akun', 'Aksi']">
        @forelse($petanis as $petani)
            <tr class="group hover:bg-slate-50/50 transition-colors">
                <td class="py-5 px-6 border-b border-primary/5">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 lg:h-10 lg:w-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary font-black">
                            {{ strtoupper(substr($petani->nama_petani, 0, 1)) }}
                        </div>
                        <span class="font-black text-primary-dark">{{ $petani->nama_petani }}</span>
                    </div>
                </td>
                <td class="py-5 px-6 border-b border-primary/5">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $petani->no_wa) }}" target="_blank" class="inline-flex items-center gap-2 text-primary font-bold hover:underline">
                        <i data-lucide="phone" class="w-3.5 h-3.5 text-secondary"></i>
                        {{ $petani->no_wa }}
                    </a>
                </td>
                <td class="py-5 px-6 border-b border-primary/5">
                    <div class="flex items-center gap-2 text-text/60 font-medium">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-text/30"></i>
                        <span class="max-w-[200px] truncate" title="{{ $petani->alamat }}">{{ $petani->alamat }}</span>
                    </div>
                </td>
                <td class="py-5 px-6 border-b border-primary/5">
                    @if($petani->user)
                        <div class="flex flex-col">
                            <span class="text-sm font-black text-primary">{{ $petani->user->email }}</span>
                        </div>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-50 text-red-500 rounded-full text-[10px] font-black uppercase tracking-widest">
                            <i data-lucide="user-minus" class="w-3 h-3"></i> Tanpa Akun
                        </span>
                    @endif
                </td>
                <td class="py-5 px-6 border-b border-primary/5">
                    <div class="flex items-center gap-2">
                        @if($petani->user)
                            <a href="{{ route('petani.confirm-reset', $petani->id) }}" class="p-2 bg-secondary/10 hover:bg-secondary text-secondary hover:text-white rounded-lg transition-all duration-300" title="Reset Password">
                                <i data-lucide="key-round" class="w-4 h-4"></i>
                            </a>
                        @endif

                        <a href="{{ route('petani.confirm-delete', $petani->id) }}" class="p-2 bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white rounded-lg transition-all duration-300" title="Hapus Petani">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </a>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="py-12 text-center">
                    <div class="flex flex-col items-center justify-center gap-3 opacity-20">
                        <i data-lucide="users" class="w-16 h-16"></i>
                        <p class="font-black uppercase tracking-widest text-xs">Belum ada data petani.</p>
                    </div>
                </td>
            </tr>
        @endforelse
    </x-table>
</x-card>
@endsection
