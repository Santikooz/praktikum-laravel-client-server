@extends('layouts.app')

@section('title', 'Admin Dashboard — DigitalVault')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" id="admin-dashboard-root">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 animate-fade-in-up">
        <div>
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-[#D4AF37]/10 border border-[#D4AF37]/20 text-[#D4AF37] text-xs font-semibold uppercase tracking-wider mb-2">
                <span class="w-2 h-2 rounded-full bg-[#D4AF37] animate-pulse"></span><span>Admin Control Center</span>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight text-white">Dashboard Manajemen</h1>
            <p class="text-sm text-[#4A4F5A] mt-1">Kelola katalog produk digital, input akun premium, dan pantau stok</p>
        </div>
        <button onclick="refreshDashboard()" class="px-4 py-2.5 rounded-xl bg-[#12151A] border border-[#1E2228] hover:border-[#D4AF37]/30 text-[#7A7D85] hover:text-[#D4AF37] transition text-xs font-semibold flex items-center space-x-2 shadow-lg shadow-black/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg><span>Segarkan Data</span>
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10">
        <div class="card-dark rounded-2xl p-6 relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div><span class="text-xs font-semibold uppercase tracking-wider text-[#4A4F5A]">Total Produk</span><h3 class="text-3xl font-extrabold text-white mt-1" id="stat-total-products">0</h3><p class="text-[11px] text-[#2A2E36] mt-1">Item dalam katalog</p></div>
                <div class="w-12 h-12 rounded-2xl bg-[#D4AF37]/10 border border-[#D4AF37]/20 text-[#D4AF37] flex items-center justify-center"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg></div>
            </div>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-[#D4AF37]/40 to-transparent"></div>
        </div>
        <div class="card-dark rounded-2xl p-6 relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div><span class="text-xs font-semibold uppercase tracking-wider text-[#34D399]">Stok Available</span><h3 class="text-3xl font-extrabold text-white mt-1" id="stat-available-stock">0</h3><p class="text-[11px] text-[#2A2E36] mt-1">Akun siap dibeli</p></div>
                <div class="w-12 h-12 rounded-2xl bg-[#34D399]/10 border border-[#34D399]/20 text-[#34D399] flex items-center justify-center"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
            </div>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-[#34D399]/40 to-transparent"></div>
        </div>
        <div class="card-dark rounded-2xl p-6 relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div><span class="text-xs font-semibold uppercase tracking-wider text-[#F59E0B]">Stok Sold</span><h3 class="text-3xl font-extrabold text-white mt-1" id="stat-sold-stock">0</h3><p class="text-[11px] text-[#2A2E36] mt-1">Akun terjual</p></div>
                <div class="w-12 h-12 rounded-2xl bg-[#F59E0B]/10 border border-[#F59E0B]/20 text-[#F59E0B] flex items-center justify-center"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg></div>
            </div>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-[#F59E0B]/40 to-transparent"></div>
        </div>
    </div>

    <!-- Forms Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        <!-- Form Tambah Produk -->
        <div class="card-dark rounded-2xl p-6 sm:p-7">
            <div class="flex items-center space-x-3 mb-5 pb-4 border-b border-[#1E2228]">
                <div class="w-10 h-10 rounded-xl bg-[#D4AF37]/10 border border-[#D4AF37]/20 text-[#D4AF37] flex items-center justify-center"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg></div>
                <div><h3 class="text-base font-bold text-white">Tambah Produk Baru</h3><p class="text-xs text-[#4A4F5A]">Buat item produk baru untuk katalog</p></div>
            </div>
            <form id="form-create-product" onsubmit="handleCreateProduct(event)" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-1.5">Nama Produk <span class="text-red-400">*</span></label>
                    <input type="text" id="prod-name" name="name" required placeholder="Contoh: Akun Canva Pro" class="w-full px-4 py-2.5 rounded-xl input-dark text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-1.5">Harga (IDR) <span class="text-red-400">*</span></label>
                    <input type="number" id="prod-price" name="price" required min="1000" placeholder="Contoh: 25000" class="w-full px-4 py-2.5 rounded-xl input-dark text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-1.5">Deskripsi Produk</label>
                    <textarea id="prod-desc" name="description" rows="2.5" placeholder="Detail masa aktif, benefit, dan garansi..." class="w-full px-4 py-2.5 rounded-xl input-dark text-xs"></textarea>
                </div>

                <!-- Area Upload Logo Produk (Drag & Drop + Live Preview) -->
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-1.5 flex items-center justify-between">
                        <span>Upload Logo Produk</span>
                        <span class="text-[10px] text-[#4A4F5A] lowercase">PNG, JPG, WEBP, SVG (Maks. 2MB)</span>
                    </label>

                    <!-- Dropzone Idle State -->
                    <div id="create-logo-dropzone" 
                         onclick="document.getElementById('prod-logo-file').click()"
                         ondragover="handleLogoDragOver(event, 'create')"
                         ondragleave="handleLogoDragLeave(event, 'create')"
                         ondrop="handleLogoDrop(event, 'create')"
                         class="relative border-2 border-dashed border-[#1E2228] hover:border-[#D4AF37]/50 rounded-2xl p-4 text-center cursor-pointer transition-all duration-200 bg-[#0E1015]/60 hover:bg-[#D4AF37]/5 group">
                        <input type="file" id="prod-logo-file" accept="image/png,image/jpeg,image/webp,image/svg+xml" onchange="handleLogoFileInput(event, 'create')" class="hidden">
                        <div class="flex flex-col items-center justify-center py-2 space-y-2">
                            <div class="w-10 h-10 rounded-xl bg-[#D4AF37]/10 border border-[#D4AF37]/20 text-[#D4AF37] flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div class="text-xs text-[#E8E6E3]">
                                <span class="font-bold text-[#D4AF37] hover:underline">Pilih file logo</span> atau tarik ke sini
                            </div>
                            <p class="text-[11px] text-[#4A4F5A]">Format: PNG, JPG, JPEG, WEBP, SVG • Maks. 2MB</p>
                        </div>
                    </div>

                    <!-- Live Preview State -->
                    <div id="create-logo-preview" class="hidden mt-2 p-3 rounded-2xl bg-[#0E1015] border border-[#D4AF37]/30 flex items-center justify-between">
                        <div class="flex items-center space-x-3 overflow-hidden">
                            <div class="w-12 h-12 rounded-xl bg-[#12151A] border border-[#1E2228] overflow-hidden shrink-0 flex items-center justify-center">
                                <img id="create-logo-preview-img" src="" alt="Preview Logo" class="w-full h-full object-cover">
                            </div>
                            <div class="min-w-0">
                                <div id="create-logo-preview-name" class="text-xs font-bold text-white truncate max-w-[180px] sm:max-w-xs">logo.png</div>
                                <div id="create-logo-preview-size" class="text-[10px] text-[#4A4F5A]">120 KB</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 shrink-0">
                            <button type="button" onclick="document.getElementById('prod-logo-file').click()" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 text-xs text-[#9CA0A8] hover:text-white transition">Ganti</button>
                            <button type="button" onclick="removeSelectedLogo('create')" class="p-1.5 rounded-lg bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white transition" title="Hapus Gambar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" id="btn-submit-product" class="w-full py-3 px-4 rounded-xl text-xs font-bold uppercase tracking-wider btn-gold flex items-center justify-center space-x-2">
                    <span id="btn-product-text">Simpan Produk Baru</span>
                    <svg id="btn-product-spinner" class="hidden animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </button>
            </form>
        </div>

        <!-- Form Input Stok -->
        <div class="card-dark rounded-2xl p-6 sm:p-7">
            <div class="flex items-center space-x-3 mb-5 pb-4 border-b border-[#1E2228]">
                <div class="w-10 h-10 rounded-xl bg-[#34D399]/10 border border-[#34D399]/20 text-[#34D399] flex items-center justify-center"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg></div>
                <div><h3 class="text-base font-bold text-white">Input Stok Akun Premium</h3><p class="text-xs text-[#4A4F5A]">Tambahkan akun siap serah ke produk</p></div>
            </div>
            <form id="form-create-stock" onsubmit="handleCreateStock(event)" class="space-y-4">
                <div><label class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-1.5">Pilih Produk</label><select id="stock-product-id" name="product_id" required class="w-full px-4 py-2.5 rounded-xl input-dark text-xs"><option value="">-- Pilih Produk --</option></select></div>
                <div><label class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-1.5">Email Akun Premium</label><input type="text" id="stock-email" name="email" required placeholder="user@premiumaccount.com" class="w-full px-4 py-2.5 rounded-xl input-dark text-xs font-mono-code"></div>
                <div><label class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-1.5">Password Akun</label><input type="text" id="stock-password" name="password" required placeholder="KataSandiAkun123!" class="w-full px-4 py-2.5 rounded-xl input-dark text-xs font-mono-code"></div>
                <button type="submit" id="btn-submit-stock" class="w-full py-3 px-4 rounded-xl text-xs font-bold uppercase tracking-wider text-[#0B0D0F] bg-gradient-to-r from-[#34D399] to-[#059669] hover:from-[#059669] hover:to-[#34D399] shadow-lg shadow-[#34D399]/15 flex items-center justify-center space-x-2 transition transform active:scale-95">
                    <span id="btn-stock-text">Tambahkan Stok Akun</span>
                    <svg id="btn-stock-spinner" class="hidden animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Produk -->
    <div class="card-dark rounded-2xl p-6 sm:p-7 mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-[#1E2228]">
            <div><h3 class="text-lg font-bold text-white">Daftar Produk & Stok</h3><p class="text-xs text-[#4A4F5A] mt-0.5">Tinjauan data produk dan status persediaan</p></div>
            <div class="w-full sm:w-64 relative">
                <input type="text" id="admin-table-search" oninput="filterTableProducts()" placeholder="Cari nama produk..." class="w-full pl-9 pr-3.5 py-2 rounded-xl input-dark text-xs">
                <svg class="w-4 h-4 text-[#4A4F5A] absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs table-dark">
                <thead class="text-[11px] font-semibold uppercase tracking-wider text-[#4A4F5A]">
                    <tr>
                        <th class="py-3 px-4 w-14">Logo</th>
                        <th class="py-3 px-4">Nama Produk</th>
                        <th class="py-3 px-4">Harga</th>
                        <th class="py-3 px-4 text-center">Stok Ready</th>
                        <th class="py-3 px-4 text-center">Stok Terjual</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="admin-table-body" class="divide-y divide-[#1A1D23] text-[#9CA0A8]">
                    <tr><td colspan="6" class="py-8 text-center text-[#2A2E36]">Memuat data produk...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabel Stok Akun -->
    <div id="section-premium-accounts" class="card-dark rounded-2xl p-6 sm:p-7">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6 pb-4 border-b border-[#1E2228]">
            <div>
                <div class="inline-flex items-center space-x-2 px-2.5 py-1 rounded-full bg-[#D4AF37]/8 border border-[#D4AF37]/15 text-[#D4AF37] text-[11px] font-semibold uppercase tracking-wider mb-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg><span>Database Stok</span>
                </div>
                <h3 class="text-lg font-bold text-white">Kelola Stok Akun Premium</h3>
                <p class="text-xs text-[#4A4F5A] mt-0.5">Filter dan hapus stok akun individual</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filter-account-product" onchange="handleAccountFilterChange()" class="min-w-[170px] sm:min-w-[210px] px-3.5 py-2 rounded-xl input-dark text-xs"><option value="">Semua Produk</option></select>
                <div class="inline-flex p-1 rounded-xl bg-[#0E1015] border border-[#1E2228]">
                    <button type="button" onclick="setAccountStatusFilter('')" id="pill-status-all" class="px-3 py-1.5 rounded-lg text-xs font-semibold transition bg-[#D4AF37] text-[#0B0D0F] shadow">Semua</button>
                    <button type="button" onclick="setAccountStatusFilter('available')" id="pill-status-available" class="px-3 py-1.5 rounded-lg text-xs font-semibold transition text-[#4A4F5A] hover:text-white">Ready</button>
                    <button type="button" onclick="setAccountStatusFilter('sold')" id="pill-status-sold" class="px-3 py-1.5 rounded-lg text-xs font-semibold transition text-[#4A4F5A] hover:text-white">Terjual</button>
                </div>
                <button type="button" onclick="fetchAdminAccounts()" class="p-2.5 rounded-xl bg-[#12151A] hover:bg-white/5 border border-[#1E2228] text-[#4A4F5A] hover:text-[#D4AF37] transition"><svg id="refresh-accounts-spinner" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg></button>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div class="text-xs text-[#4A4F5A] flex items-center space-x-2"><span>Total: <strong id="accounts-count-badge" class="text-white font-mono-code">0</strong> akun</span><span id="accounts-filter-indicator" class="text-[#D4AF37] hidden text-[11px] bg-[#D4AF37]/8 px-2 py-0.5 rounded-md border border-[#D4AF37]/15"></span></div>
            <div class="relative w-full sm:w-64"><input type="text" id="accounts-search-input" oninput="filterAccountsList()" placeholder="Cari email akun..." class="w-full pl-9 pr-3.5 py-1.5 rounded-xl input-dark text-xs"><svg class="w-3.5 h-3.5 text-[#4A4F5A] absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg></div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs table-dark">
                <thead class="text-[11px] font-semibold uppercase tracking-wider text-[#4A4F5A]"><tr><th class="py-3 px-4 w-16">ID</th><th class="py-3 px-4">Produk</th><th class="py-3 px-4">Email Akun</th><th class="py-3 px-4 text-center">Status</th><th class="py-3 px-4 text-right">Aksi</th></tr></thead>
                <tbody id="accounts-table-body" class="divide-y divide-[#1A1D23] text-[#9CA0A8]"><tr><td colspan="5" class="py-8 text-center text-[#2A2E36]">Memuat data stok akun...</td></tr></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Product Modal with Logo Upload -->
<div id="edit-product-modal" class="fixed inset-0 modal-overlay-layer hidden flex items-center justify-center p-4 overflow-y-auto" style="z-index: 99999;">
    <div class="fixed inset-0 bg-black/60 backdrop-blur-md" onclick="closeEditProductModal()"></div>
    <div class="relative max-w-lg w-full bg-[#12151A] border border-[#1E2228] rounded-3xl p-6 sm:p-7 shadow-2xl z-10 my-8">
        <div class="flex items-center justify-between pb-4 mb-5 border-b border-[#1E2228]">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-[#D4AF37]/10 border border-[#D4AF37]/20 text-[#D4AF37] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white">Edit Produk</h3>
                    <p class="text-xs text-[#4A4F5A]" id="edit-product-subtitle">Perbarui data produk & logo</p>
                </div>
            </div>
            <button type="button" onclick="closeEditProductModal()" class="text-[#4A4F5A] hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="form-edit-product" onsubmit="handleUpdateProduct(event)" class="space-y-4">
            <input type="hidden" id="edit-prod-id" name="id">
            
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-1.5">Nama Produk <span class="text-red-400">*</span></label>
                <input type="text" id="edit-prod-name" name="name" required placeholder="Nama produk" class="w-full px-4 py-2.5 rounded-xl input-dark text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-1.5">Harga (IDR) <span class="text-red-400">*</span></label>
                <input type="number" id="edit-prod-price" name="price" required min="1000" placeholder="Contoh: 25000" class="w-full px-4 py-2.5 rounded-xl input-dark text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-1.5">Deskripsi Produk</label>
                <textarea id="edit-prod-desc" name="description" rows="2.5" placeholder="Detail masa aktif, benefit..." class="w-full px-4 py-2.5 rounded-xl input-dark text-xs"></textarea>
            </div>

            <!-- Upload Logo Section in Edit Modal -->
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-1.5 flex items-center justify-between">
                    <span>Logo Produk</span>
                    <span class="text-[10px] text-[#4A4F5A] lowercase">PNG, JPG, WEBP, SVG (Maks. 2MB)</span>
                </label>

                <!-- Current Logo Preview (if product already has logo) -->
                <div id="edit-current-logo-container" class="hidden mb-3 p-3 rounded-2xl bg-[#0E1015] border border-[#1E2228] flex items-center justify-between">
                    <div class="flex items-center space-x-3 overflow-hidden">
                        <img id="edit-current-logo-img" src="" alt="Current Logo" class="w-12 h-12 rounded-xl object-cover border border-[#1E2228] bg-[#12151A] shrink-0">
                        <div class="min-w-0">
                            <span class="text-[10px] font-semibold text-[#D4AF37] uppercase tracking-wider">Logo Saat Ini</span>
                            <p class="text-xs text-[#9CA0A8] truncate max-w-[200px]" id="edit-current-logo-url-text">-</p>
                        </div>
                    </div>
                    <span class="text-[10px] px-2 py-0.5 rounded-md bg-white/5 text-[#4A4F5A] shrink-0">Tersimpan</span>
                </div>

                <!-- Dropzone Idle State -->
                <div id="edit-logo-dropzone" 
                     onclick="document.getElementById('edit-prod-logo-file').click()"
                     ondragover="handleLogoDragOver(event, 'edit')"
                     ondragleave="handleLogoDragLeave(event, 'edit')"
                     ondrop="handleLogoDrop(event, 'edit')"
                     class="relative border-2 border-dashed border-[#1E2228] hover:border-[#D4AF37]/50 rounded-2xl p-4 text-center cursor-pointer transition-all duration-200 bg-[#0E1015]/60 hover:bg-[#D4AF37]/5 group">
                    <input type="file" id="edit-prod-logo-file" accept="image/png,image/jpeg,image/webp,image/svg+xml" onchange="handleLogoFileInput(event, 'edit')" class="hidden">
                    <div class="flex flex-col items-center justify-center py-2 space-y-1.5">
                        <div class="w-9 h-9 rounded-xl bg-[#D4AF37]/10 border border-[#D4AF37]/20 text-[#D4AF37] flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div class="text-xs text-[#E8E6E3]">
                            <span class="font-bold text-[#D4AF37] hover:underline">Pilih file logo baru</span> atau tarik ke sini
                        </div>
                        <p class="text-[10px] text-[#4A4F5A]">Kosongkan jika tidak ingin mengubah logo yang sudah ada</p>
                    </div>
                </div>

                <!-- Live Preview State for Newly Selected File in Edit Modal -->
                <div id="edit-logo-preview" class="hidden mt-2 p-3 rounded-2xl bg-[#0E1015] border border-[#D4AF37]/30 flex items-center justify-between">
                    <div class="flex items-center space-x-3 overflow-hidden">
                        <div class="w-12 h-12 rounded-xl bg-[#12151A] border border-[#1E2228] overflow-hidden shrink-0 flex items-center justify-center">
                            <img id="edit-logo-preview-img" src="" alt="Preview Logo Baru" class="w-full h-full object-cover">
                        </div>
                        <div class="min-w-0">
                            <div class="text-[10px] text-[#34D399] font-bold uppercase tracking-wider">Logo Baru Terpilih:</div>
                            <div id="edit-logo-preview-name" class="text-xs font-bold text-white truncate max-w-[180px]">logo.png</div>
                            <div id="edit-logo-preview-size" class="text-[10px] text-[#4A4F5A]">120 KB</div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 shrink-0">
                        <button type="button" onclick="document.getElementById('edit-prod-logo-file').click()" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 text-xs text-[#9CA0A8] hover:text-white transition">Ganti</button>
                        <button type="button" onclick="removeSelectedLogo('edit')" class="p-1.5 rounded-lg bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white transition" title="Batalkan Ganti Gambar">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-[#1E2228] flex items-center justify-end space-x-3">
                <button type="button" onclick="closeEditProductModal()" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-[#4A4F5A] hover:text-white bg-white/5 hover:bg-white/10 transition">Batal</button>
                <button type="submit" id="btn-update-product" class="px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider btn-gold flex items-center space-x-2">
                    <span id="btn-update-product-text">Simpan Perubahan</span>
                    <svg id="btn-update-product-spinner" class="hidden animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Product Modal -->
<div id="delete-confirm-modal" class="fixed inset-0 modal-overlay-layer hidden flex items-center justify-center p-4" style="z-index: 99999;">
    <div class="fixed inset-0 bg-black/60 backdrop-blur-md" onclick="closeDeleteModal()"></div>
    <div class="relative max-w-sm w-full bg-[#12151A] border border-[#1E2228] rounded-3xl p-6 shadow-2xl z-10 text-center">
        <div class="w-12 h-12 mx-auto rounded-2xl bg-red-500/10 border border-red-500/20 text-red-400 flex items-center justify-center mb-3"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></div>
        <h4 class="text-base font-bold text-white">Konfirmasi Hapus Produk</h4>
        <p class="text-xs text-[#4A4F5A] mt-1.5" id="delete-modal-msg">Apakah Anda yakin?</p>
        <div class="mt-6 flex items-center justify-center space-x-3">
            <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-[#4A4F5A] hover:text-white bg-white/5 hover:bg-white/10 transition">Batal</button>
            <button type="button" id="btn-confirm-delete" onclick="executeDeleteProduct()" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-red-500 hover:bg-red-600 transition shadow-lg shadow-red-500/20">Ya, Hapus</button>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div id="delete-account-modal" class="fixed inset-0 modal-overlay-layer hidden flex items-center justify-center p-4" style="z-index: 99999;">
    <div class="fixed inset-0 bg-black/60 backdrop-blur-md" onclick="closeDeleteAccountModal()"></div>
    <div class="relative max-w-sm w-full bg-[#12151A] border border-[#1E2228] rounded-3xl p-6 shadow-2xl z-10 text-center">
        <div class="w-12 h-12 mx-auto rounded-2xl bg-red-500/10 border border-red-500/20 text-red-400 flex items-center justify-center mb-3"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></div>
        <h4 class="text-base font-bold text-white">Hapus Stok Akun?</h4>
        <p class="text-xs text-[#4A4F5A] mt-1.5" id="delete-account-modal-msg">Akun ini akan dihapus permanen.</p>
        <div class="mt-6 flex items-center justify-center space-x-3">
            <button type="button" onclick="closeDeleteAccountModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-[#4A4F5A] hover:text-white bg-white/5 hover:bg-white/10 transition">Batal</button>
            <button type="button" id="btn-confirm-delete-account" onclick="executeDeleteAccount()" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-red-500 hover:bg-red-600 transition shadow-lg shadow-red-500/20">Ya, Hapus</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function enforceAdminGuard() {
        const token = localStorage.getItem('access_token'); const raw = localStorage.getItem('auth_user');
        if (!token) { alert('Akses Ditolak: Login sebagai Admin dulu.'); window.location.href = '/login?redirect=admin'; return; }
        let user = null; try { user = raw ? JSON.parse(raw) : null; } catch(e) {}
        const isAdmin = user && (user.role === 'admin' || user.is_admin === true || user.is_admin === 1);
        if (!isAdmin) { alert('Akses Ditolak: Hanya Admin.'); window.location.href = '/'; return; }
    })();

    let adminProducts = [];
    let adminAccounts = [];
    let currentAccountStatusFilter = '';
    let currentAccountProductFilter = '';
    let productToDeleteId = null;
    let accountToDeleteId = null;
    let selectedCreateLogoFile = null;
    let selectedEditLogoFile = null;

    document.addEventListener('DOMContentLoaded', refreshDashboard);

    async function refreshDashboard() { 
        await fetchAdminProducts(); 
        await fetchAdminAccounts(); 
    }

    /* =========================================================
     * VALIDASI & LOGO UPLOAD HELPER FUNCTIONS
     * ========================================================= */
    function formatFileSize(bytes) {
        if (!bytes || bytes === 0) return '0 B';
        const k = 1024;
        const sizes = ['B', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
    }

    function validateImageFile(file) {
        if (!file) return false;
        
        // 1. Validasi Tipe File / Ekstensi
        const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp', 'image/svg+xml'];
        const isMimeValid = allowedTypes.includes(file.type);
        const isExtensionValid = /\.(png|jpe?g|webp|svg)$/i.test(file.name);

        if (!isMimeValid && !isExtensionValid) {
            window.showToast('Format file tidak didukung! Hanya izinkan PNG, JPG, JPEG, WEBP, atau SVG.', 'error');
            return false;
        }

        // 2. Validasi Ukuran (Maksimal 2MB)
        const maxBytes = 2 * 1024 * 1024; // 2MB
        if (file.size > maxBytes) {
            window.showToast('Ukuran gambar maksimal 2MB!', 'error');
            return false;
        }

        return true;
    }

    function handleLogoDragOver(e, type) {
        e.preventDefault();
        e.stopPropagation();
        const dropzone = document.getElementById(`${type}-logo-dropzone`);
        if (dropzone) {
            dropzone.classList.add('border-[#D4AF37]', 'bg-[#D4AF37]/10');
        }
    }

    function handleLogoDragLeave(e, type) {
        e.preventDefault();
        e.stopPropagation();
        const dropzone = document.getElementById(`${type}-logo-dropzone`);
        if (dropzone) {
            dropzone.classList.remove('border-[#D4AF37]', 'bg-[#D4AF37]/10');
        }
    }

    function handleLogoDrop(e, type) {
        e.preventDefault();
        e.stopPropagation();
        const dropzone = document.getElementById(`${type}-logo-dropzone`);
        if (dropzone) {
            dropzone.classList.remove('border-[#D4AF37]', 'bg-[#D4AF37]/10');
        }
        const files = e.dataTransfer?.files;
        if (files && files.length > 0) {
            applyLogoFile(files[0], type);
        }
    }

    function handleLogoFileInput(e, type) {
        const files = e.target.files;
        if (files && files.length > 0) {
            applyLogoFile(files[0], type);
        }
    }

    function applyLogoFile(file, type) {
        if (!validateImageFile(file)) {
            const inputEl = document.getElementById(type === 'create' ? 'prod-logo-file' : 'edit-prod-logo-file');
            if (inputEl) inputEl.value = '';
            return;
        }

        const previewImg = document.getElementById(`${type}-logo-preview-img`);
        const previewName = document.getElementById(`${type}-logo-preview-name`);
        const previewSize = document.getElementById(`${type}-logo-preview-size`);
        const previewContainer = document.getElementById(`${type}-logo-preview`);
        const dropzone = document.getElementById(`${type}-logo-dropzone`);

        if (previewImg && previewContainer) {
            const objectUrl = URL.createObjectURL(file);
            previewImg.src = objectUrl;
            if (previewName) previewName.textContent = file.name;
            if (previewSize) previewSize.textContent = formatFileSize(file.size);

            previewContainer.classList.remove('hidden');
            if (type === 'create' && dropzone) {
                dropzone.classList.add('hidden');
            }
        }

        if (type === 'create') {
            selectedCreateLogoFile = file;
        } else {
            selectedEditLogoFile = file;
        }
    }

    function removeSelectedLogo(type) {
        if (type === 'create') {
            selectedCreateLogoFile = null;
            const input = document.getElementById('prod-logo-file');
            if (input) input.value = '';
            const previewContainer = document.getElementById('create-logo-preview');
            const dropzone = document.getElementById('create-logo-dropzone');
            if (previewContainer) previewContainer.classList.add('hidden');
            if (dropzone) dropzone.classList.remove('hidden');
        } else {
            selectedEditLogoFile = null;
            const input = document.getElementById('edit-prod-logo-file');
            if (input) input.value = '';
            const previewContainer = document.getElementById('edit-logo-preview');
            if (previewContainer) previewContainer.classList.add('hidden');
        }
    }

    /* =========================================================
     * FETCH PRODUCTS & STATS
     * ========================================================= */
    async function fetchAdminProducts() {
        try {
            let response;
            try { 
                response = await window.api.get('/admin/products'); 
            } catch(e) { 
                if (e.response?.status === 404) response = await window.api.get('/products'); 
                else throw e; 
            }
            let products = [];
            if (Array.isArray(response.data)) products = response.data;
            else if (response.data?.data && Array.isArray(response.data.data)) products = response.data.data;
            else if (response.data?.products) products = response.data.products;

            adminProducts = products;
            await updateStats(adminProducts);
            populateProductDropdown(adminProducts);
            renderAdminTable(adminProducts);
        } catch(e) {
            console.error('Fetch products error:', e);
            document.getElementById('admin-table-body').innerHTML = '<tr><td colspan="6" class="py-6 text-center text-red-400">Gagal memuat data produk.</td></tr>';
        }
    }

    async function updateStats(products) {
        document.getElementById('stat-total-products').textContent = (products || []).length;
        let totalSold = 0, totalReady = 0, soldByPid = {};
        try {
            const r = await window.api.get('/admin/premium-accounts?status=sold');
            const l = Array.isArray(r.data) ? r.data : (r.data?.data || []);
            totalSold = l.length;
            l.forEach(a => { if (a.product_id) soldByPid[a.product_id] = (soldByPid[a.product_id] || 0) + 1; });
        } catch(e) {
            totalSold = (products || []).reduce((a, p) => a + Number(p.sold_count ?? p.sold ?? 0), 0);
        }
        try {
            const r = await window.api.get('/admin/premium-accounts?status=available');
            const l = Array.isArray(r.data) ? r.data : (r.data?.data || []);
            totalReady = l.length;
        } catch(e) {
            totalReady = (products || []).reduce((a, p) => a + (typeof window.getProductStock === 'function' ? window.getProductStock(p) : Number(p.available_stock ?? p.stock ?? 0)), 0);
        }
        document.getElementById('stat-available-stock').textContent = totalReady;
        document.getElementById('stat-sold-stock').textContent = totalSold;
        if (Object.keys(soldByPid).length > 0) {
            (products || []).forEach(p => { if (soldByPid[p.id] !== undefined) p.sold_count = soldByPid[p.id]; });
        }
    }

    function populateProductDropdown(products) {
        ['stock-product-id', 'filter-account-product'].forEach(id => {
            const s = document.getElementById(id);
            if (!s) return;
            const cv = s.value;
            s.innerHTML = id === 'stock-product-id' ? '<option value="">-- Pilih Produk --</option>' : '<option value="">Semua Produk</option>';
            products.forEach(p => {
                const o = document.createElement('option');
                o.value = p.id;
                o.textContent = `${p.name || p.title} (ID: ${p.id})`;
                if (o.value == cv) o.selected = true;
                s.appendChild(o);
            });
        });
    }

    /* =========================================================
     * RENDER ADMIN PRODUCT TABLE
     * ========================================================= */
    function renderAdminTable(products) {
        const tb = document.getElementById('admin-table-body');
        if (!products || products.length === 0) {
            tb.innerHTML = '<tr><td colspan="6" class="py-8 text-center text-[#2A2E36]">Belum ada produk.</td></tr>';
            return;
        }
        tb.innerHTML = '';
        products.forEach(p => {
            const sr = typeof window.getProductStock === 'function' ? window.getProductStock(p) : Number(p.available_stock ?? p.stock ?? 0);
            const ss = typeof window.getProductSold === 'function' ? window.getProductSold(p) : Number(p.sold_count ?? p.sold ?? 0);
            const pr = window.formatRupiah ? window.formatRupiah(p.price) : `Rp ${p.price}`;
            const n = p.name || p.title || 'Produk';
            const d = p.description || '-';
            const initial = (n.trim().charAt(0) || 'P').toUpperCase();

            // Render logo atau fallback placeholder
            const resolvedLogoUrl = typeof window.formatProductLogoUrl === 'function' 
                ? window.formatProductLogoUrl(p) 
                : (p.logo_url || p.logo || null);

            let logoHtml = '';
            if (resolvedLogoUrl) {
                logoHtml = `
                    <div class="w-10 h-10 rounded-xl overflow-hidden border border-[#1E2228] bg-[#0E1015] shrink-0 flex items-center justify-center group/logo relative">
                        <img src="${resolvedLogoUrl}" alt="${n}" class="w-full h-full object-cover transition duration-200" 
                             onerror="console.warn('Gagal memuat logo produk #${p.id} dari URL:', this.src); this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                        <div class="hidden w-full h-full rounded-xl bg-[#D4AF37]/10 flex flex-col items-center justify-center text-[#D4AF37]" title="Logo gagal dimuat dari server: ${resolvedLogoUrl}">
                            <span class="font-bold text-xs">${initial}</span>
                        </div>
                    </div>`;
            } else {
                logoHtml = `
                    <div class="w-10 h-10 rounded-xl bg-[#12151A] border border-[#1E2228] flex items-center justify-center text-[#4A4F5A] shrink-0" title="Belum ada logo">
                        <svg class="w-5 h-5 text-[#3E434D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>`;
            }

            const tr = document.createElement('tr');
            tr.className = 'hover:bg-[#14171C] transition';
            tr.innerHTML = `
                <td class="py-3.5 px-4">${logoHtml}</td>
                <td class="py-3.5 px-4">
                    <div class="font-bold text-white text-sm flex items-center space-x-1.5">
                        <span>${n}</span>
                        <span class="text-[10px] text-[#4A4F5A] font-mono-code">#${p.id}</span>
                    </div>
                    <div class="text-[11px] text-[#4A4F5A] line-clamp-1 max-w-xs mt-0.5">${d}</div>
                </td>
                <td class="py-3.5 px-4 font-extrabold text-[#D4AF37] font-mono-code">${pr}</td>
                <td class="py-3.5 px-4 text-center">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold ${sr > 0 ? 'badge-available' : 'badge-empty'}">${sr} Akun</span>
                </td>
                <td class="py-3.5 px-4 text-center">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold badge-sold">${ss} Terjual</span>
                </td>
                <td class="py-3.5 px-4 text-right">
                    <div class="flex items-center justify-end space-x-1.5">
                        <button type="button" onclick="openEditProductModal(${p.id})" class="p-2 rounded-xl bg-white/5 hover:bg-[#D4AF37]/20 border border-white/10 hover:border-[#D4AF37]/30 text-[#9CA0A8] hover:text-[#D4AF37] transition" title="Edit Produk & Logo">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>
                        <button type="button" onclick="focusProductAccounts(${p.id})" class="px-2.5 py-1.5 rounded-xl bg-[#D4AF37]/8 hover:bg-[#D4AF37] border border-[#D4AF37]/15 text-[#D4AF37] hover:text-[#0B0D0F] transition flex items-center space-x-1 text-xs font-semibold" title="Kelola Stok">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                            <span class="hidden sm:inline">Stok</span>
                        </button>
                        <button type="button" onclick="promptDeleteProduct(${p.id}, '${(n || '').replace(/'/g, "\\'")}')" class="p-2 rounded-xl bg-red-500/10 hover:bg-red-500 border border-red-500/15 text-red-400 hover:text-white transition" title="Hapus Produk">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </td>`;
            tb.appendChild(tr);
        });
    }

    function filterTableProducts() {
        const q = document.getElementById('admin-table-search').value.toLowerCase().trim();
        if (!q) { renderAdminTable(adminProducts); return; }
        renderAdminTable(adminProducts.filter(p => (p.name || p.title || '').toLowerCase().includes(q) || (p.description || '').toLowerCase().includes(q)));
    }

    /* =========================================================
     * TAMBAH PRODUK DENGAN UPLOAD LOGO (FORMDATA)
     * ========================================================= */
    async function handleCreateProduct(e) {
        e.preventDefault();
        const f = e.target;
        const btn = document.getElementById('btn-submit-product');
        const t = document.getElementById('btn-product-text');
        const s = document.getElementById('btn-product-spinner');

        btn.disabled = true;
        t.textContent = 'Menyimpan...';
        s.classList.remove('hidden');

        try {
            const formData = new FormData();
            formData.append('name', f.name.value.trim());
            formData.append('price', f.price.value);
            formData.append('description', f.description.value.trim());
            
            if (selectedCreateLogoFile) {
                formData.append('logo', selectedCreateLogoFile);
            }

            let response;
            try {
                response = await window.api.post('/admin/products', formData, {
                    headers: { 'Content-Type': 'multipart/form-data' }
                });
            } catch(err) {
                if (err.response?.status === 404) {
                    response = await window.api.post('/api/admin/products', formData, {
                        headers: { 'Content-Type': 'multipart/form-data' }
                    });
                } else {
                    throw err;
                }
            }

            f.reset();
            removeSelectedLogo('create');
            window.showToast(response.data?.message || 'Produk dan logo berhasil ditambahkan!', 'success');
            await refreshDashboard();
        } catch(error) {
            console.error('Error create product:', error);
            let msg = 'Gagal menyimpan produk.';
            if (error.response?.data?.errors) {
                const errObj = error.response.data.errors;
                const firstKey = Object.keys(errObj)[0];
                msg = errObj[firstKey][0] || msg;
            } else if (error.response?.data?.message) {
                msg = error.response.data.message;
            }
            window.showToast(msg, 'error');
        } finally {
            btn.disabled = false;
            t.textContent = 'Simpan Produk Baru';
            s.classList.add('hidden');
        }
    }

    /* =========================================================
     * MODAL & UPDATE PRODUK DENGAN FORMDATA (PUT)
     * ========================================================= */
    function openEditProductModal(productId) {
        const product = adminProducts.find(p => p.id == productId);
        if (!product) {
            window.showToast('Data produk tidak ditemukan.', 'error');
            return;
        }

        document.getElementById('edit-prod-id').value = product.id;
        document.getElementById('edit-prod-name').value = product.name || product.title || '';
        document.getElementById('edit-prod-price').value = Math.round(Number(product.price) || 0);
        document.getElementById('edit-prod-desc').value = product.description || '';
        document.getElementById('edit-product-subtitle').textContent = `Perbarui produk #${product.id}`;

        // Reset file input & new preview
        selectedEditLogoFile = null;
        const fileInput = document.getElementById('edit-prod-logo-file');
        if (fileInput) fileInput.value = '';
        const previewContainer = document.getElementById('edit-logo-preview');
        if (previewContainer) previewContainer.classList.add('hidden');

        // Tampilkan logo yang sedang aktif di backend jika ada
        const currentLogoContainer = document.getElementById('edit-current-logo-container');
        const currentLogoImg = document.getElementById('edit-current-logo-img');
        const currentLogoUrlText = document.getElementById('edit-current-logo-url-text');

        const resolvedCurrentLogo = typeof window.formatProductLogoUrl === 'function'
            ? window.formatProductLogoUrl(product)
            : (product.logo_url || product.logo || null);

        if (resolvedCurrentLogo) {
            currentLogoImg.src = resolvedCurrentLogo;
            currentLogoUrlText.textContent = resolvedCurrentLogo;
            currentLogoContainer.classList.remove('hidden');
        } else {
            currentLogoContainer.classList.add('hidden');
        }

        document.getElementById('edit-product-modal').classList.remove('hidden');
    }

    function closeEditProductModal() {
        document.getElementById('edit-product-modal').classList.add('hidden');
        removeSelectedLogo('edit');
    }

    async function handleUpdateProduct(e) {
        e.preventDefault();
        const productId = document.getElementById('edit-prod-id').value;
        if (!productId) return;

        const btn = document.getElementById('btn-update-product');
        const text = document.getElementById('btn-update-product-text');
        const spinner = document.getElementById('btn-update-product-spinner');

        btn.disabled = true;
        text.textContent = 'Menyimpan...';
        spinner.classList.remove('hidden');

        try {
            const formData = new FormData();
            // Header/Field _method: 'PUT' untuk HTTP Method Spoofing pada multipart FormData
            formData.append('_method', 'PUT');
            formData.append('name', document.getElementById('edit-prod-name').value.trim());
            formData.append('price', document.getElementById('edit-prod-price').value);
            formData.append('description', document.getElementById('edit-prod-desc').value.trim());

            if (selectedEditLogoFile) {
                formData.append('logo', selectedEditLogoFile);
            }

            let response;
            try {
                response = await window.api.post(`/admin/products/${productId}`, formData, {
                    headers: { 'Content-Type': 'multipart/form-data' }
                });
            } catch(err) {
                if (err.response?.status === 404) {
                    response = await window.api.post(`/api/admin/products/${productId}`, formData, {
                        headers: { 'Content-Type': 'multipart/form-data' }
                    });
                } else {
                    throw err;
                }
            }

            closeEditProductModal();
            window.showToast(response.data?.message || 'Produk dan logo berhasil diperbarui!', 'success');
            await refreshDashboard();
        } catch(error) {
            console.error('Error update product:', error);
            let msg = 'Gagal memperbarui produk.';
            if (error.response?.data?.errors) {
                const errObj = error.response.data.errors;
                const firstKey = Object.keys(errObj)[0];
                msg = errObj[firstKey][0] || msg;
            } else if (error.response?.data?.message) {
                msg = error.response.data.message;
            }
            window.showToast(msg, 'error');
        } finally {
            btn.disabled = false;
            text.textContent = 'Simpan Perubahan';
            spinner.classList.add('hidden');
        }
    }

    /* =========================================================
     * STOK AKUN PREMIUM
     * ========================================================= */
    async function handleCreateStock(e) {
        e.preventDefault();
        const f = e.target;
        const pid = f.product_id.value;
        const em = f.email.value.trim();
        const pw = f.password.value;

        if (!pid) { window.showToast('Pilih produk dulu.', 'error'); return; }
        if (!em || !pw) { window.showToast('Email & password wajib diisi.', 'error'); return; }

        const btn = document.getElementById('btn-submit-stock');
        const t = document.getElementById('btn-stock-text');
        const sp = document.getElementById('btn-stock-spinner');

        btn.disabled = true;
        t.textContent = 'Menambahkan...';
        sp.classList.remove('hidden');

        const npid = parseInt(pid, 10);
        const rpid = isNaN(npid) ? pid : npid;
        const payload = { product_id: rpid, email: em, account_email: em, password: pw, account_password: pw, username: em };
        const eps = ['/admin/premium-accounts', '/admin/stocks', `/admin/products/${rpid}/stocks`, `/admin/products/${rpid}/premium-accounts`, '/premium-accounts', '/stocks'];
        let res = null, lastErr = null;

        for (const ep of eps) {
            try { res = await window.api.post(ep, payload); break; }
            catch(err) { lastErr = err; if (err.response?.status === 404) continue; break; }
        }

        try {
            if (!res) throw lastErr || new Error('Gagal menambahkan stok.');
            const tp = adminProducts.find(p => p.id == rpid);
            if (tp) {
                const cs = typeof window.getProductStock === 'function' ? window.getProductStock(tp) : Number(tp.available_stock ?? tp.stock ?? 0);
                tp.available_stock = cs + 1;
                tp.stock = cs + 1;
                updateStats(adminProducts);
                renderAdminTable(adminProducts);
            }
            f.email.value = '';
            f.password.value = '';
            window.showToast('Stok akun berhasil ditambahkan!', 'success');
            await refreshDashboard();
        } catch(error) {
            let msg = 'Gagal menambahkan stok.';
            if (error.response?.data?.errors) {
                const eo = error.response.data.errors;
                const fk = Object.keys(eo)[0];
                msg = eo[fk][0] || error.response.data.message || msg;
            } else if (error.response?.data?.message) {
                msg = error.response.data.message;
            } else if (error.message) {
                msg = error.message;
            }
            window.showToast(msg, 'error', 6000);
        } finally {
            btn.disabled = false;
            t.textContent = 'Tambahkan Stok Akun';
            sp.classList.add('hidden');
        }
    }

    function promptDeleteProduct(id, name) {
        productToDeleteId = id;
        document.getElementById('delete-modal-msg').textContent = `Hapus produk "${name}"? Seluruh stok terkait akan terhapus.`;
        document.getElementById('delete-confirm-modal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        productToDeleteId = null;
        document.getElementById('delete-confirm-modal').classList.add('hidden');
    }

    async function executeDeleteProduct() {
        if (!productToDeleteId) return;
        const btn = document.getElementById('btn-confirm-delete');
        btn.disabled = true;
        btn.textContent = 'Menghapus...';
        try {
            try { 
                await window.api.delete(`/admin/products/${productToDeleteId}`); 
            } catch(e) { 
                if (e.response?.status === 404) await window.api.delete(`/api/admin/products/${productToDeleteId}`); 
                else throw e; 
            }
            closeDeleteModal();
            window.showToast('Produk berhasil dihapus!', 'success');
            await refreshDashboard();
        } catch(e) {
            window.showToast(e.response?.data?.message || 'Gagal menghapus produk.', 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Ya, Hapus';
        }
    }

    async function fetchAdminAccounts() {
        const tb = document.getElementById('accounts-table-body');
        const sp = document.getElementById('refresh-accounts-spinner');
        const cb = document.getElementById('accounts-count-badge');
        const ind = document.getElementById('accounts-filter-indicator');
        if (sp) sp.classList.add('animate-spin');

        const params = new URLSearchParams();
        if (currentAccountProductFilter) params.append('product_id', currentAccountProductFilter);
        if (currentAccountStatusFilter) params.append('status', currentAccountStatusFilter);
        const qs = params.toString() ? `?${params.toString()}` : '';

        if (ind) {
            if (currentAccountProductFilter || currentAccountStatusFilter) {
                const pts = [];
                if (currentAccountProductFilter) {
                    const pr = adminProducts.find(p => p.id == currentAccountProductFilter);
                    pts.push(`Produk: ${pr ? (pr.name || pr.title) : '#' + currentAccountProductFilter}`);
                }
                if (currentAccountStatusFilter) pts.push(`Status: ${currentAccountStatusFilter === 'sold' ? 'Terjual' : 'Ready'}`);
                ind.textContent = `Filter: ${pts.join(' & ')}`;
                ind.classList.remove('hidden');
            } else {
                ind.classList.add('hidden');
            }
        }

        try {
            const r = await window.api.get(`/admin/premium-accounts${qs}`);
            let accs = [];
            if (Array.isArray(r.data)) accs = r.data;
            else if (r.data?.data && Array.isArray(r.data.data)) accs = r.data.data;
            else if (r.data?.accounts) accs = r.data.accounts;

            adminAccounts = accs;
            if (cb) cb.textContent = adminAccounts.length;
            renderAccountsTable(adminAccounts);
        } catch(e) {
            console.error('Fetch accounts error:', e);
            if (tb) tb.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-red-400">Gagal memuat data (${e.response?.data?.message || e.message || 'Error'}).</td></tr>`;
        } finally {
            if (sp) sp.classList.remove('animate-spin');
        }
    }

    function renderAccountsTable(accounts) {
        const tb = document.getElementById('accounts-table-body');
        if (!tb) return;
        if (!accounts || accounts.length === 0) {
            tb.innerHTML = '<tr><td colspan="5" class="py-8 text-center text-[#2A2E36]">Tidak ada data akun untuk filter ini.</td></tr>';
            return;
        }
        tb.innerHTML = '';
        accounts.forEach(a => {
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-[#14171C] transition';
            const pn = a.product?.name || a.product?.title || (adminProducts.find(p => p.id == a.product_id)?.name || `Produk #${a.product_id}`);
            const sold = a.status === 'sold' || a.is_sold === true || a.is_sold === 1;
            const em = a.email || a.account_email || '-';

            tr.innerHTML = `
                <td class="py-3 px-4 font-mono-code text-[#4A4F5A] font-bold">#${a.id}</td>
                <td class="py-3 px-4">
                    <span class="font-bold text-white">${pn}</span> 
                    <span class="text-[10px] text-[#4A4F5A] font-mono-code ml-1">ID:${a.product_id}</span>
                </td>
                <td class="py-3 px-4">
                    <div class="flex items-center space-x-2">
                        <span class="font-mono-code text-[#E8E6E3]">${em}</span>
                        <button type="button" onclick="window.copyCredential ? window.copyCredential('${em}', this) : null" class="p-1 rounded-md bg-white/5 hover:bg-[#D4AF37]/10 text-[#4A4F5A] hover:text-[#D4AF37] transition" title="Salin Email">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </button>
                    </div>
                </td>
                <td class="py-3 px-4 text-center">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold ${sold ? 'badge-sold' : 'badge-available'}">${sold ? 'Terjual' : 'Ready'}</span>
                </td>
                <td class="py-3 px-4 text-right">
                    <button type="button" onclick="promptDeleteAccount(${a.id}, '${em.replace(/'/g, "\\'")}')" class="p-2 rounded-xl bg-red-500/10 hover:bg-red-500 border border-red-500/15 text-red-400 hover:text-white transition" title="Hapus Akun">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </td>`;
            tb.appendChild(tr);
        });
    }

    function setAccountStatusFilter(status) {
        currentAccountStatusFilter = status;
        ['pill-status-all', 'pill-status-available', 'pill-status-sold'].forEach(id => {
            const b = document.getElementById(id);
            if (b) b.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold transition text-[#4A4F5A] hover:text-white';
        });
        if (status === 'available') document.getElementById('pill-status-available').className = 'px-3 py-1.5 rounded-lg text-xs font-semibold transition bg-[#34D399] text-[#0B0D0F] shadow';
        else if (status === 'sold') document.getElementById('pill-status-sold').className = 'px-3 py-1.5 rounded-lg text-xs font-semibold transition bg-[#F59E0B] text-[#0B0D0F] shadow';
        else document.getElementById('pill-status-all').className = 'px-3 py-1.5 rounded-lg text-xs font-semibold transition bg-[#D4AF37] text-[#0B0D0F] shadow';
        fetchAdminAccounts();
    }

    function handleAccountFilterChange() {
        currentAccountProductFilter = document.getElementById('filter-account-product')?.value || '';
        fetchAdminAccounts();
    }

    function filterAccountsList() {
        const q = document.getElementById('accounts-search-input')?.value.toLowerCase().trim() || '';
        if (!q) { renderAccountsTable(adminAccounts); return; }
        renderAccountsTable(adminAccounts.filter(a => (a.email || '').toLowerCase().includes(q) || (a.product?.name || '').toLowerCase().includes(q)));
    }

    function focusProductAccounts(pid) {
        currentAccountProductFilter = pid;
        const s = document.getElementById('filter-account-product');
        if (s) s.value = pid;
        fetchAdminAccounts();
        document.getElementById('section-premium-accounts')?.scrollIntoView({ behavior: 'smooth' });
    }

    function promptDeleteAccount(id, email) {
        accountToDeleteId = id;
        document.getElementById('delete-account-modal-msg').textContent = `Hapus akun #${id} (${email}) permanen?`;
        document.getElementById('delete-account-modal').classList.remove('hidden');
    }

    function closeDeleteAccountModal() {
        accountToDeleteId = null;
        document.getElementById('delete-account-modal').classList.add('hidden');
    }

    async function executeDeleteAccount() {
        if (!accountToDeleteId) return;
        const btn = document.getElementById('btn-confirm-delete-account');
        btn.disabled = true;
        btn.textContent = 'Menghapus...';
        try {
            try { 
                await window.api.delete(`/admin/premium-accounts/${accountToDeleteId}`); 
            } catch(e) { 
                if (e.response?.status === 404) await window.api.delete(`/api/admin/premium-accounts/${accountToDeleteId}`); 
                else throw e; 
            }
            window.showToast('Stok akun dihapus!', 'success');
            closeDeleteAccountModal();
            adminAccounts = adminAccounts.filter(a => a.id != accountToDeleteId);
            renderAccountsTable(adminAccounts);
            await refreshDashboard();
        } catch(e) {
            window.showToast(e.response?.data?.message || 'Gagal menghapus.', 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Ya, Hapus';
        }
    }
</script>
@endpush
