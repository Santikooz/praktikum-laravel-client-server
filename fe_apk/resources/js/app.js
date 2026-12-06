import api, { resolveApiBaseUrl } from './api';

// Daftarkan instance Axios api ke objek window global
window.api = api;
window.axios = api;
window.getApiBaseUrl = resolveApiBaseUrl;

// Helper global untuk salin ke clipboard
window.copyCredential = async function (text, buttonElement) {
    try {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
        } else {
            const tempInput = document.createElement('textarea');
            tempInput.value = text;
            tempInput.style.position = 'fixed';
            tempInput.style.opacity = '0';
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);
        }

        if (buttonElement) {
            const originalText = buttonElement.innerHTML;
            buttonElement.innerHTML = `
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>Tersalin!</span>
            `;
            setTimeout(() => {
                buttonElement.innerHTML = originalText;
            }, 2500);
        }
        return true;
    } catch (err) {
        console.error('Gagal menyalin:', err);
        alert('Gagal menyalin otomatis. Silakan salin teks secara manual.');
        return false;
    }
};

// Helper format Rupiah
window.formatRupiah = function (amount) {
    if (amount === undefined || amount === null) return 'Rp 0';
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(Number(amount));
};
