<!-- MODAL CHECKOUT — DARK ELEGANT -->
<div id="checkout-modal" class="fixed inset-0 modal-overlay-layer hidden flex items-center justify-center p-4 overflow-y-auto" style="z-index: 99999;">
    <div class="fixed inset-0 bg-black/80 backdrop-blur-md transition-opacity duration-300" onclick="closeCheckoutModal()"></div>
    <div id="checkout-modal-container" class="relative max-w-lg w-full bg-[#12151A] border border-[#1E2228] rounded-3xl shadow-2xl shadow-black/60 overflow-hidden z-10 transition-all duration-300 transform scale-95 opacity-0 my-8">
        
        <!-- STATE 1: KONFIRMASI -->
        <div id="modal-state-confirm" class="p-6 sm:p-8">
            <div class="flex items-center justify-between pb-4 border-b border-[#1E2228]">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-[#D4AF37]/10 border border-[#D4AF37]/20 text-[#D4AF37] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Konfirmasi Checkout</h3>
                        <p class="text-xs text-[#4A4F5A]">Pastikan detail produk sudah benar</p>
                    </div>
                </div>
                <button type="button" onclick="closeCheckoutModal()" class="text-[#4A4F5A] hover:text-white transition"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <div class="mt-6 p-4 rounded-2xl bg-[#0E1015] border border-[#1E2228] space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center space-x-3 overflow-hidden">
                        <div id="checkout-product-logo-container" class="w-12 h-12 rounded-xl bg-[#12151A] border border-[#1E2228] p-1 flex items-center justify-center shrink-0 overflow-hidden">
                            <img id="checkout-product-logo-img" src="" alt="Product Logo" class="w-full h-full object-contain hidden" onerror="this.classList.add('hidden'); document.getElementById('checkout-product-logo-fallback').classList.remove('hidden');">
                            <span id="checkout-product-logo-fallback" class="text-sm font-bold text-[#D4AF37]">P</span>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-base font-bold text-white truncate" id="checkout-product-title">-</h4>
                            <span class="text-[10px] text-[#4A4F5A] uppercase tracking-wider">Akun Premium</span>
                        </div>
                    </div>
                    <span id="checkout-product-stock-badge" class="px-2.5 py-0.5 text-xs font-semibold rounded-full badge-available shrink-0">Tersedia</span>
                </div>
                <p class="text-xs text-[#4A4F5A] leading-relaxed line-clamp-2" id="checkout-product-desc">-</p>
                <div class="pt-3 border-t border-[#1E2228] flex justify-between items-center">
                    <span class="text-xs text-[#4A4F5A]">Total Pembayaran:</span>
                    <span class="text-xl font-extrabold text-[#D4AF37]" id="checkout-product-price">Rp 0</span>
                </div>
            </div>
            <div class="mt-4 p-3 rounded-xl bg-[#D4AF37]/5 border border-[#D4AF37]/15 text-[#D4AF37] text-xs flex items-center space-x-2">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="text-[#9CA0A8]">Email dan kata sandi akun akan langsung diserahkan setelah pembayaran berhasil.</span>
            </div>
            <div class="mt-6 flex items-center justify-end space-x-3">
                <button type="button" onclick="closeCheckoutModal()" class="px-4 py-2.5 rounded-xl text-xs font-medium text-[#4A4F5A] hover:text-white hover:bg-white/5 transition">Batal</button>
                <button type="button" id="btn-bayar-sekarang" onclick="handlePayCheckout()" class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider btn-gold flex items-center space-x-2">
                    <span id="btn-bayar-text">Bayar Sekarang</span>
                    <svg id="btn-bayar-spinner" class="hidden animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </button>
            </div>
        </div>

        <!-- STATE 2: SUKSES -->
        <div id="modal-state-success" class="hidden p-6 sm:p-8">
            <div class="text-center pb-4 border-b border-[#1E2228]">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-[#34D399]/10 border border-[#34D399]/20 text-[#34D399] flex items-center justify-center mb-3 shadow-lg shadow-[#34D399]/5">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h3 class="text-2xl font-extrabold text-white">Pembayaran Sukses!</h3>
                <p class="text-xs text-[#4A4F5A] mt-1">Kredensial akun premium Anda:</p>
            </div>
            <div class="mt-6 p-5 rounded-2xl bg-[#0E1015] border border-[#34D399]/15 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#34D399] flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#34D399] animate-pulse"></span>
                        <span id="delivered-product-name">Akun Premium</span>
                    </span>
                    <span class="text-[11px] font-mono-code text-[#4A4F5A]" id="delivered-order-badge">DELIVERED</span>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-[#4A4F5A] mb-1">Email Akun</label>
                    <div class="flex items-center space-x-2">
                        <input type="text" id="delivered-email" readonly class="w-full px-3.5 py-2.5 rounded-xl bg-[#12151A] border border-[#1E2228] text-sm font-mono-code text-[#E8E6E3] select-all focus:outline-none focus:border-[#D4AF37]">
                        <button type="button" onclick="copySpecificInput('delivered-email', this)" class="p-2.5 rounded-xl bg-white/5 hover:bg-[#D4AF37]/10 text-[#7A7D85] hover:text-[#D4AF37] transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg></button>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-[#4A4F5A] mb-1">Password Akun</label>
                    <div class="flex items-center space-x-2">
                        <div class="relative w-full">
                            <input type="password" id="delivered-password" readonly class="w-full pl-3.5 pr-10 py-2.5 rounded-xl bg-[#12151A] border border-[#1E2228] text-sm font-mono-code text-[#E8E6E3] select-all focus:outline-none focus:border-[#D4AF37]">
                            <button type="button" onclick="toggleDeliveredPassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#4A4F5A] hover:text-white"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg></button>
                        </div>
                        <button type="button" onclick="copySpecificInput('delivered-password', this)" class="p-2.5 rounded-xl bg-white/5 hover:bg-[#D4AF37]/10 text-[#7A7D85] hover:text-[#D4AF37] transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg></button>
                    </div>
                </div>
                <div class="text-[11px] text-[#4A4F5A] bg-white/[0.03] p-2.5 rounded-xl border border-[#1E2228]">💡 Simpan kredensial ini. Anda juga dapat melihatnya di <strong class="text-[#D4AF37]">Riwayat Pesanan</strong>.</div>
            </div>
            <div class="mt-6 space-y-3">
                <button type="button" id="btn-copy-credential" onclick="copyDeliveredCredential(this)" class="w-full py-3.5 px-4 rounded-xl text-xs font-bold uppercase tracking-wider text-[#0B0D0F] bg-gradient-to-r from-[#34D399] to-[#059669] hover:from-[#059669] hover:to-[#34D399] shadow-lg shadow-[#34D399]/15 flex items-center justify-center space-x-2 transition transform active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    <span id="btn-copy-text">Copy Credential</span>
                </button>
                <div class="flex items-center space-x-3">
                    <a href="/orders" class="w-1/2 py-2.5 px-3 rounded-xl text-center text-xs font-semibold text-[#D4AF37] hover:text-[#0B0D0F] bg-[#D4AF37]/10 hover:bg-[#D4AF37] border border-[#D4AF37]/20 transition">Riwayat Pesanan</a>
                    <button type="button" onclick="closeCheckoutModal(true)" class="w-1/2 py-2.5 px-3 rounded-xl text-center text-xs font-semibold text-[#4A4F5A] hover:text-white bg-white/5 hover:bg-white/10 border border-[#1E2228] transition">Tutup & Selesai</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let currentSelectedProduct = null;

    function openCheckoutModal(product) {
        currentSelectedProduct = product;
        document.getElementById('modal-state-confirm').classList.remove('hidden');
        document.getElementById('modal-state-success').classList.add('hidden');
        document.getElementById('checkout-product-title').textContent = product.name || product.title;
        document.getElementById('checkout-product-desc').textContent = product.description || 'Akun digital premium siap pakai.';
        document.getElementById('checkout-product-price').textContent = window.formatRupiah ? window.formatRupiah(product.price) : `Rp ${product.price}`;
        const stock = typeof window.getProductStock === 'function' ? window.getProductStock(product) : Number(product.available_stock ?? product.stock ?? 0);
        document.getElementById('checkout-product-stock-badge').textContent = `Tersisa: ${stock} unit`;

        // Render logo or fallback initial
        const logoImg = document.getElementById('checkout-product-logo-img');
        const logoFallback = document.getElementById('checkout-product-logo-fallback');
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

        const modal = document.getElementById('checkout-modal');
        const container = document.getElementById('checkout-modal-container');
        modal.classList.remove('hidden');
        requestAnimationFrame(() => { container.classList.remove('scale-95', 'opacity-0'); container.classList.add('scale-100', 'opacity-100'); });
    }

    function closeCheckoutModal(shouldRefresh = false) {
        const modal = document.getElementById('checkout-modal'); const container = document.getElementById('checkout-modal-container');
        container.classList.remove('scale-100', 'opacity-100'); container.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { modal.classList.add('hidden'); currentSelectedProduct = null; if (shouldRefresh && typeof window.fetchProducts === 'function') window.fetchProducts(); }, 200);
    }

    function toggleDeliveredPassword() { const i = document.getElementById('delivered-password'); i.type = i.type === 'password' ? 'text' : 'password'; }

    async function copyDeliveredCredential(btn) {
        const email = document.getElementById('delivered-email').value; const password = document.getElementById('delivered-password').value;
        const productName = document.getElementById('delivered-product-name').textContent;
        const text = `Akun: ${productName}\nEmail: ${email}\nPassword: ${password}`;
        try { await navigator.clipboard.writeText(text); window.showToast('Berhasil disalin ke clipboard!', 'success');
            const orig = btn.innerHTML; btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Credential Tersalin!</span>';
            setTimeout(() => { btn.innerHTML = orig; }, 3000);
        } catch (e) { alert('Silakan salin teks secara manual.'); }
    }

    async function copySpecificInput(inputId, btn) {
        const text = document.getElementById(inputId).value;
        try { await navigator.clipboard.writeText(text); window.showToast('Berhasil disalin!', 'success');
            const orig = btn.innerHTML; btn.innerHTML = '<svg class="w-4 h-4 text-[#34D399]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
            setTimeout(() => { btn.innerHTML = orig; }, 2000);
        } catch (e) { console.error(e); }
    }
</script>
