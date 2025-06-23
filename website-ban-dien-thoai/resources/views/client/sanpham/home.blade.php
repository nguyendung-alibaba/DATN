@extends('client.layouts.app')

@section('title', 'SmartPhone Pro - Latest iPhones & Samsung Phones')

@section('styles')

@section('content')
<section class="hero-section">
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">

            <!-- Slide 1 -->
            <div class="swiper-slide" style="background-image: url('https://cdn2.cellphones.com.vn/media/wysiwyg/Phone/Apple/iPhone-16/iPhone-16-Pro-Max-12.jpg'); background-size: cover; background-position: center;">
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
                                 class="img-fluid hero-phone shadow-lg rounded-4 animate__animated animate__zoomIn" style="max-height: 400px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide" style="background-image: url('https://cdn2.cellphones.com.vn/media/wysiwyg/Phone/Apple/iPhone-16/iPhone-16-Pro-Max-12.jpg'); background-size: cover; background-position: center;">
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
                                 class="img-fluid hero-phone shadow-lg rounded-4 animate__animated animate__zoomIn" style="max-height: 400px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="swiper-slide" style="background-image: url('https://cdn2.cellphones.com.vn/media/wysiwyg/Phone/Apple/iPhone-16/iPhone-16-Pro-Max-12.jpg'); background-size: cover; background-position: center;">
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
                                 class="img-fluid hero-phone shadow-lg rounded-4 animate__animated animate__zoomIn" style="max-height: 400px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 4 -->
            <div class="swiper-slide" style="background-image: url('https://cdn2.cellphones.com.vn/media/wysiwyg/Phone/Apple/iPhone-16/iPhone-16-Pro-Max-12.jpg'); background-size: cover; background-position: center;">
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
                                 class="img-fluid hero-phone shadow-lg rounded-4 animate__animated animate__zoomIn" style="max-height: 400px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 5 -->
            <div class="swiper-slide" style="background-image: url('https://cdn2.cellphones.com.vn/media/wysiwyg/Phone/Apple/iPhone-16/iPhone-16-Pro-Max-12.jpg'); background-size: cover; background-position: center;">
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
                                 class="img-fluid hero-phone shadow-lg rounded-4 animate__animated animate__zoomIn" style="max-height: 400px;">
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Swiper navigation -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
    </div>
</section>




<!-- Featured Products -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Featured Smartphones</h2>
            <p class="lead text-muted">Discover our handpicked selection of the latest and most popular smartphones</p>
        </div>

        <div class="row">
            @foreach($featuredProducts as $product)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card product-card h-100">
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $product['image']) }}" class="img-fluid rounded" alt="{{ $product['name'] }}">


                        @if(isset($product['badge']))
                        <span class="badge badge-custom 
            @if($product['badge'] === 'Sale') bg-danger
            @elseif($product['badge'] === 'New') bg-success
            @elseif($product['badge'] === 'Popular') bg-warning text-dark
            @else bg-secondary
            @endif">
                            {{ $product['badge'] }}
                        </span>
                        @endif

                        <button class="btn btn-outline-light position-absolute" style="top: 10px; right: 10px;">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product['name'] }}</h5>

                        <div class="d-flex align-items-center mb-2">
                            <div class="rating-stars me-2">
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
                            <small class="text-muted">{{ $product['rating'] }} ({{ number_format($product['reviews']) }} reviews)</small>
                        </div>

                        @if(isset($product['features']))
                        <ul class="list-unstyled small text-muted mb-3">
                            @foreach($product['features'] as $feature)
                            <li>• {{ $feature }}</li>
                            @endforeach
                        </ul>
                        @endif

                        <div class="mb-3">
                            <span class="h4 fw-bold text-primary">${{ number_format($product['price']) }}</span>
                            @if(isset($product['original_price']) && $product['original_price'] > $product['price'])
                            <span class="price-original ms-2">${{ number_format($product['original_price']) }}</span>
                            @endif
                        </div>

                        <div class="mt-auto">
                            <a href="{{ route('products.show', $product['slug']) }}" class="btn btn-outline-primary w-100">
                                Xem Chi Tiết
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- All Products -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">All Smartphones</h2>
            <div class="d-flex align-items-center">
                <select class="form-select" style="width: auto;">
                    <option>Sort by Price</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                    <option>Most Popular</option>
                    <option>Newest First</option>
                </select>
            </div>
        </div>

        <div class="row">
            @foreach($products as $product)
            <div class="col-lg-3 col-md-6 mb-4">
                @include('sanpham.product-card', ['product' => $product, 'showDetails' => true])
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Stay Updated</h2>
        <p class="lead mb-4">Get notified about new arrivals, exclusive deals, and tech news</p>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form class="d-flex gap-2">
                    <input type="email" class="form-control" placeholder="Enter your email">
                    <button type="submit" class="btn btn-light">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
@section('scripts')