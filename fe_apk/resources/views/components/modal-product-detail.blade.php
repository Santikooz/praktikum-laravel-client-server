<!-- MODAL DETAIL PRODUK — DAPAT DIAKSES OLEH SIAPA SAJA TANPA LOGIN -->
<div id="product-detail-modal" class="fixed inset-0 modal-overlay-layer hidden overflow-y-auto" style="z-index: 99999;">
    <!-- Backdrop Blur Gelap Menutupi Seluruh Layar Termasuk Navbar -->
    <div class="fixed inset-0 bg-black/80 backdrop-blur-md transition-opacity duration-300" onclick="closeProductDetailModal()"></div>

    <!-- Wrapper yang memastikan modal berada di tengah secara aman -->
    <div class="min-h-full flex items-center justify-center p-4 sm:p-6 relative z-10">
        <!-- Modal Dialog Box -->
        <div id="product-detail-modal-container" class="relative max-w-lg w-full bg-[#12151A] border border-[#1E2228] rounded-3xl shadow-2xl shadow-black/90 overflow-hidden transition-all duration-300 transform scale-95 opacity-0 flex flex-col max-h-[calc(100vh-3rem)] text-left">
            
            <!-- Header Modal (Sticky Top) -->
            <div class="shrink-0 p-5 sm:p-6 border-b border-[#1E2228] bg-[#12151A] flex items-center justify-between gap-3">
                <div class="flex items-center space-x-3.5 min-w-0">
                    <!-- Logo Container -->
                    <div id="detail-logo-container" class="w-12 h-12 rounded-2xl bg-[#0E1015] border border-[#1E2228] p-1.5 flex items-center justify-center overflow-hidden shrink-0 shadow-inner">
                        <img id="detail-product-logo-img" src="" alt="Logo Produk" class="w-full h-full object-contain rounded-xl hidden" onerror="this.classList.add('hidden'); document.getElementById('detail-product-logo-fallback').classList.remove('hidden');">
                        <div id="detail-product-logo-fallback" class="w-full h-full rounded-xl bg-[#D4AF37]/10 flex items-center justify-center text-[#D4AF37] font-bold text-base">P</div>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center space-x-2 mb-1">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#D4AF37]/10 text-[#D4AF37] border border-[#D4AF37]/20">Akun Premium</span>
                            <span id="detail-product-stock-badge" class="px-2 py-0.5 rounded-full text-[10px] font-semibold badge-available">Tersedia</span>
                        </div>
                        <h3 class="text-base sm:text-lg font-extrabold text-white truncate" id="detail-product-title">-</h3>
                    </div>
                </div>
                <button type="button" onclick="closeProductDetailModal()" class="p-2 rounded-xl text-[#7A7D85] hover:text-white bg-white/5 hover:bg-white/10 transition shrink-0" title="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Body Modal (Scrollable Content) -->
            <div class="flex-1 overflow-y-auto p-5 sm:p-6 space-y-5 overscroll-contain">
                <!-- Harga & Status Persediaan -->
                <div class="grid grid-cols-2 gap-4 p-4 rounded-2xl bg-[#0E1015] border border-[#1E2228]">
                    <div>
                        <span class="text-xs text-[#4A4F5A] block mb-0.5">Harga Produk</span>
                        <span class="text-xl sm:text-2xl font-extrabold text-[#D4AF37] tracking-tight font-mono-code" id="detail-product-price">Rp 0</span>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-[#4A4F5A] block mb-0.5">Persediaan Stok</span>
                        <div class="flex items-center justify-end space-x-1.5 mt-1">
                            <span class="w-2 h-2 rounded-full bg-[#34D399] animate-pulse"></span>
                            <span class="text-xs font-bold text-white font-mono-code" id="detail-product-stock-count">0 Akun Siap Serah</span>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi Lengkap Produk -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#9CA0A8] mb-2 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Deskripsi & Spesifikasi Produk</span>
                    </h4>
                    <div class="p-4 rounded-2xl bg-[#0E1015]/60 border border-[#1E2228] text-xs text-[#E8E6E3] leading-relaxed whitespace-pre-line" id="detail-product-description">
                        -
                    </div>
                </div>

                <!-- Benefit & Garansi -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#9CA0A8] mb-2.5">Keunggulan Layanan</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                        <div class="p-3 rounded-xl bg-white/[0.02] border border-[#1E2228] flex items-center space-x-2.5">
                            <div class="w-7 h-7 rounded-lg bg-[#34D399]/10 text-[#34D399] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div>
                                <span class="font-bold text-white block">Penyerahan Instan</span>
                                <span class="text-[11px] text-[#4A4F5A]">Langsung terima kredensial</span>
                            </div>
                        </div>
                        <div class="p-3 rounded-xl bg-white/[0.02] border border-[#1E2228] flex items-center space-x-2.5">
                            <div class="w-7 h-7 rounded-lg bg-[#D4AF37]/10 text-[#D4AF37] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <div>
                                <span class="font-bold text-white block">Garansi Resmi</span>
                                <span class="text-[11px] text-[#4A4F5A]">Akun aktif terverifikasi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Modal Aksi (Sticky Bottom) -->
            <div class="shrink-0 p-4 sm:p-5 border-t border-[#1E2228] bg-[#0E1015] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <button type="button" onclick="closeProductDetailModal()" class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold text-[#4A4F5A] hover:text-white hover:bg-white/5 transition text-center">
                    Tutup
                </button>
                <div id="detail-action-container" class="w-full sm:w-auto">
                    <!-- Tombol aksi akan disesuaikan secara dinamis oleh JavaScript -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let currentDetailProduct = null;

    function openProductDetailModal(productId) {
        const product = (typeof productsList !== 'undefined') ? productsList.find(p => p.id == productId) : null;
        if (!product) return;
        currentDetailProduct = product;

        const modal = document.getElementById('product-detail-modal');
        const container = document.getElementById('product-detail-modal-container');
        if (!modal || !container) return;

        // Set Data
        document.getElementById('detail-product-title').textContent = product.name || product.title || 'Akun Digital';
        document.getElementById('detail-product-description').textContent = product.description || 'Tidak ada keterangan detail untuk produk ini.';
        document.getElementById('detail-product-price').textContent = window.formatRupiah ? window.formatRupiah(product.price) : `Rp ${product.price}`;

        const stock = typeof window.getProductStock === 'function' ? window.getProductStock(product) : Number(product.available_stock ?? product.stock ?? 0);
        const isAvailable = stock > 0;

        const stockBadge = document.getElementById('detail-product-stock-badge');
        const stockCount = document.getElementById('detail-product-stock-count');
        if (stockBadge) {
            stockBadge.textContent = isAvailable ? `Tersedia (${stock})` : 'Stok Habis';
            stockBadge.className = `px-2.5 py-0.5 rounded-full text-[10px] font-semibold ${isAvailable ? 'badge-available' : 'badge-empty'}`;
        }
        if (stockCount) {
            stockCount.textContent = `${stock} Akun Siap Serah`;
        }

        // Logo
        const logoImg = document.getElementById('detail-product-logo-img');
        const logoFallback = document.getElementById('detail-product-logo-fallback');
        const initial = ((product.name || product.title || 'P').trim().charAt(0) || 'P').toUpperCase();
        const resolvedLogoUrl = typeof window.formatProductLogoUrl === 'function' 
            ? window.formatProductLogoUrl(product) 
            : (product.logo_url || product.logo || null);

        if (resolvedLogoUrl) {
            logoImg.src = resolvedLogoUrl;
            logoImg.classList.remove('hidden');
            logoFallback.classList.add('hidden');
        } else {
            logoImg.classList.add('hidden');
            logoFallback.textContent = initial;
            logoFallback.classList.remove('hidden');
        }

        // Tombol Aksi: Tampilkan tombol beli/login yang ramah
        const token = localStorage.getItem('access_token');
        const actionContainer = document.getElementById('detail-action-container');
        if (actionContainer) {
            if (!isAvailable) {
                actionContainer.innerHTML = `
                    <button type="button" disabled class="w-full sm:w-auto px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-[#1E2228] text-[#4A4F5A] cursor-not-allowed border border-[#1E2228]">
                        Stok Sedang Habis
                    </button>`;
            } else if (token) {
                actionContainer.innerHTML = `
                    <button type="button" onclick="closeProductDetailModal(); handleBuyButtonClick(${product.id});" class="w-full sm:w-auto px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider btn-gold flex items-center justify-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        <span>Lanjut Beli Sekarang</span>
                    </button>`;
            } else {
                actionContainer.innerHTML = `
                    <button type="button" onclick="closeProductDetailModal(); handleBuyButtonClick(${product.id});" class="w-full sm:w-auto px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider btn-gold flex items-center justify-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                        <span>Login untuk Membeli</span>
                    </button>`;
            }
        }

        // Tampilkan Modal dengan animasi scale
        modal.classList.remove('hidden');
        requestAnimationFrame(() => {
            container.classList.remove('scale-95', 'opacity-0');
            container.classList.add('scale-100', 'opacity-100');
        });
    }

    function closeProductDetailModal() {
        const modal = document.getElementById('product-detail-modal');
        const container = document.getElementById('product-detail-modal-container');
        if (!modal || !container) return;
        container.classList.remove('scale-100', 'opacity-100');
        container.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            currentDetailProduct = null;
        }, 200);
    }
</script>
