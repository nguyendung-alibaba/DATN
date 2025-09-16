@extends('client.layouts.app') {{-- Kế thừa layout master --}}

@section('title', 'Chính sách & Điều khoản Fona') {{-- Đặt tiêu đề riêng cho trang này --}}
@section('styles')
@section('content')
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chính sách Fona</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --success-color: #10b981;
            --gradient-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
        }
        .page-header {
            background: var(--gradient-bg);
            color: white;
            padding: 60px 0;
            text-align: center;
        }
        .policy-card {
            border-left: 5px solid var(--primary-color);
            background: white;
            padding: 30px;
            margin-bottom: 20px;
            border-radius: 10px;
        }
        .btn-primary {
            background: var(--gradient-bg);
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
        }
        .floating-phone {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: var(--success-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            text-decoration: none;
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.4);
            animation: pulse 2s infinite;
            z-index: 1000;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .brand-logo {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
            text-decoration: none;
        }
        @media (max-width: 768px) {
            .page-header {
                padding: 40px 0;
            }
        }
    </style>
</head>
<body>
    <header class="page-header">
        <div class="container">
            <h1 class="display-5 fw-bold">Chính sách & Điều khoản</h1>
            <p class="lead">Cam kết bảo vệ quyền lợi khách hàng tối đa</p>
        </div>
    </header>
    <main class="container my-5">
        <div class="row">
            <div class="col-12">
                <div class="policy-card">
                    <h4 class="fw-bold text-primary mb-3">
                        <i class="fas fa-undo-alt me-2"></i>
                        Chính sách đổi trả
                    </h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <h6 class="fw-semibold">✅ Điều kiện đổi trả:</h6>
                            <ul class="text-muted">
                                <li>Trong vòng 15 ngày kể từ ngày mua</li>
                                <li>Sản phẩm còn nguyên tem, hộp, phụ kiện</li>
                                <li>Không có dấu hiệu sử dụng, va đập</li>
                                <li>Còn đầy đủ hóa đơn, chứng từ</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-semibold">💰 Chính sách hoàn tiền:</h6>
                            <ul class="text-muted">
                                <li>Hoàn 100% nếu lỗi do nhà sản xuất</li>
                                <li>Hoàn 95% nếu đổi ý trong 7 ngày</li>
                                <li>Hoàn tiền trong 3-5 ngày làm việc</li>
                                <li>Hỗ trợ đổi sản phẩm khác cùng giá trị</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="policy-card">
                    <h4 class="fw-bold text-primary mb-3">
                        <i class="fas fa-shield-alt me-2"></i>
                        Chính sách bảo hành
                    </h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <h6 class="fw-semibold">🔧 Thời gian bảo hành:</h6>
                            <ul class="text-muted">
                                <li>Điện thoại: 12-24 tháng (tùy hãng)</li>
                                <li>Phụ kiện: 6-12 tháng</li>
                                <li>Bảo hành mở rộng có phí</li>
                                <li>Bảo hành tại cửa hàng và trung tâm ủy quyền</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-semibold">⚡ Dịch vụ bảo hành:</h6>
                            <ul class="text-muted">
                                <li>Sửa chữa miễn phí lỗi kỹ thuật</li>
                                <li>Thay thế linh kiện chính hãng</li>
                                <li>Cho máy dùng thử khi sửa chữa</li>
                                <li>Bảo hành chuyển tiếp khi chuyển nhượng</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="policy-card">
                    <h4 class="fw-bold text-primary mb-3">
                        <i class="fas fa-truck me-2"></i>
                        Chính sách giao hàng
                    </h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <h6 class="fw-semibold">🚚 Thời gian giao hàng:</h6>
                            <ul class="text-muted">
                                <li>Nội thành HN, HCM: 2-4 giờ</li>
                                <li>Ngoại thành: 1-2 ngày</li>
                                <li>Tỉnh thành khác: 2-5 ngày</li>
                                <li>Miền núi, hải đảo: 5-7 ngày</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-semibold">💸 Phí giao hàng:</h6>
                            <ul class="text-muted">
                                <li>Miễn phí đơn hàng từ 500.000đ</li>
                                <li>Nội thành: 30.000đ</li>
                                <li>Ngoại thành: 50.000đ</li>
                                <li>Tỉnh thành: 30.000-80.000đ</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="policy-card">
                    <h4 class="fw-bold text-primary mb-3">
                        <i class="fas fa-credit-card me-2"></i>
                        Chính sách thanh toán
                    </h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <h6 class="fw-semibold">💳 Phương thức thanh toán:</h6>
                            <ul class="text-muted">
                                <li>Tiền mặt tại cửa hàng</li>
                                <li>Chuyển khoản ngân hàng</li>
                                <li>Thẻ tín dụng, ghi nợ</li>
                                <li>Ví điện tử: MoMo, ZaloPay, VNPay</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-semibold">🏦 Hỗ trợ trả góp:</h6>
                            <ul class="text-muted">
                                <li>Trả góp 0% lãi suất 6-12 tháng</li>
                                <li>Thẻ tín dụng các ngân hàng</li>
                                <li>Công ty tài chính: Home Credit, FE Credit</li>
                                <li>Duyệt nhanh chỉ 15 phút</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="policy-card">
                    <h4 class="fw-bold text-primary mb-3">
                        <i class="fas fa-user-shield me-2"></i>
                        Chính sách bảo mật thông tin
                    </h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <h6 class="fw-semibold">🔒 Cam kết bảo mật:</h6>
                            <ul class="text-muted">
                                <li>Mã hóa SSL 256-bit cho website</li>
                                <li>Không chia sẻ thông tin khách hàng</li>
                                <li>Bảo vệ thông tin thanh toán</li>
                                <li>Tuân thủ luật Bảo vệ dữ liệu cá nhân</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-semibold">📧 Sử dụng thông tin:</h6>
                            <ul class="text-muted">
                                <li>Xử lý đơn hàng và giao hàng</li>
                                <li>Hỗ trợ khách hàng và bảo hành</li>
                                <li>Thông báo khuyến mãi (nếu đồng ý)</li>
                                <li>Cải thiện dịch vụ và sản phẩm</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="policy-card">
                    <h4 class="fw-bold text-primary mb-3">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Điều khoản sử dụng
                    </h4>
                    <div class="row g-3">
                        <div class="col-12">
                            <h6 class="fw-semibold">📋 Quy định chung:</h6>
                            <ul class="text-muted">
                                <li>Khách hàng phải cung cấp thông tin chính xác khi đặt hàng</li>
                                <li>FONA có quyền từ chối phục vụ các trường hợp vi phạm quy định</li>
                                <li>Giá sản phẩm có thể thay đổi mà không cần báo trước</li>
                                <li>Khuyến mãi áp dụng theo điều kiện cụ thể từng chương trình</li>
                                <li>Tranh chấp sẽ được giải quyết theo pháp luật Việt Nam</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card bg-light border-0">
                    <div class="card-body text-center p-4">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-phone-alt me-2 text-success"></i>
                            Cần hỗ trợ thêm?
                        </h5>
                        <p class="text-muted mb-4">
                            Liên hệ hotline <strong class="text-primary">1800-1234</strong>
                             hoặc email <strong class="text-primary">support@fona.vn</strong>
                             để được tư vấn chi tiết về các chính sách.
                        </p>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <a href="tel:18001234" class="btn btn-primary">
                                <i class="fas fa-phone me-2"></i>Gọi ngay
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <a href="tel:18001234" class="floating-phone">
        <i class="fas fa-phone-alt"></i>
    </a>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
@endsection