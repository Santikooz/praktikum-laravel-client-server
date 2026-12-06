@extends('layouts.app')

@section('title', 'Daftar Akun Baru — DigitalVault')

@section('content')
<div class="min-h-[85vh] flex items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 glass-panel p-8 sm:p-10 rounded-3xl relative overflow-hidden animate-fade-in-up">
        <div class="absolute -top-24 -left-24 w-48 h-48 bg-[#D4AF37]/[0.06] rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -right-16 w-40 h-40 bg-[#D4AF37]/[0.04] rounded-full blur-3xl pointer-events-none"></div>

        <div class="text-center relative">
            <div class="inline-flex p-3 rounded-2xl bg-[#D4AF37]/10 text-[#D4AF37] border border-[#D4AF37]/20 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
            </div>
            <h2 class="text-3xl font-extrabold tracking-tight text-white">Buat Akun Baru</h2>
            <p class="mt-2 text-sm text-[#7A7D85]">Dapatkan akses instan ke seluruh katalog akun digital</p>
        </div>

        <div id="register-error-box" class="hidden p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm flex items-start space-x-3">
            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div id="register-error-message">Terjadi kesalahan.</div>
        </div>

        <form id="register-form" class="mt-8 space-y-5" onsubmit="handleRegisterSubmit(event)">
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-2">Nama Lengkap</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#4A4F5A]"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></div>
                    <input id="name" name="name" type="text" required placeholder="Budi Pratama" class="w-full pl-11 pr-4 py-3 rounded-xl input-dark text-sm">
                </div>
            </div>
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-2">Alamat Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#4A4F5A]"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg></div>
                    <input id="email" name="email" type="email" required autocomplete="email" placeholder="nama@email.com" class="w-full pl-11 pr-4 py-3 rounded-xl input-dark text-sm">
                </div>
            </div>
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-2">Kata Sandi</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#4A4F5A]"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg></div>
                    <input id="password" name="password" type="password" required placeholder="Minimal 8 karakter" minlength="6" class="w-full pl-11 pr-4 py-3 rounded-xl input-dark text-sm">
                </div>
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-2">Konfirmasi Kata Sandi</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#4A4F5A]"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg></div>
                    <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="Ulangi kata sandi" class="w-full pl-11 pr-4 py-3 rounded-xl input-dark text-sm">
                </div>
            </div>
            <div class="pt-2">
                <button type="submit" id="register-submit-btn" class="w-full py-3.5 px-4 rounded-xl text-sm font-semibold btn-gold flex items-center justify-center space-x-2 active:scale-[0.98]">
                    <span id="register-btn-text">Daftar Akun</span>
                    <svg id="register-btn-spinner" class="hidden animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </button>
            </div>
            <div class="text-center text-sm text-[#7A7D85]">
                Sudah memiliki akun? <a href="{{ route('login') }}" class="font-semibold text-[#D4AF37] hover:text-[#E6C645] ml-1 transition underline-offset-4 hover:underline">Masuk sekarang</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => { if (window.AuthStorage && window.AuthStorage.isAuthenticated()) window.location.href = "{{ route('catalog') }}"; });

    async function handleRegisterSubmit(event) {
        event.preventDefault();
        const form = event.target; const name = form.name.value.trim(); const email = form.email.value.trim(); const password = form.password.value; const password_confirmation = form.password_confirmation.value;
        const errorBox = document.getElementById('register-error-box'); const errorMessage = document.getElementById('register-error-message');
        const submitBtn = document.getElementById('register-submit-btn'); const btnText = document.getElementById('register-btn-text'); const btnSpinner = document.getElementById('register-btn-spinner');
        if (password !== password_confirmation) { errorMessage.textContent = 'Konfirmasi kata sandi tidak cocok!'; errorBox.classList.remove('hidden'); window.showToast('Konfirmasi kata sandi tidak cocok!', 'error'); return; }
        errorBox.classList.add('hidden'); submitBtn.disabled = true; btnText.textContent = 'Mendaftarkan...'; btnSpinner.classList.remove('hidden');
        try {
            const response = await window.api.post('/register', { name, email, password, password_confirmation });
            let token = response.data?.access_token || response.data?.token || response.data?.data?.access_token || response.data?.data?.token;
            let user = response.data?.user || response.data?.data?.user || { name, email };
            if (!token) { const loginRes = await window.api.post('/login', { email, password }).catch(() => null); if (loginRes?.data) { token = loginRes.data?.access_token || loginRes.data?.token || loginRes.data?.data?.access_token; user = loginRes.data?.user || loginRes.data?.data?.user || user; } }
            if (token) { localStorage.setItem('access_token', token); localStorage.setItem('auth_user', JSON.stringify(user)); if (window.AuthStorage) { window.AuthStorage.setToken(token); window.AuthStorage.setUser(user); } window.showToast('Pendaftaran berhasil!', 'success'); setTimeout(() => { window.location.href = "{{ route('catalog') }}"; }, 800); }
            else { window.showToast('Pendaftaran berhasil! Silakan masuk.', 'success'); setTimeout(() => { window.location.href = "{{ route('login') }}"; }, 1000); }
        } catch (error) {
            let message = 'Gagal melakukan pendaftaran.';
            if (error.response?.data?.errors) { const e = error.response.data.errors; const k = Object.keys(e)[0]; message = e[k][0] || message; } else if (error.response?.data?.message) message = error.response.data.message;
            errorMessage.textContent = message; errorBox.classList.remove('hidden'); window.showToast(message, 'error');
        } finally { submitBtn.disabled = false; btnText.textContent = 'Daftar Akun'; btnSpinner.classList.add('hidden'); }
    }
</script>
@endpush
