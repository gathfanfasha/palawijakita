@extends('layouts.app')

@section('title', 'Stok Opname - Sistem Palawija')
@section('header', 'Audit & Opname Stok')

@section('content')
<div x-data="{ 
    confirmDeleteOpen: false,
    confirmRevertOpen: false,
    deleteUrl: '',
    revertUrl: '',
    targetLabel: '',
    targetItem: '',
    targetDetails: '',

    openDelete(url, label, item) {
        this.deleteUrl = url;
        this.targetLabel = label;
        this.targetItem = item;
        this.confirmDeleteOpen = true;
        setTimeout(() => lucide.createIcons(), 50);
    },

    openRevert(url, label, item, details) {
        this.revertUrl = url;
        this.targetLabel = label;
        this.targetItem = item;
        this.targetDetails = details;
        this.confirmRevertOpen = true;
        setTimeout(() => lucide.createIcons(), 50);
    }
}" 
x-init="$watch('confirmDeleteOpen', value => value ? document.body.classList.add('overflow-hidden') : document.body.classList.remove('overflow-hidden')); 
        $watch('confirmRevertOpen', value => value ? document.body.classList.add('overflow-hidden') : document.body.classList.remove('overflow-hidden'))"
class="space-y-12">
    
    <!-- Section 1: Active Stock for Adjustment -->
    <div class="space-y-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h2 class="text-2xl font-black text-primary-dark tracking-tight">Penyesuaian Stok Riil</h2>
                <p class="text-text/50 text-sm font-medium">Sesuaikan bobot riil barang di gudang jika terdapat selisih fisik.</p>
            </div>
            <form action="{{ route('opname.index') }}" method="GET" class="w-full md:w-auto">
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Label/Barang..." class="pl-10 pr-4 py-2.5 bg-white border border-primary/10 rounded-xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all w-full md:w-80 shadow-sm">
                </div>
            </form>
        </div>

        <x-card icon="scale">
            <x-table :headers="['No. Label', 'Barang', 'Petani', 'Tgl Masuk', 'Bobot Tersisa', 'Aksi']">
                @forelse($stokMasuks as $stok)
                    <tr class="group hover:bg-slate-50/50 transition-colors">
                        <td class="py-5 px-6 border-b border-primary/5">
                            <span class="px-3 py-1 bg-primary/10 text-primary rounded-lg text-xs font-black uppercase tracking-tight">{{ $stok->no_label }}</span>
                        </td>
                        <td class="py-5 px-6 border-b border-primary/5">
                            <span class="font-black text-primary-dark">{{ $stok->barang->nama_barang }}</span>
                        </td>
                        <td class="py-5 px-6 border-b border-primary/5">
                            <span class="text-text/60 font-medium">{{ $stok->petani->nama_petani }}</span>
                        </td>
                        <td class="py-5 px-6 border-b border-primary/5">
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-text/40 italic">{{ $stok->tgl_masuk->format('d/m/Y') }}</span>
                                <span class="text-[10px] font-black text-primary/30 italic">{{ $stok->tgl_masuk->format('H:i') }}</span>
                            </div>
                        </td>
                        <td class="py-5 px-6 border-b border-primary/5">
                            <span class="font-black text-primary">{{ number_format($stok->bobot_tersisa, 2) }}</span>
                            <span class="text-[10px] text-text/30 font-black uppercase ml-1">Kg</span>
                        </td>
                        <td class="py-5 px-6 border-b border-primary/5">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('opname.edit', $stok) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-cta text-white text-[10px] font-black uppercase tracking-widest rounded-xl shadow-lg shadow-cta/20 hover:bg-primary transition-all duration-300 hover:-translate-y-0.5 active:scale-95">
                                    <i data-lucide="settings-2" class="w-3.5 h-3.5"></i> Adjust
                                </a>
                                
                                <button @click="openDelete('{{ route('opname.destroy', $stok->id) }}', '{{ $stok->no_label }}', '{{ $stok->barang->nama_barang }}')" class="p-2 bg-red-500/10 text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition-all duration-300" title="Hapus Stok">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center gap-3 opacity-20">
                                <i data-lucide="scale-3d" class="w-16 h-16"></i>
                                <p class="font-black uppercase tracking-widest text-xs">Tidak ada stok tersedia untuk opname.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </x-table>
            @if($stokMasuks->hasPages())
                <div class="px-8 py-6 border-t border-primary/5">
                    {{ $stokMasuks->links() }}
                </div>
            @endif
        </x-card>
    </div>

    <!-- Section 2: Recent Adjustments History -->
    <div class="space-y-6">
        <div>
            <h2 class="text-xl font-black text-primary-dark tracking-tight">Riwayat Penyesuaian Terakhir</h2>
            <p class="text-text/50 text-sm font-medium">Daftar perubahan stok yang baru saja dilakukan oleh admin.</p>
        </div>

        <x-card icon="history">
            <x-table :headers="['Waktu', 'Label', 'Barang', 'Lama', 'Baru', 'Selisih', 'Admin', 'Aksi']">
                @forelse($adjustments as $adj)
                    <tr class="group hover:bg-slate-50/50 transition-colors">
                        <td class="py-4 px-6 border-b border-primary/5">
                            <span class="text-[10px] font-bold text-text/40 italic">{{ $adj->created_at->format('d/m/Y H:i') }}</span>
                        </td>
                        <td class="py-4 px-6 border-b border-primary/5">
                            <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded text-[10px] font-black uppercase">#{{ $adj->stokMasuk->no_label }}</span>
                        </td>
                        <td class="py-4 px-6 border-b border-primary/5">
                            <p class="text-xs font-black text-primary-dark truncate max-w-[120px]">{{ $adj->stokMasuk->barang->nama_barang }}</p>
                        </td>
                        <td class="py-4 px-6 border-b border-primary/5 text-xs font-bold text-text/40">{{ number_format($adj->old_weight, 2) }}</td>
                        <td class="py-4 px-6 border-b border-primary/5 text-xs font-black text-primary-dark">{{ number_format($adj->new_weight, 2) }}</td>
                        <td class="py-4 px-6 border-b border-primary/5">
                            @php $diff = $adj->new_weight - $adj->old_weight; @endphp
                            <span class="text-[10px] font-black {{ $diff < 0 ? 'text-red-500' : 'text-secondary' }}">
                                {{ $diff > 0 ? '+' : '' }}{{ number_format($diff, 2) }} Kg
                            </span>
                        </td>
                        <td class="py-4 px-6 border-b border-primary/5 text-[10px] font-bold text-text/40 uppercase">{{ $adj->admin->name }}</td>
                        <td class="py-4 px-6 border-b border-primary/5">
                            <button @click="openRevert('{{ route('opname.revert', $adj->id) }}', '{{ $adj->stokMasuk->no_label }}', '{{ $adj->stokMasuk->barang->nama_barang }}', 'Kembalikan dari {{ number_format($adj->new_weight, 2) }} Kg ke {{ number_format($adj->old_weight, 2) }} Kg')" class="p-1.5 bg-amber-500/10 text-amber-600 rounded-lg hover:bg-amber-500 hover:text-white transition-all duration-300 inline-block" title="Revert / Batalkan">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-text/20 font-bold uppercase tracking-widest text-[10px]">
                            Belum ada riwayat penyesuaian.
                        </td>
                    </tr>
                @endforelse
            </x-table>
        </x-card>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div 
        x-show="confirmDeleteOpen" 
        class="fixed inset-0 z-[100] overflow-y-auto" 
        style="display: none;" 
        x-cloak
    >
        <!-- Backdrop -->
        <div 
            class="fixed inset-0 bg-primary-dark/95 backdrop-blur-md transition-opacity" 
            @click="confirmDeleteOpen = false"
        ></div>

        <!-- Modal Content Container -->
        <div class="flex min-h-full items-center justify-center p-4 md:p-6">
            <div @click.away="confirmDeleteOpen = false" class="bg-white rounded-[48px] shadow-2xl w-full max-w-4xl overflow-hidden relative flex flex-col md:flex-row animate-in zoom-in duration-300">
                <div class="md:w-1/3 bg-red-500 p-12 text-white flex flex-col justify-between shrink-0 relative overflow-hidden">
                    <div class="absolute inset-0 opacity-10 pointer-events-none">
                        <i data-lucide="trash-2" class="absolute -bottom-10 -right-10 w-64 h-64"></i>
                    </div>
                    <div class="relative z-10">
                        <div class="p-4 bg-white/10 rounded-2xl w-fit mb-8 border border-white/10">
                            <i data-lucide="alert-triangle" class="w-8 h-8 text-white"></i>
                        </div>
                        <p class="text-[10px] font-black uppercase tracking-[0.3em] mb-2 opacity-60">Konfirmasi Hapus</p>
                        <h3 class="text-3xl font-black tracking-tighter leading-tight" x-text="'Label #' + targetLabel"></h3>
                        <p class="mt-4 text-sm font-bold opacity-60" x-text="targetItem"></p>
                    </div>
                </div>
                <div class="flex-1 p-12 relative bg-white">
                    <button @click="confirmDeleteOpen = false" class="absolute top-8 right-8 p-3 text-text/20 hover:text-red-500 hover:bg-red-50 rounded-2xl transition-all">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                    <div class="space-y-8">
                        <div>
                            <h4 class="text-2xl font-black text-primary-dark tracking-tight">Hapus Data Stok Permanen?</h4>
                            <p class="text-text/40 text-sm font-medium mt-1">Tindakan ini tidak dapat dibatalkan dan akan menghapus seluruh riwayat audit stok ini.</p>
                        </div>
                        <div class="flex flex-col md:flex-row gap-4 pt-8 border-t border-slate-100">
                            <form :action="deleteUrl" method="POST" class="flex-[2]">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full py-5 bg-red-500 hover:bg-red-600 text-white font-black text-xs uppercase tracking-widest rounded-2xl shadow-xl shadow-red-500/20 transition-all hover:-translate-y-1">
                                    Ya, Hapus Permanen
                                </button>
                            </form>
                            <button type="button" @click="confirmDeleteOpen = false" class="flex-1 py-5 bg-slate-50 hover:bg-slate-100 text-text/40 font-black text-xs uppercase tracking-widest rounded-2xl transition-all">
                                Batal
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Revert -->
    <div 
        x-show="confirmRevertOpen" 
        class="fixed inset-0 z-[100] overflow-y-auto" 
        style="display: none;" 
        x-cloak
    >
        <!-- Backdrop -->
        <div 
            class="fixed inset-0 bg-primary-dark/95 backdrop-blur-md transition-opacity" 
            @click="confirmRevertOpen = false"
        ></div>

        <!-- Modal Content Container -->
        <div class="flex min-h-full items-center justify-center p-4 md:p-6">
            <div @click.away="confirmRevertOpen = false" class="bg-white rounded-[48px] shadow-2xl w-full max-w-4xl overflow-hidden relative flex flex-col md:flex-row animate-in zoom-in duration-300">
                <div class="md:w-1/3 bg-amber-500 p-12 text-white flex flex-col justify-between shrink-0 relative overflow-hidden">
                    <div class="absolute inset-0 opacity-10 pointer-events-none">
                        <i data-lucide="rotate-ccw" class="absolute -bottom-10 -right-10 w-64 h-64"></i>
                    </div>
                    <div class="relative z-10">
                        <div class="p-4 bg-white/10 rounded-2xl w-fit mb-8 border border-white/10">
                            <i data-lucide="help-circle" class="w-8 h-8 text-white"></i>
                        </div>
                        <p class="text-[10px] font-black uppercase tracking-[0.3em] mb-2 opacity-60">Konfirmasi Pembatalan</p>
                        <h3 class="text-3xl font-black tracking-tighter leading-tight" x-text="'Label #' + targetLabel"></h3>
                    </div>
                </div>
                <div class="flex-1 p-12 relative bg-white">
                    <button @click="confirmRevertOpen = false" class="absolute top-8 right-8 p-3 text-text/20 hover:text-amber-500 hover:bg-amber-50 rounded-2xl transition-all">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                    <div class="space-y-8">
                        <div>
                            <h4 class="text-2xl font-black text-primary-dark tracking-tight">Batalkan Penyesuaian Stok?</h4>
                            <p class="text-text/60 text-sm font-bold mt-2" x-text="targetDetails"></p>
                        </div>
                        <div class="flex flex-col md:flex-row gap-4 pt-8 border-t border-slate-100">
                            <form :action="revertUrl" method="POST" class="flex-[2]">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full py-5 bg-amber-500 hover:bg-amber-600 text-white font-black text-xs uppercase tracking-widest rounded-2xl shadow-xl shadow-amber-500/20 transition-all hover:-translate-y-1">
                                    Ya, Kembalikan Berat
                                </button>
                            </form>
                            <button type="button" @click="confirmRevertOpen = false" class="flex-1 py-5 bg-slate-50 hover:bg-slate-100 text-text/40 font-black text-xs uppercase tracking-widest rounded-2xl transition-all">
                                Batal
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
