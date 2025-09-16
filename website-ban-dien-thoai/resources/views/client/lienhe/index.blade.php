@extends('client.layouts.app') {{-- Kế thừa layout master --}}

@section('title', 'Liên hệ với Fona') {{-- Đặt tiêu đề riêng cho trang này --}}
@section('styles')
@section('content')
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ với Fona</title>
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
        .contact-info {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 20px;
        }
        .contact-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            flex-shrink: 0;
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
            <h1 class="display-5 fw-bold">Liên hệ với chúng tôi</h1>
            <p class="lead">Hỗ trợ khách hàng 24/7 - Luôn sẵn sàng phục vụ bạn</p>
        </div>
    </header>
    <main class="container my-5">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="contact-info d-flex align-items-center">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Hotline bán hàng</h5>
                        <p class="mb-0 text-muted">1800-1234 (Miễn phí)</p>
                        <small class="text-success">Hoạt động 24/7</small>
                    </div>
                </div>
                <div class="contact-info d-flex align-items-center">
                    <div class="contact-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Hỗ trợ kỹ thuật</h5>
                        <p class="mb-0 text-muted">1800-5678 (Miễn phí)</p>
                        <small class="text-success">8:00 - 22:00 hàng ngày</small>
                    </div>
                </div>
                <div class="contact-info d-flex align-items-center">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Email</h5>
                        <p class="mb-0 text-muted">support@fona.vn</p>
                        <small class="text-info">Phản hồi trong 2 giờ</small>
                    </div>
                </div>
                <div class="contact-info d-flex align-items-center">
                    <div class="contact-icon">
                        <i class="fab fa-facebook-messenger"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Chat trực tuyến</h5>
                        <p class="mb-0 text-muted">Facebook, Zalo, Website</p>
                        <small class="text-success">Trực tuyến 24/7</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Gửi tin nhắn cho chúng tôi</h5>
                        <form>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Họ và tên *</label>
                                <input type="text" class="form-control" placeholder="Nhập họ tên của bạn">
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Số điện thoại *</label>
                                    <input type="tel" class="form-control" placeholder="Nhập số điện thoại">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" class="form-control" placeholder="Nhập email">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Chủ đề</label>
                                <select class="form-select">
                                    <option>Tư vấn sản phẩm</option>
                                    <option>Khiếu nại, góp ý</option>
                                    <option>Bảo hành sản phẩm</option>
                                    <option>Hợp tác kinh doanh</option>
                                    <option>Khác</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nội dung tin nhắn *</label>
                                <textarea class="form-control" rows="4" placeholder="Nhập nội dung cần hỗ trợ"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane me-2"></i>
                                Gửi tin nhắn
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Hệ thống cửa hàng
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary">FONA Hà Nội (Trụ sở chính)</h6>
                                <p class="mb-2">
                                    <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                    123 Đường Lê Lợi, Hoàn Kiếm, Hà Nội
                                </p>
                                <p class="mb-2">
                                    <i class="fas fa-phone text-success me-2"></i>
                                    024-1234-5678
                                </p>
                                <p class="mb-0">
                                    <i class="fas fa-clock text-info me-2"></i>
                                    8:00 - 22:00 (Kể cả T7, CN)
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary">FONA TP. Hồ Chí Minh</h6>
                                <p class="mb-2">
                                    <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                    456 Đường Nguyễn Huệ, Quận 1, TP.HCM
                                </p>
                                <p class="mb-2">
                                    <i class="fas fa-phone text-success me-2"></i>
                                    028-8765-4321
                                </p>
                                <p class="mb-0">
                                    <i class="fas fa-clock text-info me-2"></i>
                                    8:00 - 22:00 (Kể cả T7, CN)
                                </p>
                            </div>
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