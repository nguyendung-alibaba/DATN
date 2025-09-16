export default function listenToDonHang() {
    const donhangElements = document.querySelectorAll('[data-donhang-id]');
    const tableBody = document.querySelector('#orders-table-body'); // Đặt ID này cho thẻ <tbody> của bảng đơn hàng

    if (donhangElements.length === 0) {
        console.warn('⚠️ Không tìm thấy phần tử chứa data-donhang-id! Trang có thể không hiển thị bảng đơn hàng.');
        // Không return ở đây để vẫn lắng nghe DonHangCreated nếu có
    }

    // 1. Lắng nghe cập nhật trạng thái đơn hàng (Private Channel)
    donhangElements.forEach((el) => {
        const donhangId = el.dataset.donhangId;

        if (!donhangId) return;
        try {
            window.Echo.private(`donhang.${donhangId}`)
                .listen('.TrangThaiDonHangUpdated', (data) => {
                    console.log(`✅ Đơn hàng #${donhangId} được cập nhật:`, data);

                    const rowToUpdate = document.querySelector(`tr[data-donhang-id="${data.donHangId}"]`);

                    if (rowToUpdate) {
                        const statusCell = rowToUpdate.querySelector('.trang-thai-cell'); // Thêm class này vào <td> trạng thái
                        if (statusCell && data.newStatusHtml) {
                            statusCell.innerHTML = data.newStatusHtml;
                        } else if (statusCell && data.newStatusText) {
                            statusCell.textContent = data.newStatusText;
                        }

                        // Cập nhật cột Thao tác nếu bạn gửi newActionsHtml từ server
                        const actionsCell = rowToUpdate.querySelector('.thao-tac-cell'); // Thêm class này vào <td> thao tác
                        if (actionsCell && data.newActionsHtml) {
                            actionsCell.innerHTML = data.newActionsHtml;
                        }

                        // Hiệu ứng highlight nhẹ
                        rowToUpdate.style.transition = 'background-color 0.5s ease';
                        rowToUpdate.style.backgroundColor = '#e6ffe6'; // Màu xanh nhạt
                        setTimeout(() => {
                            rowToUpdate.style.backgroundColor = ''; // Quay về màu ban đầu
                        }, 1500);
                    }
                })
                .error((error) => {
                    console.error(`❌ Lỗi khi lắng nghe donhang.${donhangId}:`, error);
                    if (error.status === 403) {
                        console.error('Lỗi xác thực channel. Kiểm tra /broadcasting/auth route.');
                    }
                });
        } catch (err) {
            console.error(`❌ Exception khi đăng ký kênh donhang.${donhangId}:`, err);
        }
    });

    // 2. Lắng nghe đơn hàng mới được tạo (Public Channel)
    window.Echo.channel('donhangs')
    .listen('.DonHangCreated', (e) => {
        console.log('📢 Đơn hàng mới:', e.donHang);
        // Ví dụ: chèn thêm vào danh sách đơn hàng
        // Hoặc: location.reload() nếu đơn giản
        location.reload();
    });

    // 3. Lắng nghe tin nhắn chat (Private Channel)
    window.Echo.private('chat')
    .listen('NewChatMessage', (e) => {
        console.log('📥 New message:', e.message);

        const chatBox = document.getElementById('chat-box');
        if (chatBox) {
            chatBox.innerHTML += `<div><strong>${e.message.user}:</strong> ${e.message.content} <span style="color:gray;">(${e.message.time})</span></div>`;
            chatBox.scrollTop = chatBox.scrollHeight; // Cuộn xuống cuối chatbox
        }
    });
}