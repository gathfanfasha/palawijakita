@extends('layouts.app')

@section('title', 'Adjust Stok - Sistem Palawija')
@section('header', 'Stok Opname')

@section('content')
<div class="max-w-4xl">
    <div class="mb-8">
        <a href="{{ route('opname.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-primary/10 rounded-xl text-primary font-black text-[10px] uppercase tracking-widest hover:bg-primary hover:text-white transition-all duration-300 shadow-sm">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar
        </a>
    </div>

    <x-card title="Penyesuaian Bobot Stok" icon="scale">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 mb-6 lg:mb-10 p-6 lg:p-8 bg-background border border-primary/5 rounded-[32px] relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-6 lg:p-8 opacity-5 group-hover:rotate-12 transition-transform duration-500">
                <i data-lucide="package" class="w-32 h-32 text-primary"></i>
            </div>
            
            <div class="relative z-10">
                <p class="text-[10px] text-text/40 uppercase font-black tracking-widest mb-1">Label ID</p>
                <p class="text-4xl font-black text-primary">{{ $stokMasuk->no_label }}</p>
            </div>
            
            <div class="grid grid-cols-2 gap-4 relative z-10">
                <div>
                    <p class="text-[10px] text-text/40 uppercase font-black mb-1">Barang</p>
                    <p class="text-lg font-black text-primary-dark tracking-tight">{{ $stokMasuk->barang->nama_barang }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-text/40 uppercase font-black mb-1">Petani</p>
                    <p class="text-lg font-black text-primary-dark tracking-tight">{{ $stokMasuk->petani->nama_petani }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('opname.update', $stokMasuk) }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Bobot Saat Ini (Sistem)</label>
                    <div class="relative">
                        <input type="text" value="{{ number_format($stokMasuk->bobot_tersisa, 2) }}" readonly 
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-lg font-black text-text/30 cursor-not-allowed outline-none shadow-inner">
                        <span class="absolute right-5 top-1/2 -translate-y-1/2 text-text/20 font-black">Kg</span>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="new_weight" class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Bobot Baru (Hasil Timbang Riil)</label>
                    <div class="relative group">
                        <input type="number" step="0.01" name="new_weight" id="new_weight" value="{{ old('new_weight', $stokMasuk->bobot_tersisa) }}" required 
                            class="w-full px-5 py-4 bg-background border border-primary/10 rounded-2xl text-lg font-black text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm @error('new_weight') border-red-500 @enderror" placeholder="0.00">
                        <span class="absolute right-5 top-1/2 -translate-y-1/2 text-primary/40 font-black group-focus-within:text-primary transition-colors">Kg</span>
                    </div>
                    @error('new_weight')
                        <p class="mt-1 text-[10px] text-red-500 font-black uppercase ml-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <div class="space-y-2">
                    <label for="tgl_masuk" class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Waktu Masuk / Batch <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                            <i data-lucide="calendar-clock" class="w-5 h-5"></i>
                        </div>
                        <input type="datetime-local" name="tgl_masuk" id="tgl_masuk" value="{{ old('tgl_masuk', $stokMasuk->tgl_masuk->format('Y-m-d\TH:i')) }}" required 
                            class="w-full pl-14 pr-5 py-4 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm @error('tgl_masuk') border-red-500 @enderror">
                    </div>
                    @error('tgl_masuk')
                        <p class="mt-1 text-[10px] text-red-500 font-black uppercase ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="tanggal_kadaluarsa" class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Tanggal Kadaluarsa</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text/30 group-focus-within:text-cta transition-colors">
                            <i data-lucide="calendar-x" class="w-5 h-5"></i>
                        </div>
                        <input type="date" name="tanggal_kadaluarsa" id="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa', $stokMasuk->tanggal_kadaluarsa ? $stokMasuk->tanggal_kadaluarsa->format('Y-m-d') : '') }}" 
                            class="w-full pl-14 pr-5 py-4 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-cta focus:ring-4 focus:ring-cta/10 transition-all shadow-sm @error('tanggal_kadaluarsa') border-red-500 @enderror">
                    </div>
                    @error('tanggal_kadaluarsa')
                        <p class="mt-1 text-[10px] text-red-500 font-black uppercase ml-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="note" class="block text-[10px] font-black text-text/40 uppercase tracking-widest ml-1">Alasan Penyesuaian</label>
                <div class="relative group">
                    <textarea name="note" id="note" rows="4" 
                        class="w-full px-5 py-4 bg-background border border-primary/10 rounded-2xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm @error('note') border-red-500 @enderror" 
                        placeholder="Contoh: Terjadi penyusutan alami, salah input bobot awal, dsb...">{{ old('note') }}</textarea>
                </div>
                @error('note')
                    <p class="mt-1 text-[10px] text-red-500 font-black uppercase ml-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-primary/5 p-6 rounded-2xl border border-primary/10 flex items-start gap-4">
                <div class="p-2 bg-white rounded-xl text-primary shadow-sm">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                </div>
                <div class="space-y-1">
                    <p class="text-xs font-black text-primary-dark uppercase tracking-tight">Perhatian</p>
                    <p class="text-[10px] text-primary/60 font-bold leading-relaxed italic">Setiap perubahan bobot akan tercatat dalam Audit Log untuk keperluan pengawasan dan transparansi inventaris.</p>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-5 bg-primary hover:bg-primary-dark text-white font-black text-xs uppercase tracking-widest rounded-2xl shadow-xl shadow-primary/20 transition-all duration-300 hover:-translate-y-1 flex items-center justify-center gap-3">
                    <i data-lucide="check-circle" class="w-5 h-5"></i> Simpan Penyesuaian Stok
                </button>
            </div>
        </form>
    </x-card>
</div>
@endsection
