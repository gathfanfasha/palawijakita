@extends('layouts.app')

@section('title', 'Stok Keluar (FIFO) - Sistem Palawija')
@section('header', 'Pengeluaran Komoditas')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 lg:mb-10 text-center">
        <div class="inline-flex p-3 bg-cta/10 rounded-2xl text-cta mb-4">
            <i data-lucide="file-output" class="w-8 h-8"></i>
        </div>
        <h2 class="text-3xl font-black text-primary-dark tracking-tight">Form Pengeluaran Barang</h2>
        <p class="text-text/50 font-medium">Sistem otomatis menggunakan metode <span class="text-primary font-bold tracking-tight">FIFO</span> untuk menjaga kesegaran stok.</p>
    </div>

    <x-card icon="truck">
        @error('bobot_keluar')
            <div class="mb-8 p-4 bg-red-50 border border-red-200 text-red-600 rounded-2xl flex items-center gap-3 animate-pulse">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                <span class="font-bold text-sm">{{ $message }}</span>
            </div>
        @enderror

        <form action="{{ route('stok-keluar.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <div class="space-y-2">
                    <label class="block text-xs font-black text-text/40 uppercase tracking-widest ml-1">Pilih Palawija <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                            <i data-lucide="package" class="w-5 h-5"></i>
                        </div>
                        <select name="barang_id" id="barang_id" class="w-full pl-12 pr-4 py-3 bg-background/50 border border-primary/10 rounded-2xl text-primary-dark font-black focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all appearance-none" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}">{{ $barang->nama_barang }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-text/30">
                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-black text-text/40 uppercase tracking-widest ml-1">Total Bobot Keluar (Kg) <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                            <i data-lucide="scale" class="w-5 h-5"></i>
                        </div>
                        <input type="number" step="0.01" name="bobot_keluar" id="bobot_keluar" min="0.01" class="w-full pl-12 pr-4 py-3 bg-background/50 border border-primary/10 rounded-2xl text-primary-dark font-black focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all" placeholder="0.00" required>
                    </div>
                </div>
            </div>

            <!-- Section Keuangan Keluar -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 p-6 lg:p-8 bg-secondary/5 rounded-[24px] border border-secondary/10">
                <div class="space-y-2">
                    <label class="block text-xs font-black text-secondary uppercase tracking-widest ml-1">Total Penerimaan Uang (Rp) <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-secondary/40 group-focus-within:text-secondary transition-colors">
                            <span class="font-black text-sm">Rp</span>
                        </div>
                        <x-currency-input 
                            name="total_harga" 
                            id="total_harga" 
                            value="{{ old('total_harga') }}" 
                            class="w-full pl-12 pr-4 py-3 bg-white border border-secondary/10 rounded-2xl text-primary-dark font-black focus:outline-none focus:border-secondary focus:ring-4 focus:ring-secondary/10 transition-all" 
                            placeholder="0" 
                            required 
                        />
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="block text-xs font-black text-secondary uppercase tracking-widest ml-1">Upload Nota Penjualan <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <input type="file" name="nota_penerimaan" id="nota_penerimaan_input" accept="image/*" class="w-full px-4 py-2.5 bg-white border border-secondary/10 rounded-2xl text-primary-dark font-bold file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-secondary/10 file:text-secondary hover:file:bg-secondary hover:file:text-white transition-all cursor-pointer" required onchange="previewImage(this, 'preview_nota_penerimaan_container', 'preview_nota_penerimaan_img')">
                    </div>
                    <div id="preview_nota_penerimaan_container" class="mt-3 hidden animate-in fade-in zoom-in duration-300">
                        <div class="relative inline-block">
                            <img id="preview_nota_penerimaan_img" src="" alt="Preview" class="h-32 lg:h-40 rounded-2xl border-2 border-secondary/20 shadow-lg object-cover">
                            <div class="absolute -top-2 -right-2 bg-secondary text-white p-1 rounded-full shadow-md">
                                <i data-lucide="check" class="w-3 h-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Instruksi Visual (Muncul Otomatis via AJAX) -->
            <div id="instruction-box" class="hidden animate-in fade-in zoom-in slide-in-from-top-4 duration-500">
                <div class="bg-cta/5 border-2 border-cta/20 rounded-[32px] p-6 lg:p-8 shadow-xl shadow-cta/5 relative overflow-hidden group">
                    <div class="absolute -top-4 -right-4 p-6 lg:p-8 opacity-5 group-hover:rotate-12 transition-transform duration-700">
                        <i data-lucide="search" class="w-32 h-32 text-cta"></i>
                    </div>
                    
                    <h4 class="text-cta font-black tracking-tighter text-xl flex items-center gap-3 mb-6">
                        <div class="p-2 bg-cta/20 rounded-xl">
                            <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                        </div>
                        PANDUAN PENGAMBILAN GABUNGAN (FIFO)
                    </h4>
                    
                    <div id="instruction-list" class="space-y-6 relative z-10">
                        <!-- Instructions will be injected here -->
                    </div>
                </div>

                <!-- Section Input Foto & Submit (Hanya muncul jika instruksi ada) -->
                <div class="mt-12 pt-10 border-t border-primary/5 space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-500">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                        <div class="space-y-2">
                            <label class="block text-xs font-black text-text/40 uppercase tracking-widest ml-1">Upload Bukti Pengeluaran <span class="text-red-500">*</span></label>
                            <input type="file" name="foto_bukti" id="foto_bukti" accept="image/*" class="w-full px-4 py-2.5 bg-background/50 border border-primary/10 rounded-2xl text-primary-dark font-bold file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-primary/10 file:text-primary hover:file:bg-primary hover:file:text-white transition-all cursor-pointer" required onchange="previewImage(this, 'preview_foto_bukti_container', 'preview_foto_bukti_img')">
                            <div id="preview_foto_bukti_container" class="mt-3 hidden animate-in fade-in zoom-in duration-300">
                                <div class="relative inline-block">
                                    <img id="preview_foto_bukti_img" src="" alt="Preview" class="h-32 lg:h-40 rounded-2xl border-2 border-primary/20 shadow-lg object-cover">
                                    <div class="absolute -top-2 -right-2 bg-primary text-white p-1 rounded-full shadow-md">
                                        <i data-lucide="check" class="w-3 h-3"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="text-[10px] text-text/30 font-bold mt-1 ml-1 uppercase">Ambil foto timbangan barang yang baru diambil.</p>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-black text-text/40 uppercase tracking-widest ml-1">Tujuan / Catatan Opsional</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-text/30 group-focus-within:text-primary transition-colors">
                                    <i data-lucide="info" class="w-5 h-5"></i>
                                </div>
                                <input type="text" name="catatan" class="w-full pl-12 pr-4 py-3 bg-background/50 border border-primary/10 rounded-2xl text-primary-dark font-bold focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all" placeholder="Contoh: Pengiriman ke Gudang Pusat">
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row justify-end gap-4">
                        <a href="{{ route('dashboard') }}" class="px-8 py-3 bg-background text-text/40 font-black rounded-2xl hover:bg-red-50 hover:text-red-500 transition-all duration-300 text-center uppercase tracking-widest text-xs">Batalkan</a>
                        <button type="submit" class="px-10 py-3 bg-cta text-white font-black rounded-2xl shadow-xl shadow-cta/20 hover:bg-primary hover:shadow-primary/20 hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest text-xs">Konfirmasi & Keluarkan Stok</button>
                    </div>
                </div>
            </div>

            <!-- Pesan jika stok kosong (untuk feedback) -->
            <div id="no-stock-message" class="hidden p-6 bg-red-50 border border-red-100 text-red-600 rounded-[24px] text-center font-black uppercase tracking-widest text-xs animate-in zoom-in duration-300">
                <i data-lucide="ghost" class="w-8 h-8 lg:w-10 lg:h-10 mx-auto mb-3 opacity-20"></i>
                Maaf, stok untuk barang ini sudah habis atau tidak tersedia.
            </div>
        </form>
    </x-card>
</div>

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

    const barangSelect = document.getElementById('barang_id');
    const bobotInput = document.getElementById('bobot_keluar');
    const instructionBox = document.getElementById('instruction-box');
    const noStockMessage = document.getElementById('no-stock-message');

    async function updatePreview() {
        const barangId = barangSelect.value;
        const bobot = bobotInput.value;

        if (barangId && bobot > 0) {
            try {
                const response = await fetch(`{{ route('stok-keluar.preview') }}?barang_id=${barangId}&bobot_keluar=${bobot}`);
                const data = await response.json();

                if (response.ok) {
                    const listContainer = document.getElementById('instruction-list');
                    listContainer.innerHTML = ''; // Clear previous

                    data.instructions.forEach((ins, index) => {
                        const item = document.createElement('div');
                        item.className = 'flex flex-col md:flex-row gap-6 p-6 bg-white rounded-3xl border border-cta/10 shadow-sm relative overflow-hidden';
                        
                        // Status Badge (Habiskan / Ambil Eceran)
                        const badgeColor = ins.status_label === 'Habiskan' ? 'bg-red-500' : 'bg-secondary';
                        const statusBadge = `<div class="absolute top-0 right-0 px-4 py-1 ${badgeColor} text-white text-[10px] font-black uppercase tracking-widest rounded-bl-2xl shadow-sm z-20">${ins.status_label}</div>`;

                        const photoHtml = ins.foto_awal 
                            ? `<img src="${ins.foto_awal}" class="w-full h-full object-cover">`
                            : `<div class="bg-background w-full h-full flex flex-col items-center justify-center text-text/10 p-4 text-center">
                                <i data-lucide="image-off" class="w-6 h-6 mb-1"></i>
                                <span class="text-[8px] font-black uppercase tracking-widest">No Photo</span>
                               </div>`;

                        item.innerHTML = `
                            ${statusBadge}
                            <div class="w-full md:w-32 h-32 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-center overflow-hidden shrink-0 relative z-10">
                                ${photoHtml}
                            </div>
                            <div class="flex-1 space-y-3 relative z-10">
                                <div>
                                    <p class="text-[9px] text-text/40 font-black uppercase tracking-widest mb-0.5">Langkah ${index + 1}: Label ID</p>
                                    <p class="text-3xl font-black text-cta tracking-tighter italic leading-none">${ins.no_label}</p>
                                </div>
                                
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-3 border-t border-slate-100">
                                    <div>
                                        <p class="text-[8px] text-text/30 font-black uppercase tracking-widest mb-0.5">Ambil Sebanyak</p>
                                        <p class="text-sm font-black text-primary">${ins.bobot_diambil} Kg</p>
                                    </div>
                                    <div>
                                        <p class="text-[8px] text-text/30 font-black uppercase tracking-widest mb-0.5">Milik Petani</p>
                                        <p class="text-xs font-bold text-primary-dark truncate">${ins.petani}</p>
                                    </div>
                                    <div>
                                        <p class="text-[8px] text-text/30 font-black uppercase tracking-widest mb-0.5">Tgl Masuk</p>
                                        <p class="text-[10px] font-bold text-text/60">${ins.tgl_masuk}</p>
                                    </div>
                                    <div>
                                        <p class="text-[8px] text-text/30 font-black uppercase tracking-widest mb-0.5">Exp Date</p>
                                        <p class="text-[10px] font-bold text-red-500">${ins.expired}</p>
                                    </div>
                                </div>
                            </div>
                        `;
                        listContainer.appendChild(item);
                    });
                    
                    instructionBox.classList.remove('hidden');
                    noStockMessage.classList.add('hidden');
                    lucide.createIcons();
                } else {
                    instructionBox.classList.add('hidden');
                    noStockMessage.classList.remove('hidden');
                    
                    if (response.status === 422) {
                        noStockMessage.innerHTML = `
                            <i data-lucide="alert-triangle" class="w-8 h-8 lg:w-10 lg:h-10 mx-auto mb-3 opacity-20"></i>
                            Maaf, stok tidak mencukupi. Sisa stok di gudang hanya <span class="text-red-700 underline">${data.available} Kg</span>.
                        `;
                    } else {
                        noStockMessage.innerHTML = `
                            <i data-lucide="ghost" class="w-8 h-8 lg:w-10 lg:h-10 mx-auto mb-3 opacity-20"></i>
                            Maaf, stok untuk barang ini sudah habis atau tidak tersedia.
                        `;
                    }
                    lucide.createIcons();
                }
            } catch (error) {
                console.error('Error fetching preview:', error);
                instructionBox.classList.add('hidden');
            }
        } else {
            instructionBox.classList.add('hidden');
            noStockMessage.classList.add('hidden');
        }
    }

    barangSelect.addEventListener('change', updatePreview);
    bobotInput.addEventListener('input', updatePreview);
</script>
@endsection
