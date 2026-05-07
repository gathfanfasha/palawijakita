@extends('layouts.app')

@section('title', 'Input Stok Masuk - Sistem Palawija')
@section('header', 'Penerimaan Komoditas')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6 lg:mb-10 text-center">
            <div class="inline-flex p-3 bg-primary/10 rounded-2xl text-primary mb-4">
                <i data-lucide="file-input" class="w-8 h-8"></i>
            </div>
            <h2 class="text-3xl font-black text-primary-dark tracking-tight">Form Penerimaan Barang</h2>
            <p class="text-text/50 font-medium">Catat setoran palawija dari mitra petani secara akurat untuk sistem FIFO.</p>
        </div>

        <x-card icon="clipboard-edit">
            <form action="{{ route('stok-masuk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                    <div class="space-y-2">
                        <label class="block text-xs font-black text-text/40 uppercase tracking-widest ml-1">Pilih Mitra Petani <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                                <i data-lucide="user" class="w-5 h-5"></i>
                            </div>
                            <select name="petani_id" class="w-full pl-12 pr-4 py-3 bg-background/50 border border-primary/10 rounded-2xl text-primary-dark font-bold focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all appearance-none @error('petani_id') border-red-500 @enderror" required>
                                <option value="">-- Pilih Petani --</option>
                                @foreach($petanis as $petani)
                                    <option value="{{ $petani->id }}" {{ old('petani_id') == $petani->id ? 'selected' : '' }}>{{ $petani->nama_petani }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-text/30">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                        @error('petani_id')
                            <p class="text-red-500 text-[10px] font-bold mt-1 ml-1 uppercase tracking-tight">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-xs font-black text-text/40 uppercase tracking-widest ml-1">Jenis Komoditas <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                                <i data-lucide="package" class="w-5 h-5"></i>
                            </div>
                            <select name="barang_id" class="w-full pl-12 pr-4 py-3 bg-background/50 border border-primary/10 rounded-2xl text-primary-dark font-bold focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all appearance-none @error('barang_id') border-red-500 @enderror" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $barang)
                                    <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>{{ $barang->nama_barang }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-text/30">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                        @error('barang_id')
                            <p class="text-red-500 text-[10px] font-bold mt-1 ml-1 uppercase tracking-tight">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                    <div class="space-y-2">
                        <label class="block text-xs font-black text-text/40 uppercase tracking-widest ml-1">Jumlah Karung <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                                <i data-lucide="layers" class="w-5 h-5"></i>
                            </div>
                            <input type="number" name="qty_awal" min="1" value="{{ old('qty_awal') }}" class="w-full pl-12 pr-4 py-3 bg-background/50 border border-primary/10 rounded-2xl text-primary-dark font-black focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all @error('qty_awal') border-red-500 @enderror" placeholder="0" required>
                        </div>
                        @error('qty_awal')
                            <p class="text-red-500 text-[10px] font-bold mt-1 ml-1 uppercase tracking-tight">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-xs font-black text-text/40 uppercase tracking-widest ml-1">Total Bobot (Kg) <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                                <i data-lucide="scale" class="w-5 h-5"></i>
                            </div>
                            <input type="number" step="0.01" name="bobot_awal" min="0.01" value="{{ old('bobot_awal') }}" class="w-full pl-12 pr-4 py-3 bg-background/50 border border-primary/10 rounded-2xl text-primary-dark font-black focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all @error('bobot_awal') border-red-500 @enderror" placeholder="0.00" required>
                        </div>
                        @error('bobot_awal')
                            <p class="text-red-500 text-[10px] font-bold mt-1 ml-1 uppercase tracking-tight">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-xs font-black text-text/40 uppercase tracking-widest ml-1">Tanggal Kadaluarsa</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                                <i data-lucide="calendar" class="w-5 h-5"></i>
                            </div>
                            <input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa') }}" class="w-full pl-12 pr-4 py-3 bg-background/50 border border-primary/10 rounded-2xl text-primary-dark font-bold focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all @error('tanggal_kadaluarsa') border-red-500 @enderror">
                        </div>
                        @error('tanggal_kadaluarsa')
                            <p class="text-red-500 text-[10px] font-bold mt-1 ml-1 uppercase tracking-tight">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                    <div class="space-y-2">
                        <label class="block text-xs font-black text-text/40 uppercase tracking-widest ml-1">Metode Pembayaran <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                                <i data-lucide="credit-card" class="w-5 h-5"></i>
                            </div>
                            <select name="status_bayar" id="status_bayar" class="w-full pl-12 pr-4 py-3 bg-background/50 border border-primary/10 rounded-2xl text-primary-dark font-black focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all appearance-none @error('status_bayar') border-red-500 @enderror" required>
                                <option value="lunas" {{ old('status_bayar') == 'lunas' ? 'selected' : '' }}>Lunas (Tunai)</option>
                                <option value="hutang" {{ old('status_bayar') == 'hutang' ? 'selected' : '' }}>Hutang (Tagihan)</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-text/30">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                        @error('status_bayar')
                            <p class="text-red-500 text-[10px] font-bold mt-1 ml-1 uppercase tracking-tight">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-xs font-black text-text/40 uppercase tracking-widest ml-1">Upload Bukti Timbang <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            <input type="file" name="foto_bukti" id="foto_bukti_input" accept="image/*" class="w-full px-4 py-2.5 bg-background/50 border border-primary/10 rounded-2xl text-primary-dark font-bold file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-primary/10 file:text-primary hover:file:bg-primary hover:file:text-white transition-all cursor-pointer @error('foto_bukti') border-red-500 @enderror" required onchange="previewImage(this, 'preview_foto_bukti_container', 'preview_foto_bukti_img')">
                        </div>
                        <div id="preview_foto_bukti_container" class="mt-3 hidden animate-in fade-in zoom-in duration-300">
                            <div class="relative inline-block">
                                <img id="preview_foto_bukti_img" src="" alt="Preview" class="h-32 lg:h-40 rounded-2xl border-2 border-primary/20 shadow-lg object-cover">
                                <div class="absolute -top-2 -right-2 bg-primary text-white p-1 rounded-full shadow-md">
                                    <i data-lucide="check" class="w-3 h-3"></i>
                                </div>
                            </div>
                        </div>
                        @error('foto_bukti')
                            <p class="text-red-500 text-[10px] font-bold mt-1 ml-1 uppercase tracking-tight">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div id="lunas_fields" class="{{ old('status_bayar', 'lunas') == 'lunas' ? 'flex' : 'hidden' }} flex-col md:flex-row gap-6 lg:gap-8 p-6 lg:p-8 bg-secondary/5 rounded-[24px] border border-secondary/10 animate-in fade-in zoom-in duration-300">
                    <div class="flex-1 space-y-2">
                        <label class="block text-xs font-black text-secondary uppercase tracking-widest ml-1">Total Dibayar (Rp) <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-secondary/40 group-focus-within:text-secondary transition-colors">
                                <span class="font-black text-sm">Rp</span>
                            </div>
                            <x-currency-input 
                                name="total_bayar" 
                                id="total_bayar" 
                                value="{{ old('total_bayar') }}" 
                                class="w-full pl-12 pr-4 py-3 bg-white border border-secondary/10 rounded-2xl text-primary-dark font-black focus:outline-none focus:border-secondary focus:ring-4 focus:ring-secondary/10 transition-all" 
                                placeholder="0" 
                            />
                        </div>
                    </div>
                    <div class="flex-1 space-y-2">
                        <label class="block text-xs font-black text-secondary uppercase tracking-widest ml-1">Upload Nota Bayar <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            <input type="file" name="nota_bayar" id="nota_bayar_input" accept="image/*" class="w-full px-4 py-2.5 bg-white border border-secondary/10 rounded-2xl text-primary-dark font-bold file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-secondary/10 file:text-secondary hover:file:bg-secondary hover:file:text-white transition-all cursor-pointer" {{ old('status_bayar', 'lunas') == 'lunas' ? 'required' : '' }} onchange="previewImage(this, 'preview_nota_bayar_container', 'preview_nota_bayar_img')">
                        </div>
                        <div id="preview_nota_bayar_container" class="mt-3 hidden animate-in fade-in zoom-in duration-300">
                            <div class="relative inline-block">
                                <img id="preview_nota_bayar_img" src="" alt="Preview" class="h-32 lg:h-40 rounded-2xl border-2 border-secondary/20 shadow-lg object-cover">
                                <div class="absolute -top-2 -right-2 bg-secondary text-white p-1 rounded-full shadow-md">
                                    <i data-lucide="check" class="w-3 h-3"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="hutang_fields" class="{{ old('status_bayar') == 'hutang' ? 'flex' : 'hidden' }} flex-col md:flex-row gap-6 lg:gap-8 p-6 lg:p-8 bg-cta/5 rounded-[24px] border border-cta/10 animate-in fade-in zoom-in duration-300">
                    <div class="flex-1 space-y-2">
                        <label class="block text-xs font-black text-cta uppercase tracking-widest ml-1">Total Tagihan (Rp) <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-cta/40 group-focus-within:text-cta transition-colors">
                                <span class="font-black text-sm">Rp</span>
                            </div>
                            <x-currency-input 
                                name="total_tagihan" 
                                id="total_tagihan" 
                                value="{{ old('total_tagihan') }}" 
                                class="w-full pl-12 pr-4 py-3 bg-white border border-cta/10 rounded-2xl text-primary-dark font-black focus:outline-none focus:border-cta focus:ring-4 focus:ring-cta/10 transition-all" 
                                placeholder="0" 
                            />
                        </div>
                    </div>
                    <div class="flex-1 space-y-2">
                        <label class="block text-xs font-black text-cta uppercase tracking-widest ml-1">Batas Jatuh Tempo <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-cta/40 group-focus-within:text-cta transition-colors">
                                <i data-lucide="clock" class="w-5 h-5"></i>
                            </div>
                            <input type="date" name="jatuh_tempo" id="jatuh_tempo" value="{{ old('jatuh_tempo') }}" class="w-full pl-12 pr-4 py-3 bg-white border border-cta/10 rounded-2xl text-primary-dark font-bold focus:outline-none focus:border-cta focus:ring-4 focus:ring-cta/10 transition-all" {{ old('status_bayar') == 'hutang' ? 'required' : '' }}>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row justify-end gap-4 pt-10 border-t border-primary/5">
                    <a href="{{ route('dashboard') }}" class="px-8 py-3 bg-background text-text/40 font-black rounded-2xl hover:bg-red-50 hover:text-red-500 transition-all duration-300 text-center uppercase tracking-widest text-xs">Batalkan</a>
                    <button type="submit" class="px-10 py-3 bg-primary text-white font-black rounded-2xl shadow-xl shadow-primary/20 hover:bg-primary-dark hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest text-xs">Simpan Penerimaan</button>
                </div>
            </form>

            @push('scripts')
            <script>
                function previewImage(input, containerId, imgId) {
                    const container = document.getElementById(containerId);
                    const img = document.getElementById(imgId);
                    
                    if (input.files && input.files[0]) {
                        const reader = new FileReader();
                        
                        reader.onload = function(e) {
                            img.src = e.target.result;
                            container.classList.remove('hidden');
                            lucide.createIcons();
                        }
                        
                        reader.readAsDataURL(input.files[0]);
                    } else {
                        container.classList.add('hidden');
                    }
                }

                document.getElementById('status_bayar').addEventListener('change', function() {
                    const hutangFields = document.getElementById('hutang_fields');
                    const lunasFields = document.getElementById('lunas_fields');
                    
                    const totalBayarDisplay = document.getElementById('total_bayar_display');
                    const notaBayarInput = document.getElementById('nota_bayar_input');
                    const totalTagihanDisplay = document.getElementById('total_tagihan_display');
                    const jatuhTempo = document.getElementById('jatuh_tempo');

                    if (this.value === 'hutang') {
                        hutangFields.classList.remove('hidden');
                        hutangFields.classList.add('flex');
                        lunasFields.classList.add('hidden');
                        lunasFields.classList.remove('flex');
                        
                        totalTagihanDisplay.required = true;
                        jatuhTempo.required = true;
                        totalBayarDisplay.required = false;
                        notaBayarInput.required = false;
                    } else {
                        hutangFields.classList.add('hidden');
                        hutangFields.classList.remove('flex');
                        lunasFields.classList.remove('hidden');
                        lunasFields.classList.add('flex');
                        
                        totalTagihanDisplay.required = false;
                        jatuhTempo.required = false;
                        totalBayarDisplay.required = true;
                        notaBayarInput.required = true;
                    }
                });
            </script>
            @endpush
        </x-card>
    </div>
@endsection
