@extends('layouts.app')

@section('title', 'Riwayat Pesanan — DigitalVault')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 animate-fade-in-up">
        <div>
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-[#34D399]/10 border border-[#34D399]/20 text-[#34D399] text-xs font-semibold uppercase tracking-wider mb-2">
                <span class="w-2 h-2 rounded-full bg-[#34D399]"></span><span>Area Pembeli</span>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight text-white">Riwayat Pesanan Anda</h1>
            <p class="text-sm text-[#7A7D85] mt-1">Kelola daftar transaksi Anda. Klik pada pesanan untuk menampilkan atau menyembunyikan kredensial akun.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="/" class="px-4 py-2.5 rounded-xl bg-[#12151A] border border-[#1E2228] hover:border-[#D4AF37]/30 text-[#7A7D85] hover:text-[#D4AF37] transition text-xs font-semibold flex items-center space-x-2 shadow-lg shadow-black/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg><span>Beli Akun Baru</span>
            </a>
            <button onclick="fetchOrders()" class="p-2.5 rounded-xl bg-[#12151A] border border-[#1E2228] hover:border-[#D4AF37]/30 text-[#7A7D85] hover:text-[#D4AF37] transition shadow-lg shadow-black/20" title="Muat Ulang Pesanan">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </button>
        </div>
    </div>

    <div id="orders-guest-state" class="hidden text-center py-20 card-dark rounded-3xl p-8">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-[#D4AF37]/10 border border-[#D4AF37]/20 flex items-center justify-center text-[#D4AF37]">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        </div>
        <h3 class="text-xl font-bold text-white">Sesi Login Diperlukan</h3>
        <p class="text-xs text-[#4A4F5A] mt-2 max-w-sm mx-auto">Silakan masuk dengan akun Anda untuk melihat daftar transaksi.</p>
        <div class="mt-6 flex justify-center space-x-3">
            <a href="/login" class="px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider btn-gold">Masuk Sekarang</a>
            <a href="/register" class="px-5 py-2.5 rounded-xl text-xs font-semibold bg-white/5 hover:bg-white/10 text-[#9CA0A8] border border-[#1E2228] transition">Daftar Akun Baru</a>
        </div>
    </div>

    <div id="orders-loading" class="space-y-4">
        @for ($i = 0; $i < 3; $i++)
        <div class="card-dark rounded-3xl p-6 animate-pulse">
            <div class="flex justify-between items-center mb-4"><div class="h-5 bg-[#1E2228] rounded w-1/4"></div><div class="h-5 bg-[#1E2228] rounded w-1/6"></div></div>
            <div class="h-16 bg-[#14171C] rounded-2xl w-full"></div>
        </div>
        @endfor
    </div>

    <div id="orders-empty" class="hidden text-center py-20 card-dark rounded-3xl p-8">
        <svg class="w-14 h-14 mx-auto text-[#2A2E36] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
        <h3 class="text-lg font-bold text-white">Belum Ada Transaksi</h3>
        <p class="text-xs text-[#4A4F5A] mt-1">Buka katalog untuk memilih produk favorit Anda.</p>
        <a href="/" class="mt-6 inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider btn-gold transition">
            <span>Buka Katalog Produk</span><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>
    </div>

    <div id="orders-list" class="hidden space-y-4"></div>
</div>
@endsection

@push('scripts')
<script>
    let userOrdersData = [];

    document.addEventListener('DOMContentLoaded', fetchOrders);

    async function fetchOrders() {
        const guestEl = document.getElementById('orders-guest-state');
        const loadingEl = document.getElementById('orders-loading');
        const emptyEl = document.getElementById('orders-empty');
        const listEl = document.getElementById('orders-list');
        const token = localStorage.getItem('access_token');

        if (!token) {
            loadingEl.classList.add('hidden');
            emptyEl.classList.add('hidden');
            listEl.classList.add('hidden');
            guestEl.classList.remove('hidden');
            return;
        }

        guestEl.classList.add('hidden');
        loadingEl.classList.remove('hidden');
        emptyEl.classList.add('hidden');
        listEl.classList.add('hidden');

        try {
            let response;
            try {
                response = await window.api.get('/orders');
            } catch (err) {
                if (err.response?.status === 404) {
                    response = await window.api.get('/api/orders');
                } else {
                    throw err;
                }
            }

            let orders = [];
            if (Array.isArray(response.data)) orders = response.data;
            else if (response.data && Array.isArray(response.data.data)) orders = response.data.data;
            else if (response.data && Array.isArray(response.data.orders)) orders = response.data.orders;

            userOrdersData = orders;
            renderOrdersList(userOrdersData);
        } catch (error) {
            console.error('Failed to load orders:', error);
            loadingEl.classList.add('hidden');
            if (error.response?.status === 401) {
                guestEl.classList.remove('hidden');
            } else {
                emptyEl.classList.remove('hidden');
                window.showToast('Gagal memuat riwayat pesanan.', 'error');
            }
        }
    }

    function renderOrdersList(orders) {
        const loadingEl = document.getElementById('orders-loading');
        const emptyEl = document.getElementById('orders-empty');
        const listEl = document.getElementById('orders-list');
        loadingEl.classList.add('hidden');

        if (!orders || orders.length === 0) {
            emptyEl.classList.remove('hidden');
            listEl.classList.add('hidden');
            return;
        }

        emptyEl.classList.add('hidden');
        listEl.classList.remove('hidden');
        listEl.innerHTML = '';

        orders.forEach((order, index) => {
            const orderId = order.id || order.order_id || `ORD-${1000 + index}`;
            const productName = order.product?.name || order.product_name || order.name || 'Akun Digital Premium';
            const price = order.total_amount || order.price || order.product?.price || 0;
            const priceFormatted = window.formatRupiah ? window.formatRupiah(price) : `Rp ${price}`;
            
            let dateStr = 'Baru saja';
            if (order.created_at) {
                dateStr = new Date(order.created_at).toLocaleString('id-ID', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }

            const email = order.account_email || order.email || order.credential_email || '-';
            const password = order.account_password || order.password || order.credential_password || '-';
            const passwordInputId = `pwd-field-${index}`;

            const resolvedLogoUrl = typeof window.formatProductLogoUrl === 'function' && order.product
                ? window.formatProductLogoUrl(order.product)
                : (order.product?.logo_url || order.product?.logo || order.logo_url || null);
            const initial = (productName.trim().charAt(0) || 'P').toUpperCase();

            const logoHtml = resolvedLogoUrl
                ? `<img src="${resolvedLogoUrl}" alt="${productName}" class="w-full h-full object-contain rounded-xl" onerror="this.parentElement.innerHTML='<span class=\\'text-[#D4AF37] font-bold text-sm\\'>${initial}</span>'">`
                : `<span class="text-[#D4AF37] font-bold text-sm">${initial}</span>`;

            const card = document.createElement('div');
            card.id = `order-card-${index}`;
            card.className = 'card-dark rounded-3xl p-5 sm:p-6 transition-all duration-300 hover:border-[#D4AF37]/30 animate-fade-in-up';
            card.style.animationDelay = `${index * 60}ms`;

            card.innerHTML = `
                <!-- RINGKASAN PESANAN (Klik untuk buka/tutup kredensial) -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 cursor-pointer select-none group" onclick="toggleOrderCredentials(${index})">
                    <!-- Info Produk & Order ID -->
                    <div class="flex items-center space-x-3.5 min-w-0">
                        <div class="w-12 h-12 rounded-2xl bg-[#0E1015] border border-[#1E2228] p-1.5 flex items-center justify-center shrink-0 overflow-hidden shadow-inner group-hover:border-[#D4AF37]/30 transition">
                            ${logoHtml}
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center space-x-2 mb-1">
                                <span class="text-[11px] font-mono-code text-[#D4AF37] font-bold tracking-wider px-2 py-0.5 rounded-full bg-[#D4AF37]/10 border border-[#D4AF37]/20">
                                    #${orderId}
                                </span>
                                <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-full text-[10px] font-semibold badge-available">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#34D399]"></span>
                                    <span>Selesai</span>
                                </span>
                            </div>
                            <h3 class="text-base sm:text-lg font-bold text-white truncate group-hover:text-[#D4AF37] transition">
                                ${productName}
                            </h3>
                            <p class="text-xs text-[#7A7D85] mt-0.5 flex items-center space-x-1.5">
                                <svg class="w-3.5 h-3.5 text-[#4A4F5A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>${dateStr}</span>
                            </p>
                        </div>
                    </div>

                    <!-- Total Harga & Tombol Toggle Kredensial -->
                    <div class="flex items-center justify-between lg:justify-end space-x-5 pt-3 lg:pt-0 border-t lg:border-t-0 border-[#1E2228]">
                        <div class="text-left lg:text-right">
                            <span class="text-[10px] uppercase tracking-wider text-[#7A7D85] block">Total Pembelian</span>
                            <span class="text-base sm:text-lg font-extrabold text-[#D4AF37] font-mono-code">${priceFormatted}</span>
                        </div>

                        <button type="button" id="btn-toggle-${index}" onclick="event.stopPropagation(); toggleOrderCredentials(${index})"
                            class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all duration-300 flex items-center space-x-2 bg-white/5 hover:bg-[#D4AF37]/15 text-[#D4AF37] border border-[#D4AF37]/30 hover:border-[#D4AF37]/60 shadow-lg shadow-black/20 shrink-0">
                            <svg class="w-4 h-4 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                            <span id="btn-text-${index}">Lihat Kredensial</span>
                            <svg id="chevron-${index}" class="w-4 h-4 text-[#D4AF37] transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                    </div>
                </div>

                <!-- DRAWER KREDENSIAL (Tersembunyi secara default, muncul ketika diklik) -->
                <div id="credential-drawer-${index}" class="hidden mt-5 pt-5 border-t border-[#1E2228] transition-all duration-300">
                    <div class="p-5 rounded-2xl bg-[#0E1015] border border-[#1E2228] shadow-inner space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-[#1E2228]">
                            <div class="flex items-center space-x-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#34D399] animate-pulse"></span>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-white">Kredensial Akun Resmi</h4>
                            </div>
                            <span class="text-[11px] text-[#7A7D85]">Penyerahan Otomatis &bull; Siap Digunakan</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Email / Username -->
                            <div>
                                <label class="block text-[11px] font-semibold uppercase tracking-wider text-[#7A7D85] mb-1.5 flex items-center space-x-1.5">
                                    <svg class="w-3.5 h-3.5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                                    <span>Email / Username Akun</span>
                                </label>
                                <div class="flex items-center space-x-2">
                                    <input type="text" value="${email}" readonly class="w-full px-3.5 py-2.5 rounded-xl bg-[#12151A] border border-[#1E2228] text-xs font-mono-code text-[#E8E6E3] select-all focus:outline-none focus:border-[#D4AF37]/50 transition">
                                    <button type="button" onclick="copySingleValue('${email}', 'Email')" class="p-2.5 rounded-xl bg-white/5 hover:bg-[#D4AF37]/15 text-[#7A7D85] hover:text-[#D4AF37] border border-[#1E2228] transition shrink-0" title="Salin Email">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Password Akun -->
                            <div>
                                <label class="block text-[11px] font-semibold uppercase tracking-wider text-[#7A7D85] mb-1.5 flex items-center space-x-1.5">
                                    <svg class="w-3.5 h-3.5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    <span>Password Akun</span>
                                </label>
                                <div class="flex items-center space-x-2">
                                    <div class="relative w-full">
                                        <input type="password" id="${passwordInputId}" value="${password}" readonly class="w-full pl-3.5 pr-10 py-2.5 rounded-xl bg-[#12151A] border border-[#1E2228] text-xs font-mono-code text-[#E8E6E3] select-all focus:outline-none focus:border-[#D4AF37]/50 transition">
                                        <button type="button" onclick="togglePassword('${passwordInputId}')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#7A7D85] hover:text-[#D4AF37] transition" title="Lihat / Sembunyikan Password">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </button>
                                    </div>
                                    <button type="button" onclick="copySingleValue('${password}', 'Password')" class="p-2.5 rounded-xl bg-white/5 hover:bg-[#D4AF37]/15 text-[#7A7D85] hover:text-[#D4AF37] border border-[#1E2228] transition shrink-0" title="Salin Password">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Drawer & Action -->
                        <div class="pt-3 border-t border-[#1E2228] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <p class="text-[11px] text-[#7A7D85] flex items-center space-x-1.5">
                                <svg class="w-4 h-4 text-[#D4AF37] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>Kredensial ini bersifat pribadi. Segera simpan di tempat yang aman.</span>
                            </p>
                            <button type="button" onclick="copyOrderCredentials(${index}, this)"
                                class="px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider text-[#D4AF37] hover:text-[#0B0D0F] bg-[#D4AF37]/10 hover:bg-[#D4AF37] border border-[#D4AF37]/25 transition flex items-center justify-center space-x-2 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                <span>Salin Semua Kredensial</span>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            listEl.appendChild(card);
        });
    }

    function toggleOrderCredentials(index) {
        const drawer = document.getElementById(`credential-drawer-${index}`);
        const btnText = document.getElementById(`btn-text-${index}`);
        const chevron = document.getElementById(`chevron-${index}`);
        const btn = document.getElementById(`btn-toggle-${index}`);
        const card = document.getElementById(`order-card-${index}`);

        if (!drawer) return;

        const isHidden = drawer.classList.contains('hidden');
        if (isHidden) {
            drawer.classList.remove('hidden');
            if (btnText) btnText.textContent = 'Sembunyikan';
            if (chevron) chevron.classList.add('rotate-180');
            if (btn) {
                btn.classList.add('bg-[#D4AF37]/20', 'border-[#D4AF37]/60');
                btn.classList.remove('bg-white/5');
            }
            if (card) {
                card.classList.add('border-[#D4AF37]/40');
            }
        } else {
            drawer.classList.add('hidden');
            if (btnText) btnText.textContent = 'Lihat Kredensial';
            if (chevron) chevron.classList.remove('rotate-180');
            if (btn) {
                btn.classList.remove('bg-[#D4AF37]/20', 'border-[#D4AF37]/60');
                btn.classList.add('bg-white/5');
            }
            if (card) {
                card.classList.remove('border-[#D4AF37]/40');
            }
        }
    }

    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        if (input) {
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    }

    async function copyOrderCredentials(index, btn) {
        const order = userOrdersData[index];
        if (!order) return;

        const productName = order.product?.name || order.product_name || order.name || 'Akun Digital';
        const email = order.account_email || order.email || order.credential_email || '-';
        const password = order.account_password || order.password || order.credential_password || '-';
        const text = `Akun: ${productName}\nEmail: ${email}\nPassword: ${password}`;

        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(text);
            } else {
                const textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
            }

            window.showToast('Semua kredensial berhasil disalin!', 'success');
            if (btn) {
                const orig = btn.innerHTML;
                btn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Tersalin!</span>`;
                btn.classList.add('bg-[#34D399]', 'text-black');
                setTimeout(() => {
                    btn.innerHTML = orig;
                    btn.classList.remove('bg-[#34D399]', 'text-black');
                }, 2200);
            }
        } catch (e) {
            alert('Gagal menyalin. Silakan salin manual.');
        }
    }

    async function copySingleValue(val, label) {
        try {
            await navigator.clipboard.writeText(val);
            window.showToast(`${label} berhasil disalin!`, 'success');
        } catch (e) {
            console.error(e);
        }
    }
</script>
@endpush

