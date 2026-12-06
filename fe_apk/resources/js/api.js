import axios from 'axios';

/**
 * Mendapatkan Base URL API secara dinamis pada saat runtime:
 * 1. Tag <meta name="api-base-url"> di HTML Blade (selalu membaca .env terkini pada setiap reload browser)
 * 2. import.meta.env.VITE_API_BASE_URL (dari file .env saat build/dev)
 * 3. Default fallback ke IP backend aktif
 */
function resolveApiBaseUrl() {
    let url = '';

    // Prioritas 1: Ambil dari meta tag Blade di DOM HTML (paling dinamis, runtime)
    if (typeof document !== 'undefined') {
        const metaTag = document.querySelector('meta[name="api-base-url"]');
        if (metaTag && metaTag.getAttribute('content')) {
            url = metaTag.getAttribute('content').trim();
        }
    }

    // Prioritas 2: import.meta.env jika meta tag belum ada
    if (!url && typeof import.meta !== 'undefined' && import.meta.env && import.meta.env.VITE_API_BASE_URL) {
        url = import.meta.env.VITE_API_BASE_URL.trim();
    }

    // Prioritas 3: Default fallback
    if (!url) {
        url = 'http://10.212.189.215:8000/api';
    }

    // Bersihkan trailing slash berlebih
    url = url.replace(/\/+$/, '');

    // Normalisasi: pastikan berakhiran /api jika pengguna hanya memasukkan IP:PORT
    if (!url.endsWith('/api')) {
        url += '/api';
    }

    return url;
}

const api = axios.create({
    baseURL: resolveApiBaseUrl(),
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
    },
    timeout: 15000,
});

/**
 * 2. Request Interceptor:
 * - Selalu sinkronkan baseURL dengan meta tag HTML Blade secara realtime
 * - Cegah duplikasi /api jika endpoint diawali /api
 * - Sisipkan Authorization: Bearer <token> jika token tersimpan di localStorage
 */
api.interceptors.request.use(
    (config) => {
        // Dinamisasi Base URL runtime
        const currentBaseUrl = resolveApiBaseUrl();
        config.baseURL = currentBaseUrl;

        // Cegah duplikasi /api jika url diawali /api dan baseURL sudah berakhiran /api
        if (config.baseURL && config.baseURL.endsWith('/api') && config.url && config.url.startsWith('/api/')) {
            config.url = config.url.replace(/^\/api/, '');
        }

        const token = localStorage.getItem('access_token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }

        // Jika payload adalah FormData, hapus Content-Type default (application/json)
        // agar browser secara otomatis mengatur multipart/form-data beserta boundary yang valid
        if (config.data instanceof FormData) {
            if (config.headers && config.headers['Content-Type']) {
                delete config.headers['Content-Type'];
            }
        }
        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

/**
 * 3. Response Interceptor (Global Error Handling):
 * - Status 401: Hapus token, tampilkan toast 'Sesi telah berakhir, silakan login kembali', lalu redirect ke /login.
 * - Network Error / Status 500: Tampilkan banner merah dengan URL API yang dituju agar mudah ditelusuri.
 */
api.interceptors.response.use(
    (response) => {
        // Sembunyikan banner network error jika request berhasil
        if (typeof window.hideNetworkErrorBanner === 'function') {
            window.hideNetworkErrorBanner();
        }
        window.dispatchEvent(new CustomEvent('api:online'));
        return response;
    },
    (error) => {
        // A. Penanganan 401 Unauthorized (Token Kedaluwarsa / Tidak Valid)
        if (error.response && error.response.status === 401) {
            localStorage.removeItem('access_token');
            localStorage.removeItem('auth_user');

            if (typeof window.showToast === 'function') {
                window.showToast('Sesi telah berakhir, silakan login kembali', 'error', 4000);
            }

            const currentPath = window.location.pathname;
            if (currentPath !== '/login' && currentPath !== '/register') {
                setTimeout(() => {
                    window.location.href = '/login';
                }, 1200);
            }
        } 
        // B. Penanganan Network Error atau Status 500 (Server Mati / Jaringan Putus)
        else if (
            !error.response || 
            error.response.status >= 500 || 
            error.code === 'ERR_NETWORK' || 
            error.message?.includes('Network Error')
        ) {
            const currentUrl = resolveApiBaseUrl();
            const errorMsg = `Gagal terhubung ke Server API (${currentUrl}). Pastikan server backend aktif di IP tersebut.`;
            
            if (typeof window.showNetworkErrorBanner === 'function') {
                window.showNetworkErrorBanner(errorMsg);
            }
            
            window.dispatchEvent(new CustomEvent('api:offline', { detail: { message: errorMsg } }));
        }

        return Promise.reject(error);
    }
);

export default api;
export { api, resolveApiBaseUrl };
