@extends('layouts.app')

@section('title', 'Katalog Akun Digital — DigitalVault')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Hero Banner -->
    <div class="relative rounded-3xl p-8 sm:p-12 mb-12 overflow-hidden border border-slate-800 bg-gradient-to-br from-slate-900/90 via-slate-900/60 to-indigo-950/40 backdrop-blur-xl shadow-2xl">
        <div class="absolute -right-10 -bottom-10 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 max-w-2xl">
            <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs font-semibold uppercase tracking-wider mb-4">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                <span>Direct Delivery Engine</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight">
                Katalog Produk & <br>
                <span class="bg-gradient-to-r from-indigo-400 via-purple-300 to-pink-400 bg-clip-text text-transparent">Penyerahan Akun Instan</span>
            </h1>
            <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed">
                Pilih akun kebutuhan Anda, lakukan checkout langsung, dan kredensial (Email & Kata Sandi) akan segera diserahkan detik ini juga.
            </p>

            <div class="mt-6 flex flex-wrap items-center gap-4 text-xs font-medium text-slate-400">
                <div class="flex items-center space-x-1.5">
                    <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <span>Garansi Akun Aktif</span>
                </div>
                <div class="flex items-center space-x-1.5">
                    <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <span>Instant Credential Reveal</span>
                </div>
                <div class="flex items-center space-x-1.5">
                    <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <span>Tersimpan di Riwayat</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Catalog Header & Search/Refresh -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold text-white tracking-tight">Daftar Produk Tersedia</h2>
            <p class="text-sm text-slate-400">Pilih produk dan nikmati kemudahan bertransaksi</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="relative w-full sm:w-64">
                <input type="text" id="search-product-input" onkeyup="filterProducts()" placeholder="Cari nama produk..."
                    class="w-full pl-9 pr-4 py-2 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <button onclick="fetchProducts()" title="Segarkan Data" class="p-2.5 rounded-xl bg-slate-900 border border-slate-700 hover:border-indigo-500 text-slate-300 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Skeletons (Loading State) -->
    <div id="product-skeletons" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @for ($i = 0; $i < 4; $i++)
        <div class="glass-card rounded-2xl p-5 border border-slate-800 animate-pulse">
            <div class="h-4 bg-slate-800 rounded-md w-1/3 mb-4"></div>
            <div class="h-6 bg-slate-800 rounded-md w-3/4 mb-3"></div>
            <div class="h-14 bg-slate-800/60 rounded-md w-full mb-4"></div>
            <div class="h-6 bg-slate-800 rounded-md w-1/2 mb-5"></div>
            <div class="h-11 bg-slate-800 rounded-xl w-full"></div>
        </div>
        @endfor
    </div>

    <!-- Empty State Container (Hidden by default) -->
    <div id="empty-state" class="hidden text-center py-20 glass-panel rounded-3xl border border-slate-800">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-slate-800/80 flex items-center justify-center text-slate-400">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
        </div>
        <h3 class="text-lg font-bold text-white">Tidak Ada Produk Ditemukan</h3>
        <p class="text-sm text-slate-400 mt-1 max-w-sm mx-auto" id="empty-state-message">
            Belum ada produk aktif di katalog atau tidak cocok dengan filter pencarian.
        </p>
        <button onclick="fetchProducts()" class="mt-5 px-4 py-2 rounded-xl text-sm font-semibold bg-slate-800 text-white hover:bg-slate-700 transition">
            Muat Ulang Katalog
        </button>
    </div>

    <!-- Product Grid Container -->
    <div id="product-grid" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"></div>
</div>

<!-- ========================================== -->
<!-- MODAL POP-UP DIRECT CHECKOUT & KREDENSIAL  -->
<!-- ========================================== -->
<div id="checkout-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center px-4 overflow-y-auto">
    <!-- Backdrop Blur with Animation -->
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-md transition-opacity duration-300" onclick="closeCheckoutModal()"></div>

    <!-- Modal Dialog Card -->
    <div class="relative max-w-lg w-full glass-panel rounded-3xl border border-slate-700/80 shadow-2xl overflow-hidden z-10 transition-all duration-300 transform scale-95 opacity-0 my-8" id="modal-container">
        
        <!-- ================================================ -->
        <!-- STATE 1: MODAL KONFIRMASI CHECKOUT               -->
        <!-- ================================================ -->
        <div id="modal-confirm-view" class="p-6 sm:p-8">
            <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Konfirmasi Checkout</h3>
                        <p class="text-xs text-slate-400">Tinjau pesanan Anda sebelum memproses</p>
                    </div>
                </div>
                <button type="button" onclick="closeCheckoutModal()" class="text-slate-400 hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Detail Produk yang akan dibeli -->
            <div class="mt-6 p-4 rounded-2xl bg-slate-900/90 border border-slate-800 space-y-3">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="text-xs font-semibold text-indigo-400 uppercase tracking-wider">Item Produk</span>
                        <h4 class="text-base font-bold text-white mt-0.5" id="modal-product-name">-</h4>
                    </div>
                    <span id="modal-product-stock-badge" class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        Stok Tersedia
                    </span>
                </div>
                <p class="text-xs text-slate-400 leading-relaxed" id="modal-product-desc">-</p>
                <div class="pt-3 border-t border-slate-800 flex justify-between items-center">
                    <span class="text-xs text-slate-400">Total Harga:</span>
                    <span class="text-xl font-extrabold text-emerald-400" id="modal-product-price">Rp 0</span>
                </div>
            </div>

            <!-- Instant Delivery Notice -->
            <div class="mt-4 p-3.5 rounded-xl bg-indigo-950/40 border border-indigo-500/30 text-indigo-200 text-xs flex items-start space-x-2.5">
                <svg class="w-5 h-5 text-indigo-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p>
                    <strong class="font-semibold text-white">Penyerahan Otomatis:</strong> Kredensial akun (Email & Kata Sandi) akan segera ditampilkan di layar ini setelah checkout berhasil.
                </p>
            </div>

            <!-- Modal Action Buttons -->
            <div class="mt-6 flex items-center justify-end space-x-3">
                <button type="button" onclick="closeCheckoutModal()"
                    class="px-5 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800/80 transition">
                    Batal
                </button>
                <button type="button" id="confirm-checkout-btn" onclick="executeCheckout()"
                    class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 shadow-lg shadow-indigo-600/30 flex items-center space-x-2 transition transform active:scale-95">
                    <span id="checkout-btn-text">Konfirmasi Beli</span>
                    <svg id="checkout-btn-spinner" class="hidden animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- ================================================ -->
        <!-- STATE 2: DETAIL PENYERAHAN AKUN (SUCCESS VIEW)   -->
        <!-- ================================================ -->
        <div id="modal-delivery-view" class="hidden p-6 sm:p-8">
            <div class="text-center pb-4 border-b border-slate-800">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center mb-3 shadow-lg shadow-emerald-500/20 animate-bounce">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-extrabold text-white">Checkout Berhasil!</h3>
                <p class="text-xs text-slate-400 mt-1">Kredensial akun produk Anda telah siap digunakan:</p>
            </div>

            <!-- Box Kredensial Akun -->
            <div class="mt-6 p-5 rounded-2xl bg-slate-900/90 border border-emerald-500/30 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-400 flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span id="delivery-product-name">Akun Produk</span>
                    </span>
                    <span class="text-[11px] font-mono-code text-slate-400" id="delivery-order-id">#ORD-XXXX</span>
                </div>

                <!-- Field Email -->
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Email / Akun Login</label>
                    <div class="flex items-center space-x-2">
                        <input type="text" id="delivery-email" readonly
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm font-mono-code text-white select-all focus:outline-none">
                        <button type="button" onclick="copySpecificField('delivery-email', 'Email akun berhasil disalin!')" title="Salin Email"
                            class="p-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </button>
                    </div>
                </div>

                <!-- Field Password -->
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Kata Sandi / Password</label>
                    <div class="flex items-center space-x-2">
                        <div class="relative w-full">
                            <input type="password" id="delivery-password" readonly
                                class="w-full pl-3.5 pr-10 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm font-mono-code text-white select-all focus:outline-none">
                            <button type="button" onclick="togglePasswordVisibility('delivery-password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                        <button type="button" onclick="copySpecificField('delivery-password', 'Password akun berhasil disalin!')" title="Salin Password"
                            class="p-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </button>
                    </div>
                </div>

                <!-- Info Catatan -->
                <div class="text-[11px] text-slate-400 bg-slate-950/60 p-3 rounded-xl border border-slate-800/80" id="delivery-notes">
                    💡 <em>Simpan kredensial ini baik-baik. Anda juga dapat selalu mengaksesnya kembali di menu <strong>Riwayat Pesanan</strong>.</em>
                </div>
            </div>

            <!-- Tombol Copy Credential Utama -->
            <div class="mt-6 space-y-3">
                <button type="button" id="copy-all-credentials-btn" onclick="copyAllCredentials()"
                    class="w-full py-3 px-4 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-lg shadow-emerald-600/30 flex items-center justify-center space-x-2 transition transform active:scale-95">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <span id="copy-btn-text">Copy Credential (Email & Password)</span>
                </button>

                <div class="flex items-center space-x-3">
                    <a href="{{ route('orders') }}"
                        class="w-1/2 py-2.5 px-3 rounded-xl text-center text-xs font-semibold text-indigo-300 hover:text-white bg-slate-900 hover:bg-slate-800 border border-slate-700/80 transition">
                        Lihat Riwayat Pesanan
                    </a>
                    <button type="button" onclick="closeCheckoutModal(true)"
                        class="w-1/2 py-2.5 px-3 rounded-xl text-center text-xs font-semibold text-slate-400 hover:text-white bg-slate-900/60 hover:bg-slate-800 border border-slate-800 transition">
                        Selesai & Belanja Lagi
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let allProducts = [];
    let selectedProduct = null;
    let deliveredCredentials = null;

    document.addEventListener('DOMContentLoaded', () => {
        fetchProducts();
    });

    /**
     * Mengambil daftar produk dari API GET /products
     */
    async function fetchProducts() {
        const skeletons = document.getElementById('product-skeletons');
        const grid = document.getElementById('product-grid');
        const emptyState = document.getElementById('empty-state');

        skeletons.classList.remove('hidden');
        grid.classList.add('hidden');
        emptyState.classList.add('hidden');

        try {
            const response = await window.api.get('/products');
            
            // Kompatibilitas dengan berbagai struktur respons backend:
            // response.data atau response.data.data atau response.data.products
            let products = [];
            if (Array.isArray(response.data)) {
                products = response.data;
            } else if (response.data && Array.isArray(response.data.data)) {
                products = response.data.data;
            } else if (response.data && Array.isArray(response.data.products)) {
                products = response.data.products;
            }

            allProducts = products;
            renderProducts(allProducts);
        } catch (error) {
            console.error('Failed to fetch products:', error);
            skeletons.classList.add('hidden');
            emptyState.classList.remove('hidden');
            document.getElementById('empty-state-message').textContent = 
                'Gagal memuat produk dari API backend (' + window.getApiBaseUrl() + '). Pastikan backend berjalan di IP LAN.';
        }
    }

    /**
     * Render daftar produk ke DOM
     */
    function renderProducts(products) {
        const skeletons = document.getElementById('product-skeletons');
        const grid = document.getElementById('product-grid');
        const emptyState = document.getElementById('empty-state');

        skeletons.classList.add('hidden');

        if (!products || products.length === 0) {
            grid.classList.add('hidden');
            emptyState.classList.remove('hidden');
            return;
        }

        emptyState.classList.add('hidden');
        grid.classList.remove('hidden');
        grid.innerHTML = '';

        products.forEach(product => {
            const stock = Number(product.stock ?? product.stock_count ?? product.stok ?? 0);
            const isAvailable = stock > 0;
            const price = Number(product.price ?? product.harga ?? 0);
            const name = product.name ?? product.title ?? product.nama ?? 'Produk Tanpa Nama';
            const desc = product.description ?? product.desc ?? product.deskripsi ?? 'Akses akun premium resmi dengan penyerahan otomatis instan.';

            const card = document.createElement('div');
            card.className = 'glass-card rounded-2xl p-6 flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-indigo-500/10 relative overflow-hidden group';

            card.innerHTML = `
                <div>
                    <!-- Badge Stok & Kategori -->
                    <div class="flex items-center justify-between mb-3.5">
                        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider flex items-center space-x-1">
                            <span class="w-1.5 h-1.5 rounded-full ${isAvailable ? 'bg-emerald-400' : 'bg-rose-400'}"></span>
                            <span>Digital Account</span>
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold ${
                            isAvailable 
                                ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' 
                                : 'bg-rose-500/10 text-rose-400 border border-rose-500/20'
                        }">
                            ${isAvailable ? `Stok: ${stock}` : 'Stok Habis'}
                        </span>
                    </div>

                    <!-- Nama Produk -->
                    <h3 class="text-lg font-bold text-white group-hover:text-indigo-300 transition-colors line-clamp-1 mb-2" title="${name}">
                        ${name}
                    </h3>

                    <!-- Deskripsi Produk -->
                    <p class="text-xs text-slate-400 leading-relaxed line-clamp-3 mb-4">
                        ${desc}
                    </p>
                </div>

                <div>
                    <!-- Harga Produk -->
                    <div class="pt-3 border-t border-slate-800/80 mb-4 flex items-baseline justify-between">
                        <span class="text-xs text-slate-400">Harga Satuan</span>
                        <span class="text-xl font-extrabold text-white tracking-tight">${window.formatRupiah(price)}</span>
                    </div>

                    <!-- Tombol Beli Sekarang -->
                    <button type="button" 
                        ${isAvailable ? `onclick="openCheckoutModal(${product.id})"` : 'disabled'}
                        class="w-full py-3 px-4 rounded-xl text-xs font-bold uppercase tracking-wider transition-all duration-200 flex items-center justify-center space-x-2 ${
                            isAvailable
                                ? 'bg-gradient-to-r from-indigo-600 via-indigo-500 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white shadow-lg shadow-indigo-600/25 active:scale-95 cursor-pointer'
                                : 'bg-slate-800/80 text-slate-500 cursor-not-allowed border border-slate-800'
                        }">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span>${isAvailable ? 'Beli Sekarang' : 'Stok Habis'}</span>
                    </button>
                </div>
            `;

            grid.appendChild(card);
        });
    }

    /**
     * Filter produk secara realtime lewat input pencarian
     */
    function filterProducts() {
        const query = document.getElementById('search-product-input').value.toLowerCase().trim();
        if (!query) {
            renderProducts(allProducts);
            return;
        }

        const filtered = allProducts.filter(p => {
            const name = (p.name || p.title || '').toLowerCase();
            const desc = (p.description || '').toLowerCase();
            return name.includes(query) || desc.includes(query);
        });

        renderProducts(filtered);
    }

    /**
     * Buka Modal Konfirmasi Checkout
     */
    function openCheckoutModal(productId) {
        // Validasi autentikasi
        if (!window.AuthStorage.isAuthenticated()) {
            window.showToast('Silakan masuk (login) terlebih dahulu untuk membeli produk.', 'warning');
            setTimeout(() => {
                window.location.href = "{{ route('login') }}";
            }, 1200);
            return;
        }

        selectedProduct = allProducts.find(p => p.id == productId);
        if (!selectedProduct) return;

        // Reset tampilan modal ke State 1: Konfirmasi
        document.getElementById('modal-confirm-view').classList.remove('hidden');
        document.getElementById('modal-delivery-view').classList.add('hidden');

        // Isi data produk
        document.getElementById('modal-product-name').textContent = selectedProduct.name || selectedProduct.title;
        document.getElementById('modal-product-desc').textContent = selectedProduct.description || 'Akun digital siap pakai.';
        document.getElementById('modal-product-price').textContent = window.formatRupiah(selectedProduct.price || selectedProduct.harga);

        const stock = Number(selectedProduct.stock ?? selectedProduct.stok ?? 0);
        const stockBadge = document.getElementById('modal-product-stock-badge');
        stockBadge.textContent = `Tersisa: ${stock} unit`;

        // Tampilkan modal
        const modal = document.getElementById('checkout-modal');
        const container = document.getElementById('modal-container');
        modal.classList.remove('hidden');
        requestAnimationFrame(() => {
            container.classList.remove('scale-95', 'opacity-0');
            container.classList.add('scale-100', 'opacity-100');
        });
    }

    /**
     * Tutup Modal Checkout
     */
    function closeCheckoutModal(shouldRefresh = false) {
        const modal = document.getElementById('checkout-modal');
        const container = document.getElementById('modal-container');

        container.classList.remove('scale-100', 'opacity-100');
        container.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            modal.classList.add('hidden');
            selectedProduct = null;
            deliveredCredentials = null;
            if (shouldRefresh) {
                fetchProducts();
            }
        }, 200);
    }

    /**
     * Eksekusi POST /checkout dengan body { "product_id": X }
     */
    async function executeCheckout() {
        if (!selectedProduct) return;

        const btn = document.getElementById('confirm-checkout-btn');
        const btnText = document.getElementById('checkout-btn-text');
        const btnSpinner = document.getElementById('checkout-btn-spinner');

        btn.disabled = true;
        btnText.textContent = 'Memproses Pesanan...';
        btnSpinner.classList.remove('hidden');

        try {
            // Tembak POST /checkout ke API Backend
            const response = await window.api.post('/checkout', {
                product_id: selectedProduct.id
            });

            // Ekstrak detail data akun dari berbagai kemungkinan respons API:
            // e.g. { data: { account_email, account_password } } atau { email, password }
            const resData = response.data?.data || response.data?.order || response.data;
            const accountEmail = resData.account_email || resData.email || resData.credential_email || selectedProduct.sample_email || 'Tidak tersedia';
            const accountPassword = resData.account_password || resData.password || resData.credential_password || selectedProduct.sample_password || '••••••••';
            const orderId = resData.order_id || resData.id || `ORD-${Date.now().toString().slice(-6)}`;

            deliveredCredentials = {
                productName: selectedProduct.name || selectedProduct.title,
                email: accountEmail,
                password: accountPassword,
                orderId: orderId
            };

            // Berhasil (200) -> Ubah modal menjadi Detail Penyerahan Akun
            showDeliveryView(deliveredCredentials);
            window.showToast('Checkout berhasil! Akun Anda telah diserahkan.', 'success');

        } catch (error) {
            console.error('Checkout error:', error);
            const status = error.response?.status;
            let errorMsg = 'Gagal memproses checkout.';

            if (status === 400) {
                errorMsg = error.response?.data?.message || 'Maaf, stok akun untuk produk ini sudah habis!';
                window.showToast(errorMsg, 'error', 5000);
            } else if (status === 401) {
                errorMsg = 'Sesi Anda telah berakhir. Silakan login kembali.';
                window.showToast(errorMsg, 'warning');
                setTimeout(() => { window.location.href = "{{ route('login') }}"; }, 1500);
            } else {
                errorMsg = error.response?.data?.message || error.message || 'Terjadi kesalahan pada server backend.';
                window.showToast(errorMsg, 'error');
            }
        } finally {
            btn.disabled = false;
            btnText.textContent = 'Konfirmasi Beli';
            btnSpinner.classList.add('hidden');
        }
    }

    /**
     * Tampilkan State 2: Detail Penyerahan Akun
     */
    function showDeliveryView(creds) {
        document.getElementById('modal-confirm-view').classList.add('hidden');
        document.getElementById('modal-delivery-view').classList.remove('hidden');

        document.getElementById('delivery-product-name').textContent = creds.productName;
        document.getElementById('delivery-order-id').textContent = `#${creds.orderId}`;
        document.getElementById('delivery-email').value = creds.email;
        document.getElementById('delivery-password').value = creds.password;
    }

    /**
     * Toggle show/hide password
     */
    function togglePasswordVisibility(id) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    /**
     * Copy field spesifik
     */
    function copySpecificField(inputId, msg) {
        const val = document.getElementById(inputId).value;
        window.copyToClipboard(val, msg);
    }

    /**
     * Copy seluruh kredensial (Email & Password terformat)
     */
    function copyAllCredentials() {
        if (!deliveredCredentials) return;
        const textToCopy = `[DigitalVault - Akun ${deliveredCredentials.productName}]\nEmail: ${deliveredCredentials.email}\nPassword: ${deliveredCredentials.password}\nOrder ID: #${deliveredCredentials.orderId}`;
        
        window.copyToClipboard(textToCopy, 'Email & Password akun berhasil disalin ke clipboard!');

        const btnText = document.getElementById('copy-btn-text');
        btnText.textContent = '✓ Tersalin ke Clipboard!';
        setTimeout(() => {
            btnText.textContent = 'Copy Credential (Email & Password)';
        }, 3000);
    }
</script>
@endpush
