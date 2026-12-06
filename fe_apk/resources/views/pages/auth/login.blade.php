@extends('layouts.app')

@section('title', 'Masuk ke Akun — DigitalVault')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 glass-panel p-8 sm:p-10 rounded-3xl relative overflow-hidden animate-fade-in-up">
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-[#D4AF37]/[0.06] rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -left-16 w-40 h-40 bg-[#D4AF37]/[0.04] rounded-full blur-3xl pointer-events-none"></div>

        <div class="text-center relative">
            <div class="inline-flex p-3 rounded-2xl bg-[#D4AF37]/10 text-[#D4AF37] border border-[#D4AF37]/20 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h2 class="text-3xl font-extrabold tracking-tight text-white">Selamat Datang</h2>
            <p class="mt-2 text-sm text-[#7A7D85]">Masuk untuk mengakses katalog dan riwayat akun Anda</p>
        </div>

        <div id="login-error-box" class="hidden p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm flex items-start space-x-3">
            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span id="login-error-message">Email atau kata sandi tidak valid.</span>
        </div>

        <form id="login-form" class="mt-8 space-y-6" onsubmit="handleLoginSubmit(event)">
            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-2">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#4A4F5A]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                        </div>
                        <input id="email" name="email" type="email" required autocomplete="email" placeholder="nama@email.com" class="w-full pl-11 pr-4 py-3 rounded-xl input-dark text-sm">
                    </div>
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#9CA0A8] mb-2">Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#4A4F5A]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••" class="w-full pl-11 pr-11 py-3 rounded-xl input-dark text-sm">
                        <button type="button" onclick="togglePasswordVisibility('password')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#4A4F5A] hover:text-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
            <div>
                <button type="submit" id="login-submit-btn" class="w-full py-3.5 px-4 rounded-xl text-sm font-semibold btn-gold flex items-center justify-center space-x-2 active:scale-[0.98]">
                    <span id="login-btn-text">Masuk Sekarang</span>
                    <svg id="login-btn-spinner" class="hidden animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </button>
            </div>
            <div class="text-center text-sm text-[#7A7D85]">
                Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-[#D4AF37] hover:text-[#E6C645] ml-1 transition underline-offset-4 hover:underline">Daftar di sini</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => { if (window.AuthStorage && window.AuthStorage.isAuthenticated()) window.location.href = "{{ route('catalog') }}"; });
    function togglePasswordVisibility(fieldId) { const i = document.getElementById(fieldId); i.type = i.type === 'password' ? 'text' : 'password'; }

    async function handleLoginSubmit(event) {
        event.preventDefault();
        const form = event.target; const email = form.email.value.trim(); const password = form.password.value;
        const errorBox = document.getElementById('login-error-box'); const errorMessage = document.getElementById('login-error-message');
        const submitBtn = document.getElementById('login-submit-btn'); const btnText = document.getElementById('login-btn-text'); const btnSpinner = document.getElementById('login-btn-spinner');
        errorBox.classList.add('hidden'); submitBtn.disabled = true; btnText.textContent = 'Memverifikasi...'; btnSpinner.classList.remove('hidden');
        try {
            const response = await window.api.post('/login', { email, password });
            const token = response.data?.access_token || response.data?.token || response.data?.data?.access_token || response.data?.data?.token;
            const user = response.data?.user || response.data?.data?.user || { email, name: email.split('@')[0] };
            if (!token) throw new Error('Respons API tidak menyertakan access_token.');
            const urlParams = new URLSearchParams(window.location.search);
            const productIdParam = urlParams.get('product_id');
            if (productIdParam) sessionStorage.setItem('pending_checkout_product_id', productIdParam);
            localStorage.setItem('access_token', token); localStorage.setItem('auth_user', JSON.stringify(user));
            if (window.AuthStorage) { window.AuthStorage.setToken(token); window.AuthStorage.setUser(user); }
            window.showToast('Login berhasil! Mengalihkan...', 'success');
            setTimeout(() => { window.location.href = "{{ route('catalog') }}"; }, 700);
        } catch (error) {
            let message = 'Terjadi kesalahan saat masuk.';
            if (error.response?.data?.message) message = error.response.data.message;
            else if (error.response?.data?.error) message = error.response.data.error;
            else if (error.message) message = error.message;
            errorMessage.textContent = message; errorBox.classList.remove('hidden'); window.showToast(message, 'error');
        } finally { submitBtn.disabled = false; btnText.textContent = 'Masuk Sekarang'; btnSpinner.classList.add('hidden'); }
    }
</script>
@endpush
