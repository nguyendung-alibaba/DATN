import './bootstrap';
import listenToDonHang from './modules/donhang-realtime';
document.addEventListener('DOMContentLoaded', () => {
    // Các khởi tạo JS khác của bạn ở đây

    // Khởi tạo các listener realtime
    listenToDonHang();
});

