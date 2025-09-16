import axios from 'axios';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js'; // Đảm bảo đã cài đặt pusher-js: npm install pusher-js

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    wsHost: import.meta.env.VITE_WEBSOCKETS_SERVER_HOST || window.location.hostname,
    wsPort: import.meta.env.VITE_WEBSOCKETS_SERVER_PORT || 6001,
    // wssPort: import.meta.env.VITE_WEBSOCKETS_SERVER_PORT || 6001, // Có thể comment hoặc xóa dòng này
    forceTLS: false, // <-- QUAN TRỌNG: Đặt là FALSE vì bạn dùng HTTP
    disableStats: true,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    encrypted: false, // <-- QUAN TRỌNG: Đặt là FALSE vì bạn dùng HTTP
    enabledTransports: ['ws'], // <-- QUAN TRỌNG: Chỉ cho phép 'ws' (websocket không bảo mật)
    auth: {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        }
    }
});

// Thêm các log debug kết nối Echo (rất hữu ích)
window.Echo.connector.pusher.connection.bind('connected', () => {
    console.log('Echo client connected successfully!');
});
window.Echo.connector.pusher.connection.bind('disconnected', () => {
    console.log('Echo client disconnected!');
});
window.Echo.connector.pusher.connection.bind('error', (err) => {
    console.error('Echo client connection error:', err);
});
window.Echo.connector.pusher.connection.bind('state_change', (states) => {
    console.log('Echo client state changed:', states.current);
});

// Cấu hình Echo để lắng nghe sự kiện từ kênh 'donhang'
const donHangId = document.querySelector('[data-donhang-id]')?.dataset?.donHangId; // <-- CHÚ Ý CHỮ HOA CHỮ THƯỜNG Ở dataset?.donHangId

if (donHangId) {
    console.log('Đang lắng nghe đơn hàng ID:', donHangId);
    window.Echo.private(`donhang.${donHangId}`)
        .listen('.TrangThaiDonHangUpdated', (e) => {
            console.log('Đơn hàng cập nhật realtime:', e);
            alert('Trạng thái đơn hàng ' + e.donHangId + ' đã được cập nhật!'); // Để test
            location.reload(); // hoặc cập nhật DOM
        })
        .error((error) => {
            console.error('Lỗi khi lắng nghe private channel:', error);
            if (error.status === 403) {
                console.error('Lỗi xác thực channel. Kiểm tra /broadcasting/auth route và CSRF token.');
            }
        });
} else {
    // Đây là điều quan trọng cho trang "Danh sách đơn hàng"
    console.error('Không tìm thấy phần tử chứa data-donhang-id! Lắng nghe realtime cho một ID cụ thể không khả dụng.');
    console.log('Nếu đây là trang danh sách, bạn cần lắng nghe một kênh chung hoặc lắng nghe từng đơn hàng.');
}