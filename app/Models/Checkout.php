<?php
// Giá sản phẩm cố định để demo
$total = 35000000 + 300000; 

// Lấy dữ liệu từ form
$name    = $_POST['name'];
$phone   = $_POST['phone'];
$address = $_POST['address'];
$note    = $_POST['note'] ?? '';
$code    = strtoupper(trim($_POST['discount_code'] ?? ''));
$payment = $_POST['payment'];

// Xử lý mã giảm giá
$discount = 0;
if ($code === 'FONA100') {
    $discount = 100000;
} elseif ($code === 'FONA10') {
    $discount = $total * 0.10;
}

// Tính lại tổng tiền
$final_total = $total - $discount;

// Xuất kết quả đơn hàng
echo "<h2>✅ Đặt hàng thành công!</h2>";
echo "<p><strong>Khách hàng:</strong> $name</p>";
echo "<p><strong>Điện thoại:</strong> $phone</p>";
echo "<p><strong>Địa chỉ:</strong> $address</p>";
echo "<p><strong>Ghi chú:</strong> $note</p>";
echo "<p><strong>Phương thức thanh toán:</strong> " . ($payment == 'Chuyển khoản' ? 'MoMo' : 'Thanh toán khi nhận hàng') . "</p>";
echo "<p><strong>Mã giảm giá:</strong> " . ($code ?: 'Không có') . "</p>";
echo "<p><strong>Tổng thanh toán:</strong> " . number_format($final_total, 0, ',', '.') . "₫</p>";
?>