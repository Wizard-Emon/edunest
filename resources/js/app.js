import './bootstrap';
import Alpine from 'alpinejs';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import Chart from 'chart.js/auto';
import Swiper from 'swiper/bundle';

// Alpine
window.Alpine = Alpine;
Alpine.start();

// Laravel Echo / Reverb
window.Pusher = Pusher;
window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 8080,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'http') === 'https',
    enabledTransports: ['ws', 'wss'],
});

// Expose to window for Blade use
window.Chart = Chart;
window.Swiper = Swiper;

// Real-time notification listener (if logged in user id is set)
document.addEventListener('DOMContentLoaded', () => {
    const userId = document.head.querySelector('meta[name="user-id"]')?.content;
    if (userId && window.Echo) {
        window.Echo.private(`user.${userId}`)
            .listen('NewNotificationEvent', (e) => {
                const bell = document.querySelector('[data-notification-count]');
                if (bell) {
                    const current = parseInt(bell.textContent) || 0;
                    bell.textContent = current + 1;
                    bell.classList.remove('hidden');
                }
            });
    }
});
