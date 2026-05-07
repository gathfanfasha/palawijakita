<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Primary Meta Tags -->
    <title>@yield('title', 'Sistem Palawija - WMS FIFO')</title>
    <meta name="title" content="@yield('title', 'Sistem Palawija - WMS FIFO')">
    <meta name="description" content="@yield('meta_description', 'Sistem Warehouse Management Palawija - Kelola stok, hutang, dan transaksi dengan metode FIFO yang akurat dan transparan.')">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Sistem Palawija - WMS FIFO')">
    <meta property="og:description" content="@yield('meta_description', 'Sistem Warehouse Management Palawija - Kelola stok, hutang, dan transaksi dengan metode FIFO yang akurat dan transparan.')">
    <meta property="og:image" content="@yield('meta_image', asset('favicon.ico'))">
    <meta property="og:site_name" content="Palawija WMS">
    <meta property="og:locale" content="id_ID">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'Sistem Palawija - WMS FIFO')">
    <meta property="twitter:description" content="@yield('meta_description', 'Sistem Warehouse Management Palawija - Kelola stok, hutang, dan transaksi dengan metode FIFO yang akurat dan transparan.')">
    <meta property="twitter:image" content="@yield('meta_image', asset('favicon.ico'))">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-background flex font-sans min-h-screen text-text relative" x-data="{ sidebarOpen: false }">

    <!-- Sidebar Overlay -->
    <div 
        x-show="sidebarOpen" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 lg:hidden"
        style="display: none;"
    ></div>

    <aside 
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 w-72 bg-primary-dark h-screen text-white flex flex-col shadow-2xl z-50 transition-transform duration-300 ease-in-out border-r border-white/5 lg:sticky lg:top-0"
    >
        <div class="p-6 lg:p-8">
            <div class="flex items-center justify-between mb-1">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-secondary/20 rounded-xl">
                        <i data-lucide="sprout" class="text-secondary w-8 h-8"></i>
                    </div>
                    <h2 class="text-2xl font-bold tracking-tight">Palawija<span class="text-secondary">WMS</span></h2>
                </div>
                <button @click="sidebarOpen = false" class="lg:hidden p-2 hover:bg-white/10 rounded-lg transition">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
            <p class="text-[10px] text-white/50 uppercase tracking-[0.2em] font-bold ml-1">Sistem Inventaris FIFO</p>
        </div>

        <nav class="flex-1 px-4 py-2 space-y-1.5 overflow-y-auto custom-scrollbar">
            <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
            </x-nav-link>
            
            @if(Auth::user()->isSuperAdmin())
                <div class="pt-6 pb-2 px-4 text-[10px] font-bold text-white/40 uppercase tracking-[0.15em]">Sistem</div>
                <x-nav-link href="{{ route('admin.users.index') }}" :active="request()->routeIs('admin.users.*')">
                    <i data-lucide="users" class="w-5 h-5"></i> Kelola Admin
                </x-nav-link>
            @endif

            @if(Auth::user()->isAdminGudang() || Auth::user()->isSuperAdmin())
                <div class="pt-6 pb-2 px-4 text-[10px] font-bold text-white/40 uppercase tracking-[0.15em]">Master Data</div>
                <x-nav-link href="{{ route('petani.index') }}" :active="request()->routeIs('petani.*')">
                    <i data-lucide="user-cog" class="w-5 h-5"></i> Data Petani
                </x-nav-link>
                <x-nav-link href="{{ route('barang.index') }}" :active="request()->routeIs('barang.*')">
                    <i data-lucide="package" class="w-5 h-5"></i> Data Barang
                </x-nav-link>

                <div class="pt-6 pb-2 px-4 text-[10px] font-bold text-white/40 uppercase tracking-[0.15em]">Transaksi</div>
                <x-nav-link href="{{ route('transactions.index') }}" :active="request()->routeIs('transactions.*')">
                    <i data-lucide="history" class="w-5 h-5"></i> Data Transaksi
                </x-nav-link>
                <x-nav-link href="{{ route('stok-masuk.create') }}" :active="request()->routeIs('stok-masuk.*')">
                    <i data-lucide="file-input" class="w-5 h-5"></i> Stok Masuk
                </x-nav-link>
                <x-nav-link href="{{ route('stok-keluar.create') }}" :active="request()->routeIs('stok-keluar.*')">
                    <i data-lucide="file-output" class="w-5 h-5"></i> Stok Keluar
                </x-nav-link>
                <x-nav-link href="{{ route('opname.index') }}" :active="request()->routeIs('opname.*')">
                    <i data-lucide="scale" class="w-5 h-5"></i> Stok Opname
                </x-nav-link>

                <div class="pt-6 pb-2 px-4 text-[10px] font-bold text-white/40 uppercase tracking-[0.15em]">Keuangan</div>
                <x-nav-link href="{{ route('hutang.index') }}" :active="request()->routeIs('hutang.*')">
                    <i data-lucide="wallet" class="w-5 h-5"></i> Hutang
                </x-nav-link>
                <x-nav-link href="{{ route('pembayaran.index') }}" :active="request()->routeIs('pembayaran.*')">
                    <i data-lucide="credit-card" class="w-5 h-5"></i> Pembayaran
                </x-nav-link>

                <div class="pt-6 pb-2 px-4 text-[10px] font-bold text-white/40 uppercase tracking-[0.15em]">Konfigurasi</div>
                <x-nav-link href="{{ route('settings.index') }}" :active="request()->routeIs('settings.*')">
                    <i data-lucide="settings" class="w-5 h-5"></i> Pengaturan
                </x-nav-link>
                @if(Auth::user()->isSuperAdmin())
                    <x-nav-link href="{{ route('admin.logs.index') }}" :active="request()->routeIs('admin.logs.*')">
                        <i data-lucide="scroll-text" class="w-5 h-5"></i> Audit Log
                    </x-nav-link>
                @endif
            @endif

            @if(Auth::user()->isPetani())
                <div class="pt-6 pb-2 px-4 text-[10px] font-bold text-white/40 uppercase tracking-[0.15em]">Laporan Saya</div>
                <x-nav-link href="{{ route('petani.setoran') }}" :active="request()->routeIs('petani.setoran')">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i> Laporan Setoran
                </x-nav-link>
                <x-nav-link href="{{ route('petani.riwayat-hutang') }}" :active="request()->routeIs('petani.riwayat-hutang')">
                    <i data-lucide="history" class="w-5 h-5"></i> Riwayat Keuangan
                </x-nav-link>
            @endif
        </nav>
        
        <div class="p-4 bg-black/20 border-t border-white/5 space-y-3">
            <x-nav-link href="{{ route('profile.index') }}" :active="request()->routeIs('profile.*')">
                <i data-lucide="user-circle" class="w-5 h-5"></i> Profil Saya
            </x-nav-link>
            <form action="{{ route('logout') }}" method="POST" class="px-2">
                @csrf
                <button type="submit" class="w-full flex justify-center items-center gap-2 bg-white/5 hover:bg-red-500/20 text-white/50 hover:text-red-400 border border-white/5 hover:border-red-500/30 py-3.5 rounded-2xl transition-all duration-300 font-black uppercase tracking-[0.2em] text-[10px] group shadow-inner">
                    <i data-lucide="log-out" class="w-4 h-4 group-hover:rotate-12 transition-transform"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 min-w-0 flex flex-col h-screen overflow-hidden">
        
        <!-- Mobile Top Nav -->
        <header class="lg:hidden bg-primary-dark text-white p-4 flex items-center justify-between shadow-lg z-30">
            <div class="flex items-center gap-2">
                <i data-lucide="sprout" class="text-secondary w-6 h-6"></i>
                <h2 class="text-lg font-bold tracking-tight">Palawija<span class="text-secondary">WMS</span></h2>
            </div>
            <button @click="sidebarOpen = true" class="p-2 hover:bg-white/10 rounded-lg transition">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
        </header>

        <div class="flex-1 p-4 lg:p-8 overflow-y-auto bg-background custom-scrollbar">
            
            @if(session('success'))
                <div class="mb-6 lg:mb-8 p-4 bg-white border border-primary/20 rounded-2xl flex items-center justify-between shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
                    <div class="flex items-center gap-3 lg:gap-4">
                        <div class="h-10 w-10 lg:h-12 lg:w-12 bg-primary/10 rounded-full flex items-center justify-center text-primary shrink-0">
                            <i data-lucide="check-circle-2" class="w-5 h-5 lg:w-6 lg:h-6"></i>
                        </div>
                        <div>
                            <p class="text-primary font-bold text-sm lg:text-base">Berhasil!</p>
                            <p class="text-text/70 text-xs lg:text-sm font-medium">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button onclick="this.parentElement.remove()" class="p-2 hover:bg-slate-100 rounded-lg transition">
                        <i data-lucide="x" class="w-4 h-4 text-slate-400"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 lg:mb-8 p-4 bg-white border border-red-200 rounded-2xl flex items-center justify-between shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
                    <div class="flex items-center gap-3 lg:gap-4">
                        <div class="h-10 w-10 lg:h-12 lg:w-12 bg-red-100 rounded-full flex items-center justify-center text-red-500 shrink-0">
                            <i data-lucide="alert-circle" class="w-5 h-5 lg:w-6 lg:h-6"></i>
                        </div>
                        <div>
                            <p class="text-red-600 font-bold text-sm lg:text-base">Terjadi Kesalahan</p>
                            <p class="text-text/70 text-xs lg:text-sm font-medium">{{ session('error') }}</p>
                        </div>
                    </div>
                    <button onclick="this.parentElement.remove()" class="p-2 hover:bg-slate-100 rounded-lg transition">
                        <i data-lucide="x" class="w-4 h-4 text-slate-400"></i>
                    </button>
                </div>
            @endif

            <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 lg:mb-10 bg-white/95 backdrop-blur-md p-6 lg:p-8 rounded-2xl lg:rounded-3xl shadow-lg shadow-slate-200/50 border border-slate-200/60 lg:sticky lg:top-0 z-40">
                <div>
                    <div class="flex items-center gap-2 text-primary font-bold text-[10px] lg:text-xs uppercase tracking-widest mb-1">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                        <span>Sistem Informasi</span>
                    </div>
                    <h1 class="text-2xl lg:text-3xl font-black text-primary-dark tracking-tight">@yield('header', 'Dashboard')</h1>
                    <p class="text-text/50 text-xs lg:text-sm font-medium mt-1">Halo, {{ Auth::user()->name }}.</p>
                </div>
                <div class="mt-4 md:mt-0 flex items-center gap-4 lg:gap-6 w-full md:w-auto justify-between md:justify-end">
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('wa.alert') }}" class="px-4 py-2 lg:px-5 lg:py-2.5 bg-secondary hover:bg-primary text-white text-xs lg:text-sm font-bold rounded-xl shadow-lg shadow-secondary/20 flex items-center gap-2 transition-all duration-300 hover:-translate-y-1">
                            <i data-lucide="smartphone" class="w-4 h-4"></i> Alert WA
                        </a>
                    @endif
                    <div class="flex items-center gap-3 lg:gap-4 pl-4 lg:pl-6 border-l border-primary/10">
                        <div class="text-right">
                            <p class="text-[8px] lg:text-[10px] text-text/40 font-black uppercase tracking-widest">{{ Auth::user()->role }}</p>
                            <p class="text-xs lg:text-sm font-extrabold text-primary">{{ Auth::user()->name }}</p>
                        </div>
                        <div class="h-10 w-10 lg:h-12 lg:w-12 rounded-xl lg:rounded-2xl bg-primary/10 flex items-center justify-center text-primary font-black border-2 border-primary/20 shadow-inner shrink-0">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <div class="pb-12">
                @yield('content')
            </div>
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>
