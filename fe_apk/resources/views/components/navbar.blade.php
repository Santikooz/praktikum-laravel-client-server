<nav class="sticky top-0 z-40 backdrop-blur-xl bg-slate-950/80 border-b border-slate-800/80 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Brand Logo -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('catalog') }}" class="flex items-center space-x-2.5 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/25 group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="text-lg font-bold tracking-tight bg-gradient-to-r from-white via-slate-100 to-indigo-200 bg-clip-text text-transparent">Digital<span class="text-indigo-400">Vault</span></span>
                        <span class="hidden sm:inline-block ml-1.5 px-2 py-0.5 text-[10px] uppercase font-semibold tracking-wider rounded-full bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">Store</span>
                    </div>
                </a>

                <!-- Desktop Nav Links -->
                <div class="hidden md:flex items-center ml-8 space-x-1">
                    <a href="{{ route('catalog') }}" class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('catalog') ? 'bg-slate-800 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-900' }}">
                        Katalog Produk
                    </a>
                    <a href="{{ route('orders') }}" class="px-3.5 py-2 rounded-lg text-sm font-medium transition flex items-center space-x-1.5 {{ request()->routeIs('orders') ? 'bg-slate-800 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-900' }}">
                        <span>Riwayat Pesanan</span>
                        <span class="px-1.5 py-0.2 text-[10px] rounded bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 font-mono-code">Live</span>
                    </a>
                </div>
            </div>

            <!-- Right: Auth State Actions -->
            <div class="flex items-center space-x-3">
                <!-- Guest View (Jika belum login) -->
                <div class="auth-guest-only flex items-center space-x-2">
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-900 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 shadow-md shadow-indigo-500/20 transition transform active:scale-95">
                        Daftar Akun
                    </a>
                </div>

                <!-- Authenticated View (Jika sudah login) -->
                <div class="auth-user-only hidden flex items-center space-x-3">
                    <div class="flex items-center space-x-2.5 px-3 py-1.5 rounded-xl bg-slate-900/90 border border-slate-800">
                        <div class="w-6 h-6 rounded-full bg-gradient-to-tr from-emerald-500 to-indigo-500 flex items-center justify-center text-[11px] font-bold text-white uppercase">
                            ✓
                        </div>
                        <span class="auth-user-name text-xs font-medium text-slate-200 max-w-[120px] sm:max-w-[180px] truncate">Memuat...</span>
                    </div>

                    <button type="button" data-action="logout" class="flex items-center space-x-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-400 hover:text-rose-300 hover:bg-rose-950/40 border border-rose-900/30 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</nav>
