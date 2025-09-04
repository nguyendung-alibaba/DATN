@extends('client.layouts.app') {{-- Kế thừa layout master --}}

@section('title', 'Ưu điểm vượt trội - SmartPhone Pro') {{-- Đặt tiêu đề riêng cho trang này --}}
@section('styles')
@section('content')
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fona - Ưu điểm vượt trội</title>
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
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        .feature-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient-bg);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 20px;
            transition: all 0.3s ease;
        }
        .feature-icon:hover {
            transform: scale(1.1) rotate(5deg);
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
            <h1 class="display-5 fw-bold">Tại sao chọn FONA?</h1>
            <p class="lead">Những ưu điểm vượt trội khiến khách hàng tin tưởng</p>
        </div>
    </header>
    <main class="container my-5">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 text-center p-4">
                    <div class="feature-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h4 class="fw-bold">100% Chính hãng</h4>
                    <p class="text-muted">
                        Cam kết bán hàng chính hãng từ nhà phân phối ủy quyền. 
                        Đầy đủ tem phiếu, bảo hành toàn quốc.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 text-center p-4">
                    <div class="feature-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h4 class="fw-bold">Giá tốt nhất</h4>
                    <p class="text-muted">
                        Cam kết giá rẻ nhất thị trường. Hoàn tiền gấp đôi nếu 
                        tìm thấy nơi bán rẻ hơn trong 7 ngày.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 text-center p-4">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h4 class="fw-bold">Giao hàng nhanh</h4>
                    <p class="text-muted">
                        Giao hàng trong 2h tại TP.HCM và Hà Nội. 
                        Miễn phí ship toàn quốc đơn từ 500k.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 text-center p-4">
                    <div class="feature-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h4 class="fw-bold">Bảo hành tận tâm</h4>
                    <p class="text-muted">
                        Trung tâm bảo hành chuyên nghiệp. Hỗ trợ kỹ thuật 
                        24/7, đổi trả linh hoạt.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 text-center p-4">
                    <div class="feature-icon">
                        <i class="fas fa-gift"></i>
                    </div>
                    <h4 class="fw-bold">Quà tặng hấp dẫn</h4>
                    <p class="text-muted">
                        Tặng phụ kiện cao cấp, bảo hiểm rơi vỡ, 
                        voucher mua sắm cho lần sau.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 text-center p-4">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4 class="fw-bold">Tư vấn chuyên nghiệp</h4>
                    <p class="text-muted">
                        Đội ngũ tư vấn giàu kinh nghiệm, am hiểu sản phẩm. 
                        Hỗ trợ chọn máy phù hợp nhất.
                    </p>
                </div>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-12">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center p-5">
                        <h3 class="fw-bold mb-3">Hơn 500,000 khách hàng tin tưởng</h3>
                        <p class="lead mb-4">
                            10+ năm kinh nghiệm | 50+ cửa hàng toàn quốc | 24/7 hỗ trợ
                        </p>
                        <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Mua ngay
                        </a>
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