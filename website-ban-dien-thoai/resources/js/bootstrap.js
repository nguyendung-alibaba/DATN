import axios from 'axios';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Setup Axios
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Setup Pusher
window.Pusher = Pusher;

// Setup Echo
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: 'app-key',
    wsHost: window.location.hostname,
    wsPort: 6001,
    forceTLS: false,
    disableStats: true,
    encrypted: false,
    cluster: 'mt1', // ✅ Bắt buộc có (dù dùng Soketi)
    enabledTransports: ['ws', 'wss'],
});

// Optional: debug kết nối Pusher
window.Echo.connector.pusher.connection.bind('state_change', (states) => {
    console.log('📡 Pusher state changed:', states);
});

window.Echo.connector.pusher.connection.bind('error', (err) => {
    console.error('❌ Pusher connection error:', err);
});
