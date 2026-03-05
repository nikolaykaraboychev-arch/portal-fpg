import axios from 'axios';

window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Global error handling for axios requests
window.axios.interceptors.response.use(
    response => response,
    error => {
        // Handle CSRF token mismatch (419)
        if (error.response?.status === 419) {
            window.location.reload();
            return;
        }

        // Handle unauthorized (401)
        if (error.response?.status === 401) {
            window.location.href = '/login';
            return;
        }

        // Handle forbidden (403)
        if (error.response?.status === 403) {
            console.error('Access denied');
        }

        // Handle server errors (500+)
        if (error.response?.status >= 500) {
            console.error('Server error:', error.response.data?.message || 'Unknown error');
        }

        return Promise.reject(error);
    }
);

// Add request interceptor to show loading state
window.axios.interceptors.request.use(
    config => {
        document.body.classList.add('loading');
        return config;
    },
    error => {
        document.body.classList.remove('loading');
        return Promise.reject(error);
    }
);

window.axios.interceptors.response.use(
    response => {
        document.body.classList.remove('loading');
        return response;
    },
    error => {
        document.body.classList.remove('loading');
        return Promise.reject(error);
    }
);