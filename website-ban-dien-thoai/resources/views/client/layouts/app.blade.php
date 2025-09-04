<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Fona - SmartPhone Pro - Điện thoại iPhone & Samsung mới nhất')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />


    <style>
        html,
        body {
            margin: 0;
            padding: 0;
        }

        .hero-section {
            height: 80vh;
            overflow: hidden;
        }

        .swiper-slide {
            position: relative;
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            background-size: cover;
            background-position: center;
        }

        .slide-overlay {
            position: absolute;
            inset: 0;
            backdrop-filter: blur(5px);
            background-color: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }

        .content {
            position: relative;
            z-index: 2;
            color: white;
            max-width: 600px;
            animation-duration: 1.5s;
        }

        .swiper-slide-active {
            transform: scale(1.03);
            transition: transform 2s ease;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
        }

        #suggestions {
            background: #fff;
            border: 1px solid #ddd;
            max-height: 400px;
            overflow-y: auto;
        }

        #suggestions .list-group-item-action:hover {
            background-color: #fef2f2;
            color: #d70018;
        }


        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 100%;
            height: 200%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
            animation: float 20s infinite linear;
            z-index: 0;
        }

        .hero-section .container {
            position: relative;
            z-index: 1;
        }

        .hero-phone {
            animation-duration: 1.5s;
            animation-delay: 0.3s;
            transition: transform 0.3s ease;
            max-width: 100%;
        }

        .hero-phone:hover {
            transform: scale(1.05);
        }


        @keyframes float {
            0% {
                transform: translateY(0px) rotate(0deg);
            }

            100% {
                transform: translateY(-100px) rotate(360deg);
            }
        }

        .testimonial-card {
            background: #ffffff;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .testimonial-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .stats-section {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 80px 0;
            border-top-right-radius: 50px;
            border-bottom-left-radius: 50px;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .newsletter-section {
            background: #ffffff;
            padding: 80px 0;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 50px;
        }

        .btn-gradient {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 10px rgba(118, 75, 162, 0.3);
        }

        .btn-gradient:hover {
            transform: translateY(-3px);
            color: white;
            box-shadow: 0 6px 15px rgba(118, 75, 162, 0.4);
        }

        .auth-tab {
            border: none;
            background: transparent;
            color: #6c757d;
            padding: 15px 30px;
            border-radius: 25px;
            transition: all 0.3s ease;
            font-weight: bold;
        }

        .auth-tab.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 4px 10px rgba(118, 75, 162, 0.3);
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .category-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .hero-phone {
            max-width: 300px;
            filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.3));
            animation: floatPhone 6s ease-in-out infinite;
        }

        @keyframes floatPhone {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-size: 2rem;
            box-shadow: 0 5px 15px rgba(118, 75, 162, 0.2);
        }

        /* Product card specific styles */
        .product-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .product-card .card-img-top {
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            height: 250px;
            object-fit: contain;
            padding: 20px;
            background-color: #f8f9fa;
        }

        .product-card .card-body {
            padding: 25px;
        }

        .product-card .card-title {
            font-weight: bold;
            color: #333;
            min-height: 50px;
        }

        .product-card .card-text {
            min-height: 45px;
        }

        .product-card .price-original {
            text-decoration: line-through;
            color: #999;
            font-size: 0.9em;
        }

        .product-card .badge-custom {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: normal;
            z-index: 2;
        }

        .rating-stars .bi-star-fill,
        .rating-stars .bi-star-half {
            color: #ffc107;
        }

        .rating-stars .bi-star {
            color: #e0e0e0;
        }

        .navbar-brand-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: bold;
            font-size: 1.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            color: #333;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #764ba2;
        }

        .footer {
            background: #343a40;
            color: white;
            padding: 50px 0;
        }

        .footer a {
            color: #adb5bd;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: #667eea;
        }

        .hero-section {
            height: 100vh;
            overflow: hidden;
        }

        .swiper-slide {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            background-size: cover;
            background-position: center;
        }

        .slide-overlay {
            position: absolute;
            inset: 0;
            backdrop-filter: blur(4px);
            background-color: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }

        .content {
            position: relative;
            z-index: 2;
            color: white;
            max-width: 600px;
            animation-duration: 1.5s;
        }

        /* Zoom ảnh khi chuyển slide */
        .swiper-slide-active {
            transform: scale(1.05);
            transition: transform 2s ease;
        }
    </style>
    @yield('styles')
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('products.index') }}">
                <div class="navbar-brand-icon me-2">Fona</div>
                <span class="fw-bold fs-4 text-dark">SmartPhone Pro</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('products.index') }}">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('uuDiem') }}">Ưu điểm</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('lienHe') }}">Liên hệ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('chinhSach') }}">Chính sách</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('client.donhang.index') }}">Đơn hàng của tôi</a>
                    </li>
                </ul>
                <form action="{{ route('search') }}" method="GET" class="d-flex mx-auto position-relative">
                    <div class="input-group">
                        <input class="form-control" type="search" id="search-input" name="query" placeholder="Tìm kiếm sản phẩm..." autocomplete="off">
                        <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                    <div id="suggestions" class="list-group position-absolute z-3 w-100 shadow" style="top: 100%; display: none;"></div>
                </form>
                <div class="d-flex ms-lg-3 mt-2 mt-lg-0 align-items-center">
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary position-relative me-2">
                        <i class="bi bi-cart3"></i>
                        <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle">
                            {{ $cartCount ?? 0 }}
                        </span>
                    </a>
                    @if(Auth::check())
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="userMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                            Xin chào, {{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenuButton">
                            <li>
                                <form method="POST" action="{{ route('client.logout') }}" class="dropdown-item">
                                    @csrf
                                    <button type="submit" class="btn btn-link p-0 text-dark w-100 text-start">Đăng xuất</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    @else
                    <button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#authModal">
                        <i class="bi bi-person-circle me-1"></i>Tài khoản
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @include('client.auth.modal')
    </nav>


    <main>
        @yield('content')
    </main>

    <footer id="contact" class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="text-white mb-3">SmartPhone Pro</h5>
                    <p class="text-white">Chuyên cung cấp các dòng điện thoại iPhone và Samsung mới nhất, phụ kiện chính hãng, với dịch vụ tận tâm và giá cả cạnh tranh.</p>
                    <div class="d-flex social-icons mt-3">
                        <a href="#" class="text-white me-3"><i class="bi bi-facebook fs-4"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-instagram fs-4"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-twitter fs-4"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-youtube fs-4"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h5 class="text-white mb-3">Danh mục</h5>
                    <ul class="list-unstyled">
                        <li><a href="#products">iPhone</a></li>
                        <li><a href="#products">Samsung</a></li>
                        <li><a href="#products">Phụ kiện</a></li>
                        <li><a href="#products">Sản phẩm khuyến mãi</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="text-white mb-3">Hỗ trợ khách hàng</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Trung tâm trợ giúp</a></li>
                        <li><a href="#">Chính sách bảo mật</a></li>
                        <li><a href="#">Điều khoản dịch vụ</a></li>
                        <li><a href="#">Chính sách đổi trả</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="text-white mb-3">Liên hệ</h5>
                    <ul class="list-unstyled">
                        <li class="text-white"><i class="bi bi-geo-alt-fill me-2"></i>123 Đường Vương Thừa Vũ, Quận Thanh Xuân, TP.Hà Nội</li>
                        <li class="text-white"><i class="bi bi-phone-fill me-2"></i><a href="tel:+84987654321">0987 654 321</a></li>
                        <li class="text-white"><i class="bi bi-envelope-fill me-2"></i><a href="mailto:info@smartphonepro.com">info@smartphonepro.com</a></li>
                    </ul>
                </div>
            </div>
            <div class="text-center pt-4 border-top border-secondary">
                <p class="mb-0 text-white">&copy; 2025 SmartPhone Pro. All Rights Reserved.</p>
            </div>
        </div>
    </footer>
    @include('chat')

</body>

</html>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://js.pusher.com/7.0/pusher.min.js"></script>
@stack('page_scripts')
@yield('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Đăng nhập
        document.querySelector('#loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);

            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': formData.get('_token'),
                },
                body: formData
            });

            const data = await res.json();
            if (res.ok) {
                location.reload();
            } else {
                alert(data.message || 'Đăng nhập thất bại');
            }
        });

        // Đăng ký
        document.querySelector('#registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);

            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': formData.get('_token'),
                },
                body: formData
            });

            const data = await res.json();
            if (res.ok) {
                location.reload();
            } else {
                if (data.errors) {
                    const errors = Object.values(data.errors).flat().join("\n");
                    alert(errors);
                } else {
                    alert('Đăng ký thất bại');
                }
            }
        });
    });
</script>


<script>
    $(document).ready(function() {
        $('#search-input').on('input focus', function() {
            const query = $(this).val();
            if (query.length === 0) {
                $('#suggestions').hide();
                return;
            }

            $.ajax({
                url: "{{ route('search.autocomplete') }}",
                type: "GET",
                data: {
                    term: query
                },
                success: function(products) {
                    let html = '';

                    if (products.length > 0) {
                        html += '<div class="list-group-item fw-bold text-secondary">Sản phẩm gợi ý</div>';
                        products.forEach(product => {
                            html += `
                                <a href="/client/products/${product.slug}" class="list-group-item list-group-item-action d-flex align-items-center">
                                    <img src="/storage/${product.image}" alt="${product.ten_san_pham}" style="width: 50px; height: 50px; object-fit: cover;" class="me-2">
                                    <div>
                                        <div>${product.ten_san_pham}</div>
                                        <div class="text-danger">${Number(product.gia_ban).toLocaleString()} ₫</div>
                                    </div>
                                </a>
                            `;
                        });

                    } else {
                        html = '<div class="list-group-item text-muted">Không tìm thấy sản phẩm nào.</div>';
                    }

                    $('#suggestions').html(html).show();
                }
            });
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('#search-input, #suggestions').length) {
                $('#suggestions').hide();
            }
        });
    });
</script>
<script>
    function appendMessage(content, from = 'user') {
        const chatContent = document.getElementById('chat-content');
        const div = document.createElement('div');
        div.textContent = content;
        div.style.margin = '5px 0';
        div.style.textAlign = from === 'user' ? 'right' : 'left';
        chatContent.appendChild(div);
        chatContent.scrollTop = chatContent.scrollHeight;
    }

    function sendMessage() {
        const input = document.getElementById('chat-input');
        const message = input.value.trim();
        if (!message) return;

        appendMessage(message, 'user');
        input.value = '';

        fetch('/chatbot/message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    message
                })
            })
            .then(res => res.json())
            .then(data => {
                appendMessage(data.reply, 'bot');
            })
            .catch(() => {
                appendMessage('Đã có lỗi xảy ra.', 'bot');
            });
    }
</script>