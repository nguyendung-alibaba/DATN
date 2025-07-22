@extends('client.layouts.app')

@section('title', 'SmartPhone Pro - Latest iPhones & Samsung Phones')

@section('styles')
{{-- Custom CSS for this page --}}
<style>
    /* Hero Section Specific Styles */
    .hero-section {
        position: relative;
        overflow: hidden;
        height: 600px; /* Adjust height as needed */
        background-color: #f8f9fa; /* Fallback background color */
    }

    .swiper-slide {
        height: 100%;
        background-size: cover !important;
        background-position: center !important;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff; /* Default text color for hero content */
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5); /* Text shadow for readability */
    }

    .slide-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.4); /* Dark overlay for better text visibility */
        z-index: 1;
    }

    .swiper-slide .container {
        position: relative;
        z-index: 2; /* Ensure content is above overlay */
    }

    .hero-phone {
        max-height: 400px;
        width: auto;
        object-fit: contain;
    }

    /* Swiper Navigation and Pagination */
    .swiper-button-next,
    .swiper-button-prev {
        color: #fff;
        --swiper-navigation-size: 30px;
    }

    .swiper-pagination-bullet-active {
        background-color: #fff;
    }

    /* Product Card Enhancements */
    .product-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }

    .product-card.transform-on-hover:hover {
        transform: translateY(-5px); /* Lift effect on hover */
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important; /* Stronger shadow on hover */
    }

    .product-card .img-fluid {
        transition: transform 0.3s ease-in-out;
    }

    .product-card.transform-on-hover:hover .img-fluid {
        transform: scale(1.05); /* Slight zoom effect on image hover */
    }

    .product-card .badge-custom {
        border-radius: 0.3rem;
        font-weight: 600;
        padding: 0.3em 0.6em;
    }

    .rating-stars .bi-star-fill,
    .rating-stars .bi-star-half {
        color: #ffc107; /* Bootstrap yellow for stars */
    }
    .product-features li {
        margin-bottom: 0.25rem; /* Space between list items */
    }

    /* Custom badge colors */
    .bg-pink {
        background-color: #ffc0cb !important;
    }

    /* Filter Card Styles */
    .filter-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        background: #fff;
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
        padding: 30px;
    }

    .filter-card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }

    /* Modern Dual Range Slider */
    .dual-range-slider {
        position: relative;
        width: 100%;
        height: 60px;
        margin: 20px 0;
    }

    .dual-range-slider .slider-track {
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 6px;
        background: #e9ecef;
        border-radius: 3px;
        transform: translateY(-50%);
    }

    .dual-range-slider .slider-range {
        position: absolute;
        top: 50%;
        height: 6px;
        background: linear-gradient(90deg, #007bff, #0056b3);
        border-radius: 3px;
        transform: translateY(-50%);
    }

    .dual-range-slider input[type="range"] {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: none;
        pointer-events: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    .dual-range-slider input[type="range"]::-webkit-slider-track {
        background: transparent;
        border: none;
        outline: none;
    }

    .dual-range-slider input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        height: 20px;
        width: 20px;
        border-radius: 50%;
        background: #fff;
        cursor: pointer;
        pointer-events: auto;
        border: 3px solid #007bff;
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
        transition: all 0.2s ease;
    }

    .dual-range-slider input[type="range"]::-moz-range-track {
        background: transparent;
        border: none;
        outline: none;
    }

    .dual-range-slider input[type="range"]::-moz-range-thumb {
        height: 20px;
        width: 20px;
        border-radius: 50%;
        background: #fff;
        cursor: pointer;
        pointer-events: auto;
        border: 3px solid #007bff;
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
        transition: all 0.2s ease;
    }

    .dual-range-slider input[type="range"]:hover::-webkit-slider-thumb {
        transform: scale(1.2);
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.4);
    }

    .dual-range-slider input[type="range"]:hover::-moz-range-thumb {
        transform: scale(1.2);
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.4);
    }

    .dual-range-slider input[type="range"]:focus {
        outline: none;
    }

    /* Price Display */
    .price-display {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 0.95rem;
        font-weight: 600;
        color: #495057;
        display: inline-block;
        min-width: 120px;
        text-align: center;
    }

    /* Filter Input Styles */
    .filter-input {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #fff;
        width: 100%;
        margin-bottom: 15px;
    }

    .filter-input:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        outline: none;
    }

    /* Filter Button Styles */
    .filter-btn {
        border-radius: 8px;
        padding: 12px 24px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        min-width: 120px;
        margin: 0 5px;
    }

    .filter-btn-primary {
        background: #007bff;
        color: #fff;
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
    }

    .filter-btn-primary:hover {
        background: #0056b3;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.4);
    }

    .filter-btn-secondary {
        background: #6c757d;
        color: #fff;
        box-shadow: 0 2px 8px rgba(108, 117, 125, 0.3);
    }

    .filter-btn-secondary:hover {
        background: #545b62;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(108, 117, 125, 0.4);
    }

    /* Filter Toggle Button */
    .filter-toggle-btn {
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid #007bff;
        background: #fff;
        color: #007bff;
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.2);
    }

    .filter-toggle-btn:hover {
        background: #007bff;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
    }

    .filter-toggle-btn.collapsed {
        border-color: #6c757d;
        color: #6c757d;
        box-shadow: 0 2px 8px rgba(108, 117, 125, 0.2);
    }

    .filter-toggle-btn.collapsed:hover {
        background: #6c757d;
        color: #fff;
        box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
    }

    /* Brand Filter Styles */
    .brand-checkbox {
        position: relative;
        margin-bottom: 10px;
    }

    .brand-checkbox input[type="checkbox"] {
        display: none;
    }

    .brand-checkbox label {
        display: block;
        cursor: pointer;
        margin-bottom: 0;
    }

    .brand-item {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        background: #fff;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .brand-item:hover {
        border-color: #007bff;
        background: #f8f9fa;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.15);
    }

    .brand-checkbox input[type="checkbox"]:checked + label .brand-item {
        border-color: #007bff;
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
    }

    .brand-icon {
        font-size: 1.5rem;
        margin-right: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .brand-checkbox input[type="checkbox"]:checked + label .brand-icon {
        filter: brightness(0) invert(1);
    }

    /* Sort Select Styles */
    .sort-select {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #fff;
        font-weight: 500;
    }

    .sort-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        outline: none;
    }

    /* Loading animation */
    .spinner-border {
        width: 3rem;
        height: 3rem;
    }

    /* Animation Classes */
    .slide-in-down {
        animation: slideInDown 0.3s ease-out;
    }

    @keyframes slideInDown {
        from {
            transform: translateY(-10px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }



    /* Enhanced Loading */
    .loading-spinner {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .dual-range-slider {
            height: 50px;
            margin: 15px 0;
        }
        
        .filter-btn {
            padding: 10px 16px;
            font-size: 0.9rem;
            min-width: 100px;
            margin: 0 2px;
        }
        
        .filter-input {
            padding: 10px 12px;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        
        .filter-card {
            border-radius: 10px;
            padding: 20px;
        }
        
        .price-display {
            font-size: 0.85rem;
            padding: 6px 12px;
            min-width: 100px;
        }
        
        .filter-toggle-btn {
            padding: 8px 16px;
            font-size: 0.9rem;
        }
        
        .sort-select {
            padding: 8px 12px;
            font-size: 0.9rem;
        }
        
        .brand-item {
            padding: 10px 12px;
            font-size: 0.9rem;
        }
        
        .brand-icon {
            font-size: 1.2rem;
            margin-right: 8px;
        }
    }
</style>
@endsection

@section('content')

    <section class="hero-section">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">

                {{-- Slide 1: iPhone 16 Pro Max --}}
                <div class="swiper-slide" style="background-image: url('https://cdn2.cellphones.com.vn/media/wysiwyg/Phone/Apple/iPhone-16/iPhone-16-Pro-Max-12.jpg');">
                    <div class="slide-overlay"></div>
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="content animate__animated animate__fadeInLeft">
                                    <span class="badge bg-warning text-dark mb-3 px-3 py-2 fs-6 shadow-sm">🔥 Đang Gây Sốt</span>
                                    <h1 class="display-5 fw-bold mb-3">iPhone 16 Pro Max - Đỉnh Cao Công Nghệ</h1>
                                    <p class="lead mb-4">Trải nghiệm hiệu năng vượt trội, camera đỉnh cao và thiết kế sang trọng. Mua ngay kẻo lỡ!</p>
                                    <div class="d-flex flex-column flex-md-row gap-3">
                                        <a href="#" class="btn btn-light btn-lg px-4 shadow">Mua Ngay</a>
                                        <a href="#" class="btn btn-outline-light btn-lg px-4">Chi Tiết</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                                <img src="{{ asset('images/iphone/iphone-16-pro-max-sa-mac-thumb-1-600x600.jpg') }}" alt="iPhone 16 Pro Max"
                                     class="img-fluid hero-phone shadow-lg rounded-4 animate__animated animate__zoomIn">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Slide 2: iPhone 16 Hồng --}}
                <div class="swiper-slide" style="background-image: url('https://cdn2.cellphones.com.vn/media/wysiwyg/Phone/Apple/iPhone-16/iPhone-16-Pro-Max-12.jpg');">
                    <div class="slide-overlay"></div>
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="content animate__animated animate__fadeInLeft">
                                    <span class="badge bg-pink text-dark mb-3 px-3 py-2 fs-6 shadow-sm">🎀 Phiên Bản Mới</span>
                                    <h1 class="display-5 fw-bold mb-3">iPhone 16 Hồng Ngọt Ngào</h1>
                                    <p class="lead mb-4">Dành riêng cho phái đẹp – tinh tế, hiện đại và đầy quyến rũ.</p>
                                    <div class="d-flex flex-column flex-md-row gap-3">
                                        <a href="#" class="btn btn-light btn-lg px-4 shadow">Khám Phá</a>
                                        <a href="#" class="btn btn-outline-light btn-lg px-4">So Sánh</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                                <img src="{{ asset('images/iphone/iphone-16-pink-600x600.png') }}" alt="iPhone 16 Pink"
                                     class="img-fluid hero-phone shadow-lg rounded-4 animate__animated animate__zoomIn">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Slide 3: Galaxy Z Fold6 --}}
                <div class="swiper-slide" style="background-image: url('https://cdn2.cellphones.com.vn/media/wysiwyg/Phone/Apple/iPhone-16/iPhone-16-Pro-Max-12.jpg');">
                    <div class="slide-overlay"></div>
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="content animate__animated animate__fadeInLeft">
                                    <span class="badge bg-success text-white mb-3 px-3 py-2 fs-6 shadow-sm">✨ Gập Mở Tương Lai</span>
                                    <h1 class="display-5 fw-bold mb-3">Galaxy Z Fold6 - Đột Phá Thiết Kế</h1>
                                    <p class="lead mb-4">Màn hình gập siêu mượt, đa nhiệm mạnh mẽ – hoàn hảo cho công việc & giải trí.</p>
                                    <div class="d-flex flex-column flex-md-row gap-3">
                                        <a href="#" class="btn btn-light btn-lg px-4 shadow">Xem Ngay</a>
                                        <a href="#" class="btn btn-outline-light btn-lg px-4">Chi Tiết</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                                <img src="{{ asset('images/samsung/samsung-galaxy-z-fold6-(80).jpg') }}" alt="Galaxy Z Fold6"
                                     class="img-fluid hero-phone shadow-lg rounded-4 animate__animated animate__zoomIn">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Slide 4: Xiaomi 15 Ultra --}}
                <div class="swiper-slide" style="background-image: url('https://cdn2.cellphones.com.vn/media/wysiwyg/Phone/Apple/iPhone-16/iPhone-16-Pro-Max-12.jpg');">
                    <div class="slide-overlay"></div>
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="content animate__animated animate__fadeInLeft">
                                    <span class="badge bg-primary text-white mb-3 px-3 py-2 fs-6 shadow-sm">📸 Camera Siêu Chất</span>
                                    <h1 class="display-5 fw-bold mb-3">Xiaomi 15 Ultra - Vượt Mọi Giới Hạn</h1>
                                    <p class="lead mb-4">Ống kính Leica, pin trâu, cấu hình siêu mạnh. Giá cực hời hôm nay!</p>
                                    <div class="d-flex flex-column flex-md-row gap-3">
                                        <a href="#" class="btn btn-light btn-lg px-4 shadow">Mua Ngay</a>
                                        <a href="#" class="btn btn-outline-light btn-lg px-4">Chi Tiết</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                                <img src="{{ asset('images/xiaomi/xiaomi-15-ultra-trang-(22).jpg') }}" alt="Xiaomi 15 Ultra"
                                     class="img-fluid hero-phone shadow-lg rounded-4 animate__animated animate__zoomIn">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Slide 5: Xiaomi 14T Pro 5G --}}
                <div class="swiper-slide" style="background-image: url('https://cdn2.cellphones.com.vn/media/wysiwyg/Phone/Apple/iPhone-16/iPhone-16-Pro-Max-12.jpg');">
                    <div class="slide-overlay"></div>
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="content animate__animated animate__fadeInLeft">
                                    <span class="badge bg-info text-dark mb-3 px-3 py-2 fs-6 shadow-sm">⚡ Siêu Giá Trị</span>
                                    <h1 class="display-5 fw-bold mb-3">Xiaomi 14T Pro 5G - Mạnh Mẽ Vượt Trội</h1>
                                    <p class="lead mb-4">Chip Dimensity, 144Hz – hiệu năng xứng tầm flagship chỉ từ 9.9 triệu!</p>
                                    <div class="d-flex flex-column flex-md-row gap-3">
                                        <a href="#" class="btn btn-light btn-lg px-4 shadow">Khám Phá</a>
                                        <a href="#" class="btn btn-outline-light btn-lg px-4">So Sánh</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                                <img src="{{ asset('images/xiaomi/xiaomi-14t-pro-5g-12gb-256gb-(76).jpg') }}" alt="Xiaomi 14T Pro"
                                     class="img-fluid hero-phone shadow-lg rounded-4 animate__animated animate__zoomIn">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Swiper navigation and pagination --}}
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
    </section>

    ---

    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-4 fw-bolder mb-3 text-dark">Khám Phá Sức Mạnh Trong Tầm Tay</h2>
                <p class="lead text-muted mx-auto" style="max-width: 700px;">
                    Đắm mình vào thế giới của công nghệ di động đỉnh cao! Chúng tôi tự hào giới thiệu bộ sưu tập **smartphone nổi bật** được tuyển chọn kỹ lưỡng, mang đến hiệu năng vượt trội và phong cách đẳng cấp.
                </p>
            </div>

            <div class="row">
                @foreach($featuredProducts as $product)
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card product-card h-100 shadow-sm border-0 transform-on-hover">
                        <div class="position-relative overflow-hidden rounded-top">
                            <img src="{{ asset('storage/' . $product['image']) }}" class="img-fluid" alt="{{ $product['name'] }}" style="object-fit: cover; height: 200px; width: 100%;">

                            @if(isset($product['badge']))
                            <span class="badge position-absolute top-0 start-0 m-2 fs-6
                                @if($product['badge'] === 'Sale') bg-danger
                                @elseif($product['badge'] === 'New') bg-success
                                @elseif($product['badge'] === 'Popular') bg-warning text-dark
                                @else bg-secondary
                                @endif" style="z-index: 1;">
                                {{ $product['badge'] }}
                            </span>
                            @endif

                            {{-- Wishlist Button --}}
                            <button class="btn btn-outline-danger rounded-circle p-2 position-absolute top-0 end-0 m-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                <i class="bi bi-heart-fill"></i>
                            </button>
                        </div>

                        <div class="card-body d-flex flex-column p-3">
                            <h5 class="card-title text-truncate mb-1">{{ $product['name'] }}</h5>

                            <div class="d-flex align-items-center mb-2">
                                <div class="rating-stars me-2 text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <=floor($product['rating']))
                                            <i class="bi bi-star-fill"></i>
                                        @elseif($i <= $product['rating'])
                                            <i class="bi bi-star-half"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <small class="text-muted">{{ $product['rating'] }} ({{ number_format($product['reviews']) }} đánh giá)</small>
                            </div>

                            @if(isset($product['features']))
                            <ul class="list-unstyled small text-muted mb-3 product-features">
                                @foreach($product['features'] as $feature)
                                <li><i class="bi bi-check-circle-fill text-success me-1"></i> {{ $feature }}</li>
                                @endforeach
                            </ul>
                            @endif

                            <div class="mb-3">
                                <span class="h4 fw-bolder text-primary">${{ number_format($product['price']) }}</span>
                                @if(isset($product['original_price']) && $product['original_price'] > $product['price'])
                                <span class="text-decoration-line-through text-muted ms-2">${{ number_format($product['original_price']) }}</span>
                                @endif
                            </div>

                            <div class="mt-auto">
                                <a href="{{ route('products.show', $product['slug']) }}" class="btn btn-primary w-100 py-2 d-inline-flex align-items-center justify-content-center">
                                    <i class="bi bi-info-circle me-2"></i> Xem Chi Tiết
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    ---

    <section class="py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary">
                    <i class="bi bi-phone me-2"></i>Tất Cả Điện Thoại
                </h2>
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center">
                        <label for="sortSelect" class="form-label me-2 mb-0 fw-bold">
                            <i class="bi bi-sort-down me-1"></i>Sắp xếp theo:
                        </label>
                        <select id="sortSelect" class="form-select sort-select" style="width: auto;">
                            <option value="">Mặc định</option>
                            <option value="price_asc">Giá: Thấp đến Cao</option>
                            <option value="price_desc">Giá: Cao đến Thấp</option>
                            <option value="popular">Phổ biến nhất</option>
                            <option value="newest">Mới nhất</option>
                        </select>
                    </div>
                    <button class="filter-toggle-btn" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
                        <i class="bi bi-funnel"></i> Bộ lọc
                        <span class="badge bg-primary ms-2 d-none" id="filterCount">0</span>
                    </button>
                </div>
            </div>

            <!-- Price Range Filter -->
            <div class="collapse mb-4" id="filterCollapse">
                <div class="card card-body filter-card">
                    <div class="row">
                        <div class="col-12">
                            <!-- Brand Filter Section -->
                            <div class="mb-5">
                                <h5 class="fw-bold text-primary mb-4">
                                    <i class="bi bi-phone me-2"></i>Lọc theo thương hiệu
                                </h5>
                                <div class="row">
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                        <div class="brand-checkbox">
                                            <input type="checkbox" class="form-check-input brand-filter" id="apple" value="iPhone">
                                            <label class="form-check-label" for="apple">
                                                <div class="brand-item">
                                                    <div class="brand-icon">🍎</div>
                                                    <span>iPhone</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                        <div class="brand-checkbox">
                                            <input type="checkbox" class="form-check-input brand-filter" id="samsung" value="Samsung">
                                            <label class="form-check-label" for="samsung">
                                                <div class="brand-item">
                                                    <div class="brand-icon">📱</div>
                                                    <span>Samsung</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                        <div class="brand-checkbox">
                                            <input type="checkbox" class="form-check-input brand-filter" id="xiaomi" value="Xiaomi">
                                            <label class="form-check-label" for="xiaomi">
                                                <div class="brand-item">
                                                    <div class="brand-icon">🔸</div>
                                                    <span>Xiaomi</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                        <div class="brand-checkbox">
                                            <input type="checkbox" class="form-check-input brand-filter" id="oppo" value="OPPO">
                                            <label class="form-check-label" for="oppo">
                                                <div class="brand-item">
                                                    <div class="brand-icon">🟢</div>
                                                    <span>OPPO</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                        <div class="brand-checkbox">
                                            <input type="checkbox" class="form-check-input brand-filter" id="vivo" value="Vivo">
                                            <label class="form-check-label" for="vivo">
                                                <div class="brand-item">
                                                    <div class="brand-icon">🔵</div>
                                                    <span>Vivo</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                        <div class="brand-checkbox">
                                            <input type="checkbox" class="form-check-input brand-filter" id="huawei" value="Huawei">
                                            <label class="form-check-label" for="huawei">
                                                <div class="brand-item">
                                                    <div class="brand-icon">🔴</div>
                                                    <span>Huawei</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                        <div class="brand-checkbox">
                                            <input type="checkbox" class="form-check-input brand-filter" id="oneplus" value="OnePlus">
                                            <label class="form-check-label" for="oneplus">
                                                <div class="brand-item">
                                                    <div class="brand-icon">⚪</div>
                                                    <span>OnePlus</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                        <div class="brand-checkbox">
                                            <input type="checkbox" class="form-check-input brand-filter" id="realme" value="Realme">
                                            <label class="form-check-label" for="realme">
                                                <div class="brand-item">
                                                    <div class="brand-icon">🟡</div>
                                                    <span>Realme</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Divider -->
                            <hr class="my-5" style="border-color: #dee2e6; border-width: 2px;">

                            <!-- Price Filter Section -->
                            <div class="mb-5">
                                <h5 class="fw-bold text-primary mb-4">
                                    <i class="bi bi-currency-dollar me-2"></i>Lọc theo khoảng giá
                                </h5>
                                
                                <!-- Dual Range Slider -->
                                <div class="dual-range-slider">
                                    <div class="slider-track"></div>
                                    <div class="slider-range" id="sliderRange"></div>
                                    <input type="range" id="priceRange" min="{{ $minPrice }}" max="{{ $maxPrice }}" step="100000" value="{{ $minPrice }}">
                                    <input type="range" id="priceRangeMax" min="{{ $minPrice }}" max="{{ $maxPrice }}" step="100000" value="{{ $maxPrice }}">
                                </div>
                                
                                <!-- Price Display -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="price-display">
                                        <i class="bi bi-currency-dollar me-1"></i>
                                        <span id="minPriceDisplay">{{ number_format($minPrice) }}</span>₫
                                    </div>
                                    <div class="price-display">
                                        <i class="bi bi-currency-dollar me-1"></i>
                                        <span id="maxPriceDisplay">{{ number_format($maxPrice) }}</span>₫
                                    </div>
                                </div>
                                
                                <!-- Input Fields Row -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Giá từ (VNĐ)</label>
                                        <input type="number" class="filter-input" id="minPriceInput" placeholder="{{ $minPrice }}" value="{{ $minPrice }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Giá đến (VNĐ)</label>
                                        <input type="number" class="filter-input" id="maxPriceInput" placeholder="{{ $maxPrice }}" value="{{ $maxPrice }}">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-center gap-3">
                                <button class="filter-btn filter-btn-primary" id="applyFilter">
                                    <i class="bi bi-check-circle me-2"></i>Áp dụng lọc
                                </button>
                                <button class="filter-btn filter-btn-secondary" id="resetFilter">
                                    <i class="bi bi-arrow-clockwise me-2"></i>Đặt lại
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loading indicator -->
            <div id="loadingIndicator" class="text-center py-4 d-none">
                <div class="spinner-border text-primary loading-spinner" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">
                    <i class="bi bi-hourglass-split me-2"></i>Đang tải sản phẩm...
                </p>
            </div>

            <!-- Products container -->
            <div class="row" id="productsContainer">
                @include('client.sanpham.product-list', ['products' => $products])
            </div>

            <!-- No products message -->
            <div id="noProductsMessage" class="text-center py-5 d-none">
                <i class="bi bi-search fs-1 text-muted"></i>
                <h4 class="text-muted mt-3">Không tìm thấy sản phẩm nào</h4>
                <p class="text-muted">Vui lòng thử lại với bộ lọc khác</p>
            </div>
        </div>
    </section>

    ---

    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="fw-bold mb-3">Cập Nhật Tin Tức Mới Nhất</h2> {{-- Updated title to Vietnamese --}}
            <p class="lead mb-4">Nhận thông báo về sản phẩm mới, ưu đãi độc quyền và tin tức công nghệ nóng hổi!</p> {{-- Updated description to Vietnamese --}}
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <form class="d-flex gap-2">
                        <input type="email" class="form-control" placeholder="Nhập địa chỉ email của bạn"> {{-- Updated placeholder to Vietnamese --}}
                        <button type="submit" class="btn btn-light">Đăng Ký</button> {{-- Updated button text to Vietnamese --}}
                    </form>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('scripts')
{{-- Swiper JS --}}
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    // Initialize Swiper
    var swiper = new Swiper(".mySwiper", {
        loop: true, // Loop through slides
        autoplay: {
            delay: 5000, // 5 seconds
            disableOnInteraction: false, // Continue autoplay after user interaction
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });

    // Animate.css integration (if used) - You'd need to include Animate.css link in your main layout
    // Example for the first slide (you might want to integrate this with Swiper's events for each slide)
    swiper.on('slideChangeTransitionEnd', function () {
        // Remove previous animations
        $('.animate__animated').removeClass('animate__fadeInLeft animate__zoomIn');
        // Add new animations to active slide content
        $('.swiper-slide-active .content').addClass('animate__animated animate__fadeInLeft');
        $('.swiper-slide-active .hero-phone').addClass('animate__animated animate__zoomIn');
    });

    // Initial animation for the first slide on page load
    $(document).ready(function() {
        $('.swiper-slide-active .content').addClass('animate__animated animate__fadeInLeft');
        $('.swiper-slide-active .hero-phone').addClass('animate__animated animate__zoomIn');
    });

    // Tooltip initialization (if you use tooltips on this page)
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })

    // Product filtering and sorting functionality
    $(document).ready(function() {
        let minPrice = {{ $minPrice }};
        let maxPrice = {{ $maxPrice }};
        
        // Update price display and range bar
        function updatePriceDisplay() {
            const minVal = parseInt($('#priceRange').val());
            const maxVal = parseInt($('#priceRangeMax').val());
            
            $('#minPriceDisplay').text(minVal.toLocaleString());
            $('#maxPriceDisplay').text(maxVal.toLocaleString());
            $('#minPriceInput').val(minVal);
            $('#maxPriceInput').val(maxVal);
            
            // Update visual range bar
            updateSliderRange(minVal, maxVal);
        }

        // Update the visual range bar between sliders
        function updateSliderRange(minVal, maxVal) {
            const minPercent = ((minVal - minPrice) / (maxPrice - minPrice)) * 100;
            const maxPercent = ((maxVal - minPrice) / (maxPrice - minPrice)) * 100;
            
            $('#sliderRange').css({
                'left': minPercent + '%',
                'width': (maxPercent - minPercent) + '%'
            });
        }

        // Sync sliders to prevent crossing
        function syncSliders() {
            const minVal = parseInt($('#priceRange').val());
            const maxVal = parseInt($('#priceRangeMax').val());
            
            if (minVal > maxVal) {
                $('#priceRange').val(maxVal);
            }
            if (maxVal < minVal) {
                $('#priceRangeMax').val(minVal);
            }
        }

        // Price range slider events
        $('#priceRange, #priceRangeMax').on('input', function() {
            syncSliders();
            updatePriceDisplay();
            updateFilterCount();
        });

        // Input field events
        $('#minPriceInput').on('change', function() {
            const val = parseInt($(this).val()) || minPrice;
            $('#priceRange').val(val);
            syncSliders();
            updatePriceDisplay();
        });

        $('#maxPriceInput').on('change', function() {
            const val = parseInt($(this).val()) || maxPrice;
            $('#priceRangeMax').val(val);
            syncSliders();
            updatePriceDisplay();
        });

        // Apply filter function
        function applyFilters() {
            const sortValue = $('#sortSelect').val();
            const minPriceVal = parseInt($('#priceRange').val());
            const maxPriceVal = parseInt($('#priceRangeMax').val());
            
            // Get selected brands
            const selectedBrands = [];
            $('.brand-filter:checked').each(function() {
                selectedBrands.push($(this).val());
            });
            
            // Show loading
            $('#loadingIndicator').removeClass('d-none');
            $('#productsContainer').hide();
            $('#noProductsMessage').addClass('d-none');
            
            // Prepare data
            const filterData = {
                sort: sortValue,
                min_price: minPriceVal,
                max_price: maxPriceVal,
                brand: selectedBrands
            };
            
            console.log('Filter Data:', filterData); // Debug log
            
            // Make AJAX request
            $.ajax({
                url: '{{ route("products.index") }}',
                method: 'GET',
                data: filterData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    $('#loadingIndicator').addClass('d-none');
                    
                    if (response.success && response.products.length > 0) {
                        $('#productsContainer').html(response.html).show();
                        $('#noProductsMessage').addClass('d-none');
                    } else {
                        $('#productsContainer').empty().show();
                        $('#noProductsMessage').removeClass('d-none');
                    }
                },
                error: function(xhr, status, error) {
                    $('#loadingIndicator').addClass('d-none');
                    $('#productsContainer').show();
                    console.error('Error:', error);
                    alert('Có lỗi xảy ra khi tải sản phẩm. Vui lòng thử lại.');
                }
            });
        }

        // Sort select change event
        $('#sortSelect').on('change', function() {
            updateFilterCount();
            applyFilters();
        });

        // Brand filter change event
        $('.brand-filter').on('change', function() {
            updateFilterCount();
            applyFilters();
        });

        // Update filter count badge
        function updateFilterCount() {
            const selectedBrands = $('.brand-filter:checked').length;
            const hasCustomPrice = (parseInt($('#priceRange').val()) !== minPrice || parseInt($('#priceRangeMax').val()) !== maxPrice);
            const hasSort = $('#sortSelect').val() !== '';
            
            const totalFilters = selectedBrands + (hasCustomPrice ? 1 : 0) + (hasSort ? 1 : 0);
            
            if (totalFilters > 0) {
                $('#filterCount').text(totalFilters).removeClass('d-none');
            } else {
                $('#filterCount').addClass('d-none');
            }
        }

        // Apply filter button click
        $('#applyFilter').on('click', function() {
            applyFilters();
        });

        // Reset filter button click
        $('#resetFilter').on('click', function() {
            $('#priceRange').val(minPrice);
            $('#priceRangeMax').val(maxPrice);
            $('#sortSelect').val('');
            $('.brand-filter').prop('checked', false);
            updatePriceDisplay();
            updateFilterCount();
            applyFilters();
        });

        // Initialize display
        updatePriceDisplay();
        updateFilterCount();

        // Add animation to filter collapse
        $('#filterCollapse').on('show.bs.collapse', function () {
            $(this).find('.filter-card').addClass('slide-in-down');
        });

        $('#filterCollapse').on('hide.bs.collapse', function () {
            $(this).find('.filter-card').removeClass('slide-in-down');
        });

        // Add visual feedback when filters change
        $('#priceRange, #priceRangeMax, #minPriceInput, #maxPriceInput, .brand-filter').on('input change', function() {
            $('#applyFilter').removeClass('filter-btn-primary').addClass('filter-btn-secondary');
            setTimeout(() => {
                $('#applyFilter').removeClass('filter-btn-secondary').addClass('filter-btn-primary');
            }, 1000);
        });
    });
</script>
@endsection