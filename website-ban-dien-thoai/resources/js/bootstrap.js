import axios from 'axios';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Cấu hình axios
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Cấu hình Pusher
window.Pusher = Pusher;

// Khởi tạo Echo với cấu hình nâng cao
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    wsHost: window.location.hostname,
    wsPort: 6001,
    wssPort: 6001, // Port cho kết nối bảo mật
    forceTLS: false, // Chỉ đặt true nếu bạn dùng HTTPS
    encrypted: true, // Mã hóa kết nối
    disableStats: true,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    enabledTransports: ['ws', 'wss'], // Chỉ sử dụng WebSockets
    authEndpoint: '/broadcasting/auth', // Endpoint xác thực
    auth: {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        }
    }
});