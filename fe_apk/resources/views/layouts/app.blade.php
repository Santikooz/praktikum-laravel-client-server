<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="api-base-url" content="{{ rtrim(config('services.backend_api.base_url', env('VITE_API_BASE_URL', 'http://10.212.189.215:8000/api')), '/') }}">

    <title>@yield('title', 'Katalog Akun Digital — Direct Delivery')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0B0D0F] text-[#E8E6E3] antialiased relative overflow-x-hidden flex flex-col justify-between">

    <!-- Ambient Glow Ornaments -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute top-[-10%] left-1/2 -translate-x-1/2 w-[700px] h-[350px] bg-[#D4AF37]/[0.04] rounded-full blur-[140px]"></div>
        <div class="absolute top-[50%] right-[-8%] w-[400px] h-[400px] bg-[#D4AF37]/[0.02] rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-5%] left-[-5%] w-[350px] h-[350px] bg-[#B8962E]/[0.03] rounded-full blur-[100px]"></div>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-5 right-5 toast-overlay-layer flex flex-col space-y-2.5 pointer-events-none max-w-sm w-full px-4" style="z-index: 100000;"></div>

    <!-- Network Error Banner -->
    <div id="global-network-error-banner" class="hidden sticky top-0 z-50 w-full bg-red-600/90 border-b border-red-500/50 text-white backdrop-blur-md px-4 py-2.5 shadow-xl transition-all duration-300">
        <div class="max-w-7xl mx-auto flex items-center justify-between text-xs sm:text-sm font-semibold">
            <div class="flex items-center space-x-2.5">
                <span class="flex h-2.5 w-2.5 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-white"></span>
                </span>
                <span id="global-network-error-text">Gagal terhubung ke Server API. Pastikan jaringan lokal terhubung.</span>
            </div>
            <div class="flex items-center space-x-2">
                <button type="button" onclick="window.location.reload()" class="px-2.5 py-1 rounded-lg bg-black/20 hover:bg-black/30 border border-white/20 transition text-xs font-bold flex items-center space-x-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    <span>Coba Lagi</span>
                </button>
                <button type="button" onclick="window.hideNetworkErrorBanner()" class="p-1 rounded-lg hover:bg-black/20 text-white/80 hover:text-white transition" title="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- ===== NAVBAR — DARK ELEGANT ===== -->
    <header class="sticky top-0 z-40 backdrop-blur-2xl bg-[#0B0D0F]/80 border-b border-[#1E2228]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand / Logo -->
                <div class="flex items-center space-x-6">
                    <a href="/" class="flex items-center space-x-3 group">
                        <img src="/logo.jpg" alt="Logo" class="w-10 h-10 rounded-xl object-cover border border-[#2A2E36] group-hover:border-[#D4AF37]/40 shadow-lg shadow-black/30 transition-all duration-300 group-hover:scale-105">
                        <span class="text-xl font-bold tracking-tight text-white">
                            Digital<span class="text-[#D4AF37]">Vault</span>
                        </span>
                    </a>

                    <nav class="hidden md:flex items-center space-x-1">
                        <a href="/" class="px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request()->is('/') ? 'bg-[#D4AF37]/10 text-[#D4AF37] font-semibold' : 'text-[#7A7D85] hover:text-white hover:bg-white/5' }}">
                            Katalog Produk
                        </a>
                    </nav>
                </div>

                <!-- Right Nav -->
                <div class="flex items-center space-x-2.5">
                    <!-- Logged In -->
                    <div id="nav-auth-user" class="hidden items-center space-x-2.5">
                        <a href="/admin" id="nav-admin-link" class="hidden px-3 py-2 rounded-xl text-xs font-semibold text-[#D4AF37] hover:text-[#0B0D0F] bg-[#D4AF37]/10 border border-[#D4AF37]/20 hover:bg-[#D4AF37] transition items-center space-x-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                            <span>Admin Panel</span>
                        </a>

                        <a href="/orders" class="px-3 py-2 rounded-xl text-xs font-semibold text-[#9CA0A8] hover:text-white bg-white/5 hover:bg-white/10 border border-[#1E2228] transition flex items-center space-x-1.5">
                            <svg class="w-4 h-4 text-[#34D399]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            <span>Riwayat Pesanan</span>
                        </a>

                        <div class="flex items-center space-x-2 px-3 py-1.5 rounded-xl bg-white/5 border border-[#1E2228]">
                            <div class="w-6 h-6 rounded-full bg-[#D4AF37]/15 text-[#D4AF37] flex items-center justify-center text-xs font-bold">✓</div>
                            <span id="nav-user-name" class="text-xs font-medium text-[#E8E6E3] max-w-[140px] truncate">User</span>
                        </div>

                        <button type="button" onclick="handleLogout()" class="px-3 py-2 rounded-xl text-xs font-semibold text-red-400 hover:text-white hover:bg-red-500/20 border border-red-500/20 transition flex items-center space-x-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            <span>Logout</span>
                        </button>
                    </div>

                    <!-- Guest -->
                    <div id="nav-auth-guest" class="flex items-center space-x-2">
                        <a href="/login" class="px-4 py-2 rounded-xl text-xs font-semibold text-[#9CA0A8] hover:text-white hover:bg-white/5 transition">Login</a>
                        <a href="/register" class="px-4 py-2 rounded-xl text-xs font-semibold btn-gold">Register</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-[#1E2228] bg-[#0B0D0F]/90 backdrop-blur-md py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center space-x-3">
                    <img src="/logo.jpg" alt="Logo" class="w-8 h-8 rounded-lg object-cover border border-[#2A2E36]">
                    <span class="text-sm font-semibold text-white">Digital<span class="text-[#D4AF37]">Vault</span></span>
                </div>
                <p class="text-xs text-[#4A4F5A]">&copy; {{ date('Y') }} DigitalVault &bull; API <code class="text-[#D4AF37]/60 font-mono-code">{{ config('services.backend_api.base_url', env('VITE_API_BASE_URL', 'http://10.212.189.215:8000/api')) }}</code></p>
            </div>
        </div>
    </footer>

    <script>
        function checkNavbarAuth() {
            const token = localStorage.getItem('access_token');
            const authUserRaw = localStorage.getItem('auth_user');
            const authNav = document.getElementById('nav-auth-user');
            const guestNav = document.getElementById('nav-auth-guest');
            const userNameEl = document.getElementById('nav-user-name');

            if (token) {
                authNav.classList.remove('hidden'); authNav.classList.add('flex');
                guestNav.classList.add('hidden'); guestNav.classList.remove('flex');
                if (userNameEl && authUserRaw) {
                    try {
                        const user = JSON.parse(authUserRaw);
                        userNameEl.textContent = user.name || user.email || 'Pengguna';
                        const isAdmin = user.role === 'admin' || user.is_admin === true || user.is_admin === 1;
                        const adminLink = document.getElementById('nav-admin-link');
                        if (adminLink) { adminLink.classList.toggle('hidden', !isAdmin); adminLink.classList.toggle('flex', isAdmin); }
                    } catch (e) { userNameEl.textContent = 'Pengguna'; }
                }
            } else {
                authNav.classList.add('hidden'); authNav.classList.remove('flex');
                guestNav.classList.remove('hidden'); guestNav.classList.add('flex');
            }
        }

        function handleLogout() { localStorage.removeItem('access_token'); localStorage.removeItem('auth_user'); window.location.href = '/login'; }

        window.formatRupiah = function(number) {
            if (number === undefined || number === null || isNaN(Number(number))) return 'Rp 0';
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
        };

        window.getProductStock = function(product) {
            if (!product) return 0;
            const numericProps = [product.stock, product.stocks_count, product.premium_accounts_count, product.accounts_count, product.available_stock, product.ready_stock, product.stock_count, product.stok, product.sisa_stok, product.total_stock, product.qty, product.quantity];
            for (const val of numericProps) { if (val !== undefined && val !== null && val !== '' && !isNaN(Number(val))) return Number(val); }
            const arrayProps = [product.premium_accounts, product.stocks, product.accounts, product.items];
            for (const arr of arrayProps) { if (Array.isArray(arr)) { return arr.filter(item => { if (typeof item === 'object' && item !== null) { if (item.is_sold === true || item.is_sold === 1 || item.is_sold === '1') return false; if (item.status === 'sold' || item.status === 'terjual') return false; } return true; }).length; } }
            return 0;
        };

        window.getProductSold = function(product) {
            if (!product) return 0;
            const numericProps = [product.sold_count, product.sold, product.total_sold, product.terjual, product.sales_count, product.orders_count];
            for (const val of numericProps) { if (val !== undefined && val !== null && val !== '' && !isNaN(Number(val))) return Number(val); }
            const arrayProps = [product.premium_accounts, product.stocks, product.accounts, product.items];
            for (const arr of arrayProps) { if (Array.isArray(arr)) { return arr.filter(item => { if (typeof item === 'object' && item !== null) { return item.is_sold === true || item.is_sold === 1 || item.is_sold === '1' || item.status === 'sold' || item.status === 'terjual'; } return false; }).length; } }
            return 0;
        };

        window.formatProductLogoUrl = function(product) {
            if (!product) return null;
            let rawUrl = product.logo_url || product.logo || product.image_url || product.image;
            if (!rawUrl || typeof rawUrl !== 'string' || rawUrl === 'null' || rawUrl === 'undefined') return null;
            rawUrl = rawUrl.trim();
            if (!rawUrl) return null;

            // Dapatkan Origin backend API
            let backendOrigin = '';
            try {
                const metaTag = document.querySelector('meta[name="api-base-url"]');
                const apiBase = metaTag ? metaTag.getAttribute('content') : (window.api?.defaults?.baseURL || '');
                if (apiBase) {
                    const parsed = new URL(apiBase, window.location.origin);
                    backendOrigin = parsed.origin; // Contoh: "http://192.168.1.26:8000"
                }
            } catch (e) {}

            // 1. Jika rawUrl berupa relative path ("products/xxx.png" atau "/storage/products/...")
            if (!rawUrl.startsWith('http://') && !rawUrl.startsWith('https://')) {
                let cleanPath = rawUrl.replace(/^\/+/, '');
                if (!cleanPath.startsWith('storage/')) {
                    cleanPath = 'storage/' + cleanPath;
                }
                return backendOrigin ? `${backendOrigin}/${cleanPath}` : `/${cleanPath}`;
            }

            // 2. Jika rawUrl adalah URL absolut (misal "http://127.0.0.1:8000/storage/...")
            // tetapi backendOrigin berada di host/IP lain (LAN), sesuaikan ke backendOrigin
            if (backendOrigin) {
                try {
                    const urlObj = new URL(rawUrl);
                    const isLocalTarget = urlObj.hostname === 'localhost' || urlObj.hostname === '127.0.0.1';
                    const backendIsRemote = !backendOrigin.includes('localhost') && !backendOrigin.includes('127.0.0.1');
                    if (isLocalTarget && backendIsRemote) {
                        return `${backendOrigin}${urlObj.pathname}${urlObj.search}`;
                    }
                } catch (e) {}
            }

            return rawUrl;
        };

        window.showToast = function(message, type = 'success', duration = 3000) {
            let container = document.getElementById('toast-container');
            if (!container) { container = document.createElement('div'); container.id = 'toast-container'; container.className = 'fixed top-5 right-5 z-50 flex flex-col space-y-2.5 pointer-events-none max-w-sm w-full px-4'; document.body.appendChild(container); }
            const toast = document.createElement('div');
            let colorClasses = 'bg-[#12151A]/95 border-[#34D399]/30 text-[#34D399]';
            let iconSvg = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>';
            if (type === 'error') { colorClasses = 'bg-[#12151A]/95 border-red-500/30 text-red-400'; iconSvg = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>'; }
            else if (type === 'info') { colorClasses = 'bg-[#12151A]/95 border-[#D4AF37]/30 text-[#D4AF37]'; iconSvg = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>'; }
            toast.className = `pointer-events-auto flex items-center p-3.5 rounded-2xl shadow-2xl border text-xs font-medium transition-all duration-300 transform translate-y-[-10px] opacity-0 backdrop-blur-xl ${colorClasses}`;
            toast.innerHTML = `<div class="mr-2.5 shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">${iconSvg}</svg></div><div class="flex-1 text-[#E8E6E3]">${message}</div><button type="button" class="ml-2 text-[#4A4F5A] hover:text-white" onclick="this.parentElement.remove()"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>`;
            container.appendChild(toast);
            requestAnimationFrame(() => { toast.classList.remove('translate-y-[-10px]', 'opacity-0'); toast.classList.add('translate-y-0', 'opacity-100'); });
            setTimeout(() => { toast.classList.add('opacity-0', 'translate-y-[-10px]'); setTimeout(() => toast.remove(), 300); }, duration);
        };

        window.showNetworkErrorBanner = function(message) { const b = document.getElementById('global-network-error-banner'); const t = document.getElementById('global-network-error-text'); if (b) { if (t && message) t.textContent = message; b.classList.remove('hidden'); } };
        window.hideNetworkErrorBanner = function() { const b = document.getElementById('global-network-error-banner'); if (b) b.classList.add('hidden'); };
        window.addEventListener('api:offline', function(e) { window.showNetworkErrorBanner(e.detail?.message); });
        window.addEventListener('api:online', function() { window.hideNetworkErrorBanner(); });
        document.addEventListener('DOMContentLoaded', checkNavbarAuth);
    </script>

    <!-- Modals Portal (Rendered above everything at root of body) -->
    @yield('modals')
    @stack('modals')

    @stack('scripts')
</body>
</html>
