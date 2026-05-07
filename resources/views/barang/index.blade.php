@extends('layouts.app')

@section('title', 'Data Barang - Sistem Palawija')
@section('header', 'Master Data Barang')

@section('content')
<div class="mb-6 lg:mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h2 class="text-2xl font-black text-primary-dark tracking-tight">Daftar Komoditas</h2>
        <p class="text-text/50 text-sm font-medium">Kelola data palawija dan pengaturan masa simpan.</p>
    </div>
    <a href="{{ route('barang.create') }}" class="px-6 py-3 bg-primary hover:bg-primary-dark text-white text-sm font-black rounded-2xl shadow-lg shadow-primary/20 transition-all duration-300 hover:-translate-y-1 active:scale-95 flex items-center gap-2">
        <i data-lucide="plus-circle" class="w-5 h-5"></i> Tambah Barang Baru
    </a>
</div>

<x-card icon="package">
    <x-table :headers="['Nama Barang', 'Masa Simpan', 'Alert Expired', 'Max Simpan', 'Aksi']">
        @forelse($barangs as $barang)
            <tr class="group hover:bg-slate-50/50 transition-colors">
                <td class="py-5 px-6 border-b border-primary/5">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 lg:h-10 lg:w-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary font-black">
                            {{ strtoupper(substr($barang->nama_barang, 0, 1)) }}
                        </div>
                        <span class="font-black text-primary-dark">{{ $barang->nama_barang }}</span>
                    </div>
                </td>
                <td class="py-5 px-6 border-b border-primary/5">
                    <span class="text-text/70 font-bold">{{ $barang->masa_simpan_hari }}</span>
                    <span class="text-[10px] text-text/30 font-black uppercase ml-1">Hari</span>
                </td>
                <td class="py-5 px-6 border-b border-primary/5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-cta/10 text-cta rounded-lg text-[10px] font-black uppercase tracking-widest border border-cta/10">
                        <i data-lucide="bell" class="w-3 h-3"></i> {{ $barang->alert_before_expiry }} Hari Sebelum
                    </span>
                </td>
                <td class="py-5 px-6 border-b border-primary/5">
                    <span class="text-text/70 font-bold">{{ $barang->max_storage_days }}</span>
                    <span class="text-[10px] text-text/30 font-black uppercase ml-1">Hari</span>
                </td>
                <td class="py-5 px-6 border-b border-primary/5">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('barang.edit', $barang) }}" class="p-2.5 text-primary hover:bg-primary/10 rounded-xl transition-all duration-300" title="Edit">
                            <i data-lucide="edit-3" class="w-5 h-5"></i>
                        </a>
                        <form action="{{ route('barang.destroy', $barang) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2.5 text-red-500 hover:bg-red-50 rounded-xl transition-all duration-300" title="Hapus">
                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="py-12 text-center">
                    <div class="flex flex-col items-center justify-center gap-3 opacity-20">
                        <i data-lucide="package-search" class="w-16 h-16"></i>
                        <p class="font-black uppercase tracking-widest text-xs">Belum ada data barang.</p>
                    </div>
                </td>
            </tr>
        @endforelse
    </x-table>
</x-card>
@endsection
