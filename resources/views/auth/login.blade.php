<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Palawija</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-background font-sans selection:bg-primary/20 overflow-x-hidden">

    <!-- Background Decorative Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -left-24 w-[500px] h-[500px] bg-primary/5 rounded-full blur-[120px]"></div>
        <div class="absolute -bottom-24 -right-24 w-[500px] h-[500px] bg-secondary/5 rounded-full blur-[120px]"></div>
    </div>

    <div class="relative min-h-screen flex items-center justify-center p-6 z-10">
        <div class="w-full max-w-[420px]">
            <div class="bg-white/80 backdrop-blur-2xl rounded-[48px] shadow-2xl border border-white p-6 lg:p-10 md:p-12 relative overflow-hidden group">
                <!-- Subtle Pattern Background -->
                <div class="absolute top-0 right-0 p-12 opacity-[0.03] group-hover:rotate-12 transition-transform duration-1000">
                    <i data-lucide="sprout" class="w-40 h-40 text-primary"></i>
                </div>

                <div class="text-center mb-12 relative z-10">
                    <div class="inline-flex p-5 bg-primary/10 rounded-[24px] text-primary mb-6 shadow-inner">
                        <i data-lucide="sprout" class="w-10 h-10 lg:w-12 lg:h-12"></i>
                    </div>
                    <h2 class="text-4xl font-black text-primary-dark tracking-tighter leading-none">Palawija<span class="text-secondary">WMS</span></h2>
                    <p class="text-[10px] font-black text-text/30 uppercase tracking-[0.4em] mt-4 ml-1">Smart Agriculture System</p>
                </div>

                <form action="{{ route('login.post') }}" method="POST" class="space-y-8 relative z-10">
                    @csrf

                    @error('email')
                        <div class="p-4 bg-red-50 border border-red-100 text-red-500 text-[10px] font-black uppercase tracking-widest rounded-2xl text-center animate-in shake duration-500">
                            <i data-lucide="alert-circle" class="w-4 h-4 inline-block mr-1 -mt-0.5"></i> {{ $message }}
                        </div>
                    @enderror

                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-text/40 uppercase tracking-[0.2em] ml-2">Email Access</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-text/20 group-focus-within:text-primary transition-colors">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                            <input type="email" name="email" required 
                                class="w-full pl-14 pr-6 py-4.5 bg-background border border-primary/5 rounded-[24px] text-primary-dark font-bold placeholder:text-text/20 focus:outline-none focus:border-primary focus:ring-8 focus:ring-primary/5 transition-all text-sm" 
                                placeholder="admin@palawija.com">
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-text/40 uppercase tracking-[0.2em] ml-2">Security Key</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-text/20 group-focus-within:text-primary transition-colors">
                                <i data-lucide="lock" class="w-5 h-5"></i>
                            </div>
                            <input type="password" name="password" required 
                                class="w-full pl-14 pr-6 py-4.5 bg-background border border-primary/5 rounded-[24px] text-primary-dark font-bold placeholder:text-text/20 focus:outline-none focus:border-primary focus:ring-8 focus:ring-primary/5 transition-all text-sm" 
                                placeholder="••••••••">
                        </div>
                    </div>

                    <div class="flex items-center justify-between px-2">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center">
                                <input type="checkbox" name="remember" class="peer h-5 w-5 opacity-0 absolute cursor-pointer">
                                <div class="h-5 w-5 bg-background border border-primary/10 rounded-lg peer-checked:bg-primary peer-checked:border-primary transition-all flex items-center justify-center">
                                    <i data-lucide="check" class="w-3 h-3 text-white"></i>
                                </div>
                            </div>
                            <span class="text-[10px] font-black text-text/30 group-hover:text-primary uppercase tracking-widest transition-colors">Ingat Perangkat Ini</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-black py-5 rounded-[24px] shadow-2xl shadow-primary/30 transition-all duration-500 hover:-translate-y-1.5 active:scale-95 uppercase tracking-[0.25em] text-[10px] flex items-center justify-center gap-4 group">
                        <span>Masuk Sekarang</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1.5 transition-transform"></i>
                    </button>
                </form>

                <div class="mt-12 pt-10 border-t border-primary/5 text-center relative z-10">
                    <p class="text-[9px] font-black text-text/20 uppercase tracking-[0.3em]">Modern WMS Platform &copy; 2026</p>
                </div>
            </div>
            
            <p class="mt-8 text-center text-[10px] font-black text-text/20 uppercase tracking-[0.4em]">Sistem Inventaris Palawija</p>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
