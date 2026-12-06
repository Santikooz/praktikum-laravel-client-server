@extends('layouts.app')

@section('title', 'Riwayat Pesanan & Kredensial Akun — DigitalVault')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Data Tersimpan Aman</span>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight text-white">Riwayat Pesanan Anda</h1>
            <p class="text-sm text-slate-400 mt-1">Daftar transaksi dan kredensial akun digital yang telah Anda miliki</p>
        </div>

        <div class="flex items-center space-x-3">
            <a href="{{ route('catalog') }}" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-300 hover:text-white bg-slate-900 border border-slate-700/80 hover:border-slate-600 transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Beli Akun Lain</span>
            </a>
            <button onclick="fetchOrders()" title="Muat Ulang Pesanan" class="p-2.5 rounded-xl bg-slate-900 border border-slate-700/80 hover:border-indigo-500 text-slate-300 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </button>
        </div>
    </div>

    <!-- Login Required Notice (Hidden if logged in) -->
    <div id="unauth-state" class="hidden text-center py-20 glass-panel rounded-3xl border border-slate-800">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-white">Silakan Masuk Terlebih Dahulu</h3>
        <p class="text-sm text-slate-400 mt-2 max-w-sm mx-auto">
            Riwayat pesanan dan kredensial akun hanya dapat diakses setelah Anda masuk ke akun.
        </p>
        <div class="mt-6 flex justify-center space-x-3">
            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition">
                Masuk Sekarang
            </a>
            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition">
                Daftar Akun Baru
            </a>
        </div>
    </div>

    <!-- Skeletons (Loading State) -->
    <div id="orders-skeletons" class="space-y-4">
        @for ($i = 0; $i < 3; $i++)
        <div class="glass-card rounded-2xl p-6 border border-slate-800 animate-pulse">
            <div class="flex justify-between items-center mb-4">
                <div class="h-5 bg-slate-800 rounded w-1/4"></div>
                <div class="h-5 bg-slate-800 rounded w-1/6"></div>
            </div>
            <div class="h-20 bg-slate-800/60 rounded-xl w-full"></div>
        </div>
        @endfor
    </div>

    <!-- Empty State (No Orders) -->
    <div id="empty-orders-state" class="hidden text-center py-20 glass-panel rounded-3xl border border-slate-800">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-slate-800/80 flex items-center justify-center text-slate-400">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
        </div>
        <h3 class="text-lg font-bold text-white">Belum Ada Transaksi</h3>
        <p class="text-sm text-slate-400 mt-1 max-w-sm mx-auto">
            Anda belum pernah membeli akun digital. Jelajahi katalog dan nikmati penyerahan akun instan.
        </p>
        <a href="{{ route('catalog') }}" class="mt-6 inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition">
            <span>Buka Katalog Produk</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>
    </div>

    <!-- Order Items Container (Cards Grid / List) -->
    <div id="orders-list-container" class="hidden space-y-6"></div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        fetchOrders();
    });

    /**
     * Mengambil riwayat pesanan user dari API GET /orders
     */
    async function fetchOrders() {
        const unauthBox = document.getElementById('unauth-state');
        const skeletons = document.getElementById('orders-skeletons');
        const emptyBox = document.getElementById('empty-orders-state');
        const listContainer = document.getElementById('orders-list-container');

        // Cek login
        if (!window.AuthStorage.isAuthenticated()) {
            skeletons.classList.add('hidden');
            unauthBox.classList.remove('hidden');
            emptyBox.classList.add('hidden');
            listContainer.classList.add('hidden');
            return;
        }

        unauthBox.classList.add('hidden');
        skeletons.classList.remove('hidden');
        emptyBox.classList.add('hidden');
        listContainer.classList.add('hidden');

        try {
            // Tembak API GET /orders
            const response = await window.api.get('/orders');

            // Kompatibilitas dengan berbagai struktur respons backend:
            // response.data atau response.data.data atau response.data.orders
            let orders = [];
            if (Array.isArray(response.data)) {
                orders = response.data;
            } else if (response.data && Array.isArray(response.data.data)) {
                orders = response.data.data;
            } else if (response.data && Array.isArray(response.data.orders)) {
                orders = response.data.orders;
            }

            renderOrders(orders);
        } catch (error) {
            console.error('Failed to fetch orders:', error);
            skeletons.classList.add('hidden');
            window.showToast('Gagal memuat riwayat pesanan dari API backend.', 'error');
            emptyBox.classList.remove('hidden');
        }
    }

    /**
     * Render daftar pesanan beserta detail akunnya ke UI
     */
    function renderOrders(orders) {
        const skeletons = document.getElementById('orders-skeletons');
        const emptyBox = document.getElementById('empty-orders-state');
        const listContainer = document.getElementById('orders-list-container');

        skeletons.classList.add('hidden');

        if (!orders || orders.length === 0) {
            emptyBox.classList.remove('hidden');
            listContainer.classList.add('hidden');
            return;
        }

        emptyBox.classList.add('hidden');
        listContainer.classList.remove('hidden');
        listContainer.innerHTML = '';

        orders.forEach((order, index) => {
            const orderId = order.id || order.order_id || `ORD-${1000 + index}`;
            const productName = order.product?.name || order.product_name || order.title || 'Akun Digital Premium';
            const price = order.total_amount || order.price || order.product?.price || 0;
            const status = order.status || 'Berhasil';
            const date = order.created_at ? new Date(order.created_at).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }) : 'Baru saja';
            
            // Kredensial akun (Email & Password)
            const email = order.account_email || order.email || order.credential_email || order.product?.email || 'N/A';
            const password = order.account_password || order.password || order.credential_password || order.product?.password || '••••••••';
            const inputId = `order-pwd-${orderId}`;

            const card = document.createElement('div');
            card.className = 'glass-card rounded-2xl p-6 border border-slate-800 transition hover:border-slate-700';

            card.innerHTML = `
                <!-- Header Order Card -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-800 gap-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="text-xs font-mono-code text-indigo-400 font-semibold">#${orderId}</span>
                            <h3 class="text-base font-bold text-white">${productName}</h3>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3 sm:text-right">
                        <div>
                            <div class="text-xs text-slate-400">${date}</div>
                            <div class="text-sm font-extrabold text-emerald-400">${window.formatRupiah(price)}</div>
                        </div>
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                            ${status}
                        </span>
                    </div>
                </div>

                <!-- Bagian Penyerahan Kredensial Akun -->
                <div class="mt-5 p-4 rounded-xl bg-slate-900/90 border border-slate-800/80">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3 flex items-center space-x-1.5">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                        </svg>
                        <span>Kredensial Akun yang Dibeli</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <!-- Email Field -->
                        <div class="flex items-center space-x-2">
                            <div class="flex-1 bg-slate-950 px-3.5 py-2 rounded-xl border border-slate-800 flex items-center justify-between">
                                <span class="text-xs text-slate-500 mr-2">Email:</span>
                                <span class="text-xs font-mono-code text-white select-all truncate">${email}</span>
                            </div>
                            <button type="button" onclick="window.copyToClipboard('${email}', 'Email akun disalin!')" title="Salin Email"
                                class="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            </button>
                        </div>

                        <!-- Password Field -->
                        <div class="flex items-center space-x-2">
                            <div class="flex-1 bg-slate-950 px-3.5 py-2 rounded-xl border border-slate-800 flex items-center justify-between">
                                <span class="text-xs text-slate-500 mr-2">Pass:</span>
                                <input type="password" id="${inputId}" value="${password}" readonly class="bg-transparent text-xs font-mono-code text-white select-all border-none outline-none w-full">
                                <button type="button" onclick="togglePasswordVisibility('${inputId}')" class="text-slate-400 hover:text-white ml-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </button>
                            </div>
                            <button type="button" onclick="window.copyToClipboard('${password}', 'Password akun disalin!')" title="Salin Password"
                                class="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Single Quick Action: Copy Both -->
                    <div class="mt-3 flex justify-end">
                        <button type="button" onclick="copyBothCredentials('${productName}', '${email}', '${password}', '${orderId}')"
                            class="text-xs font-semibold text-emerald-400 hover:text-emerald-300 flex items-center space-x-1 py-1 px-2 rounded-lg hover:bg-emerald-500/10 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path></svg>
                            <span>Salin Semua Kredensial (Email & Password)</span>
                        </button>
                    </div>
                </div>
            `;

            listContainer.appendChild(card);
        });
    }

    function togglePasswordVisibility(id) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    function copyBothCredentials(productName, email, password, orderId) {
        const text = `[DigitalVault - Akun ${productName}]\nEmail: ${email}\nPassword: ${password}\nOrder ID: #${orderId}`;
        window.copyToClipboard(text, `Kredensial ${productName} berhasil disalin!`);
    }
</script>
@endpush
