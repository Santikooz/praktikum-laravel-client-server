@extends('layouts.app')

@section('title', 'Katalog Produk — DigitalVault')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- ===== HERO SECTION ===== -->
    <div class="mb-12 animate-fade-in-up">
        <div class="card-dark rounded-3xl p-8 sm:p-10 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-72 h-72 bg-[#D4AF37]/[0.04] rounded-full blur-[100px] -translate-y-1/3 translate-x-1/4 pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-[#D4AF37]/[0.03] rounded-full blur-[80px] translate-y-1/3 -translate-x-1/4 pointer-events-none"></div>
            
            <div class="relative flex flex-col md:flex-row items-center gap-8">
                <div class="shrink-0">
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl overflow-hidden border-2 border-[#2A2E36] shadow-2xl shadow-black/50 animate-float ring-1 ring-[#D4AF37]/10">
                        <img src="/logo.jpg" alt="DigitalVault Logo" class="w-full h-full object-cover">
                    </div>
                </div>
                <div class="text-center md:text-left flex-1">
                    <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-[#34D399]/10 border border-[#34D399]/20 text-[#34D399] text-xs font-semibold uppercase tracking-wider mb-3">
                        <span class="w-2 h-2 rounded-full bg-[#34D399] animate-pulse"></span>
                        <span>API Connected</span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white leading-tight">
                        Katalog Akun Digital <span class="text-[#D4AF37]">Premium</span>
                    </h1>
                    <p class="text-sm text-[#7A7D85] mt-2 max-w-lg">Pilih produk dan dapatkan kredensial akun instan. Semua akun terverifikasi dan siap digunakan.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div class="flex items-center space-x-3 w-full sm:w-auto">
            <div class="relative flex-1 sm:w-80">
                <input type="text" id="product-search-input" oninput="filterProductsRealtime()" placeholder="Cari nama produk..."
                    class="w-full pl-10 pr-4 py-3 rounded-2xl input-dark text-sm">
                <svg class="w-4 h-4 text-[#4A4F5A] absolute left-3.5 top-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <button onclick="fetchProducts()" class="p-3 rounded-2xl bg-[#12151A] border border-[#1E2228] hover:border-[#D4AF37]/30 text-[#7A7D85] hover:text-[#D4AF37] transition shadow-lg shadow-black/20 shrink-0" title="Segarkan Data">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </button>
        </div>
    </div>

    <!-- Skeletons -->
    <div id="catalog-loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @for ($i = 0; $i < 4; $i++)
        <div class="card-dark rounded-2xl p-6 animate-pulse">
            <div class="h-4 bg-[#1E2228] rounded w-1/3 mb-4"></div>
            <div class="h-6 bg-[#1E2228] rounded w-3/4 mb-3"></div>
            <div class="h-12 bg-[#14171C] rounded w-full mb-4"></div>
            <div class="h-6 bg-[#1E2228] rounded w-1/2 mb-5"></div>
            <div class="h-11 bg-[#1E2228] rounded-xl w-full"></div>
        </div>
        @endfor
    </div>

    <!-- Empty State -->
    <div id="catalog-empty" class="hidden text-center py-20 card-dark rounded-3xl p-8">
        <svg class="w-12 h-12 mx-auto text-[#2A2E36] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
        <h3 class="text-base font-bold text-white">Tidak ada produk ditemukan</h3>
        <p class="text-xs text-[#4A4F5A] mt-1" id="catalog-empty-msg">Tidak ada produk yang cocok dengan pencarian Anda.</p>
    </div>

    <div id="catalog-grid" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"></div>
</div>
@endsection

@section('modals')
    @include('components.modal-product-detail')
    @include('components.modal-checkout')
@endsection


@push('scripts')
<script>
    let productsList = [];

    async function fetchProducts() {
        const loadingEl = document.getElementById('catalog-loading');
        const gridEl = document.getElementById('catalog-grid');
        const emptyEl = document.getElementById('catalog-empty');
        loadingEl.classList.remove('hidden'); gridEl.classList.add('hidden'); emptyEl.classList.add('hidden');
        try {
            const response = await window.api.get('/products');
            let products = [];
            if (Array.isArray(response.data)) products = response.data;
            else if (response.data && Array.isArray(response.data.data)) products = response.data.data;
            else if (response.data && Array.isArray(response.data.products)) products = response.data.products;
            productsList = products;
            renderProductGrid(productsList);
            checkPendingPurchaseIntent();
        } catch (error) {
            console.error('Error fetching products:', error);
            loadingEl.classList.add('hidden'); emptyEl.classList.remove('hidden');
            document.getElementById('catalog-empty-msg').textContent = 'Gagal terhubung ke API backend (' + (window.api?.defaults?.baseURL || '') + '). Pastikan backend aktif.';
        }
    }

    function renderProductGrid(products) {
        const loadingEl = document.getElementById('catalog-loading');
        const gridEl = document.getElementById('catalog-grid');
        const emptyEl = document.getElementById('catalog-empty');
        loadingEl.classList.add('hidden');
        if (!products || products.length === 0) { emptyEl.classList.remove('hidden'); gridEl.classList.add('hidden'); return; }
        emptyEl.classList.add('hidden'); gridEl.classList.remove('hidden'); gridEl.innerHTML = '';

        products.forEach((product, idx) => {
            const stock = typeof window.getProductStock === 'function' ? window.getProductStock(product) : Number(product.available_stock ?? product.stock ?? 0);
            const isAvailable = stock > 0;
            const priceFormatted = window.formatRupiah ? window.formatRupiah(product.price) : `Rp ${product.price}`;
            const name = product.name || product.title || 'Akun Digital';
            const description = product.description || 'Akun premium resmi dengan garansi aktif dan penyerahan otomatis.';

            const initial = (name.trim().charAt(0) || 'P').toUpperCase();
            const resolvedLogoUrl = typeof window.formatProductLogoUrl === 'function' 
                ? window.formatProductLogoUrl(product) 
                : (product.logo_url || product.logo || null);

            const logoHtml = resolvedLogoUrl
                ? `<div class="w-12 h-12 rounded-2xl bg-[#0E1015] border border-[#1E2228] p-1 flex items-center justify-center overflow-hidden shrink-0 group-hover:border-[#D4AF37]/40 transition shadow-inner">
                    <img src="${resolvedLogoUrl}" alt="${name}" class="w-full h-full object-contain rounded-xl" 
                         onerror="console.warn('Gagal memuat logo produk #${product.id}:', this.src); this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                    <div class="hidden w-full h-full rounded-xl bg-[#D4AF37]/10 flex items-center justify-center text-[#D4AF37] font-bold text-sm">${initial}</div>
                   </div>`
                : `<div class="w-12 h-12 rounded-2xl bg-[#0E1015] border border-[#1E2228] flex items-center justify-center text-[#4A4F5A] shrink-0 group-hover:border-[#D4AF37]/30 group-hover:text-[#D4AF37] transition" title="Digital Item">
                    <svg class="w-6 h-6 text-[#3E434D] group-hover:text-[#D4AF37] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                   </div>`;

            const card = document.createElement('div');
            card.className = 'card-dark rounded-2xl p-6 flex flex-col justify-between group animate-fade-in-up transition-all hover:border-[#D4AF37]/30 hover:shadow-xl hover:shadow-black/50';
            card.style.animationDelay = `${idx * 80}ms`;
            card.innerHTML = `
                <div class="cursor-pointer" onclick="openProductDetailModal(${product.id})" title="Klik untuk melihat detail lengkap produk">
                    <div class="flex items-start justify-between gap-3 mb-4">
                        ${logoHtml}
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold ${isAvailable ? 'badge-available' : 'badge-empty'} shrink-0">
                            ${isAvailable ? `Sisa: ${stock}` : 'Stok Habis'}
                        </span>
                    </div>
                    <div class="flex items-center space-x-1.5 mb-1.5">
                        <span class="w-1.5 h-1.5 rounded-full ${isAvailable ? 'bg-[#34D399]' : 'bg-red-500'}"></span>
                        <span class="text-[10px] font-semibold text-[#4A4F5A] uppercase tracking-wider">Akun Premium</span>
                    </div>
                    <h3 class="text-base font-bold text-white group-hover:text-[#D4AF37] transition-colors line-clamp-1 mb-2" title="${name}">${name}</h3>
                    <p class="text-xs text-[#4A4F5A] leading-relaxed line-clamp-2 mb-3">${description}</p>
                    <div class="inline-flex items-center space-x-1 text-[11px] text-[#D4AF37] group-hover:underline mb-4 font-medium">
                        <span>Lihat detail & spesifikasi</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </div>
                </div>
                <div>
                    <div class="pt-3 border-t border-[#1E2228] mb-3 flex items-baseline justify-between">
                        <span class="text-xs text-[#4A4F5A]">Harga</span>
                        <span class="text-xl font-extrabold text-white tracking-tight font-mono-code">${priceFormatted}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" onclick="openProductDetailModal(${product.id})"
                            class="py-2.5 px-3 rounded-xl text-xs font-semibold text-[#E8E6E3] bg-[#12151A] hover:bg-white/5 border border-[#1E2228] hover:border-[#D4AF37]/40 transition flex items-center justify-center space-x-1.5">
                            <svg class="w-3.5 h-3.5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <span>Detail</span>
                        </button>
                        <button type="button" ${isAvailable ? `onclick="handleBuyButtonClick(${product.id})"` : 'disabled'}
                            class="py-2.5 px-3 rounded-xl text-xs font-bold uppercase tracking-wider transition-all duration-200 flex items-center justify-center space-x-1.5 ${isAvailable ? 'btn-gold cursor-pointer' : 'bg-[#1E2228] text-[#4A4F5A] cursor-not-allowed border border-[#1E2228]'}">
                            ${isAvailable ? '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg><span>Beli</span>' : '<span>Habis</span>'}
                        </button>
                    </div>
                </div>`;
            gridEl.appendChild(card);
        });
    }

    function filterProductsRealtime() {
        const query = document.getElementById('product-search-input')?.value.toLowerCase().trim() || '';
        if (!query) { renderProductGrid(productsList); return; }
        const filtered = productsList.filter(p => { const n = (p.name||p.title||'').toLowerCase(); const d = (p.description||'').toLowerCase(); return n.includes(query)||d.includes(query); });
        renderProductGrid(filtered);
    }

    function handleBuyButtonClick(productId) {
        const token = localStorage.getItem('access_token');
        if (!token) { sessionStorage.setItem('pending_checkout_product_id', productId); window.showToast('Silakan login terlebih dahulu untuk melanjutkan pembelian.', 'info'); setTimeout(() => { window.location.href = `/login?redirect=checkout&product_id=${productId}`; }, 600); return; }
        const product = productsList.find(p => p.id == productId);
        if (product) openCheckoutModal(product);
    }

    function checkPendingPurchaseIntent() {
        const token = localStorage.getItem('access_token'); if (!token) return;
        const pendingId = sessionStorage.getItem('pending_checkout_product_id');
        if (pendingId) { sessionStorage.removeItem('pending_checkout_product_id'); const tp = productsList.find(p => p.id == pendingId); const cs = typeof window.getProductStock==='function'?window.getProductStock(tp):Number(tp?.available_stock??tp?.stock??0); if (tp && cs > 0) { setTimeout(() => { openCheckoutModal(tp); window.showToast(`Melanjutkan pembelian untuk ${tp.name||tp.title}`, 'info'); }, 300); } }
    }

    async function handlePayCheckout() {
        if (!currentSelectedProduct) return;
        const btn = document.getElementById('btn-bayar-sekarang'); const btnText = document.getElementById('btn-bayar-text'); const btnSpinner = document.getElementById('btn-bayar-spinner');
        btn.disabled = true; btnText.textContent = 'Memproses...'; btnSpinner.classList.remove('hidden');
        try {
            const response = await window.api.post('/checkout', { product_id: currentSelectedProduct.id });
            const data = response.data?.data || response.data?.order || response.data || {};
            const email = data.account_email || data.email || 'akun@domain.com';
            const password = data.account_password || data.password || 'pass12345';
            const orderId = data.order_id || data.id || 'ORD-' + Date.now().toString().slice(-4);
            document.getElementById('modal-state-confirm').classList.add('hidden');
            document.getElementById('modal-state-success').classList.remove('hidden');
            document.getElementById('delivered-product-name').textContent = currentSelectedProduct.name || currentSelectedProduct.title;
            document.getElementById('delivered-order-badge').textContent = `ORDER #${orderId}`;
            document.getElementById('delivered-email').value = email;
            document.getElementById('delivered-password').value = password;
        } catch (error) {
            console.error('Checkout error:', error);
            const status = error.response?.status;
            if (status === 400) { window.showToast(error.response?.data?.message || 'Stok habis!', 'error'); }
            else if (status === 401) { window.showToast('Sesi login berakhir. Silakan login kembali.', 'error'); setTimeout(() => { window.location.href = '/login'; }, 1000); }
            else { window.showToast(error.response?.data?.message || 'Terjadi kesalahan.', 'error'); }
        } finally { btn.disabled = false; btnText.textContent = 'Bayar Sekarang'; btnSpinner.classList.add('hidden'); }
    }

    document.addEventListener('DOMContentLoaded', fetchProducts);
</script>
@endpush
