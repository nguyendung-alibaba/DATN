@extends('client.layouts.app')

@section('title', 'SmartPhone Pro - Latest iPhones & Samsung Phones')

@section('styles')

@section('content')
<section class="hero-section">
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">

            <!-- Slide 1 -->
            <div class="swiper-slide" style="background-image: url('https://cdn2.cellphones.com.vn/media/wysiwyg/Phone/Apple/iPhone-16/iPhone-16-Pro-Max-12.jpg');">
                <div class="slide-overlay"></div>
                <div class="container">
                    <div class="content animate__animated animate__fadeInLeft">
                        <span class="badge bg-light text-dark mb-3">Hàng Mới Về</span>
                        <h1 class="display-4 fw-bold">Smartphone Mới Nhất - Giá Cực Tốt</h1>
                        <p class="lead">Khám phá các mẫu iPhone và Samsung mới nhất với ưu đãi hấp dẫn và miễn phí vận chuyển.</p>
                        <a href="#" class="btn btn-light btn-lg me-2">Mua Ngay</a>
                        <a href="#" class="btn btn-outline-light btn-lg">So Sánh</a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide" style="background-image: url('https://cdn.tgdd.vn/Products/Images/42/319658/iphone-16-pro-max-titan-xanh-thumb-600x600.jpg');">
                <div class="slide-overlay"></div>
                <div class="container">
                    <div class="content animate__animated animate__fadeInRight">
                        <span class="badge bg-warning text-dark mb-3">Ưu Đãi Hot</span>
                        <h1 class="display-4 fw-bold">Nâng Cấp Lên iPhone 16 Pro</h1>
                        <p class="lead">Sở hữu công nghệ mới nhất từ Apple với giá ưu đãi đặc biệt.</p>
                        <a href="#" class="btn btn-warning btn-lg me-2">Mua Ngay</a>
                        <a href="#" class="btn btn-outline-warning btn-lg">Tìm Hiểu</a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="swiper-slide" style="background-image: url('https://cdn2.cellphones.com.vn/x/media/catalog/product/g/a/galaxy-s24-ultra-xam-1_1.jpg');">
                <div class="slide-overlay"></div>
                <div class="container">
                    <div class="content animate__animated animate__fadeInLeft">
                        <span class="badge bg-primary mb-3">Samsung Galaxy</span>
                        <h1 class="display-4 fw-bold">Trải Nghiệm Galaxy S24 Ultra</h1>
                        <p class="lead">Hiệu năng mạnh mẽ, camera đỉnh cao – hoàn hảo cho mọi nhu cầu.</p>
                        <a href="#" class="btn btn-primary btn-lg me-2">Khám Phá</a>
                        <a href="#" class="btn btn-outline-primary btn-lg">Chi Tiết</a>
                    </div>
                </div>
            </div>

            <!-- Slide 4 -->
            <div class="swiper-slide" style="background-image: url('https://cdn.tgdd.vn/Products/Images/42/281570/iphone-15-pink-thumb-600x600.jpg');">
                <div class="slide-overlay"></div>
                <div class="container">
                    <div class="content animate__animated animate__fadeInRight">
                        <span class="badge bg-success mb-3">Giảm Giá</span>
                        <h1 class="display-4 fw-bold">iPhone 15 Giảm Sốc Cuối Tuần</h1>
                        <p class="lead">Săn ngay iPhone 15 chính hãng với giá tốt nhất thị trường.</p>
                        <a href="#" class="btn btn-success btn-lg me-2">Xem Ngay</a>
                        <a href="#" class="btn btn-outline-success btn-lg">Chi Tiết</a>
                    </div>
                </div>
            </div>

            <!-- Slide 5 -->
            <div class="swiper-slide" style="background-image: url('https://cdn2.cellphones.com.vn/x/media/catalog/product/i/p/iphone-15-plus_3.png');">
                <div class="slide-overlay"></div>
                <div class="container">
                    <div class="content animate__animated animate__fadeInLeft">
                        <span class="badge bg-danger mb-3">Đặc Biệt</span>
                        <h1 class="display-4 fw-bold">Mua Smartphone Trả Góp 0%</h1>
                        <p class="lead">Dễ dàng sở hữu điện thoại yêu thích với chính sách trả góp linh hoạt.</p>
                        <a href="#" class="btn btn-danger btn-lg me-2">Đăng Ký Ngay</a>
                        <a href="#" class="btn btn-outline-danger btn-lg">Tư Vấn</a>
                    </div>
                </div>
            </div>

            <!-- Slide 6 -->
            <div class="swiper-slide" style="background-image: url('https://cdn2.cellphones.com.vn/x/media/catalog/product/v/i/vivo-v30e-tim-1_1.jpg');">
                <div class="slide-overlay"></div>
                <div class="container">
                    <div class="content animate__animated animate__fadeInRight">
                        <span class="badge bg-info text-dark mb-3">Tư Vấn Miễn Phí</span>
                        <h1 class="display-4 fw-bold">Chọn Điện Thoại Phù Hợp Với Bạn</h1>
                        <p class="lead">Đội ngũ tư vấn chuyên nghiệp sẽ giúp bạn chọn sản phẩm phù hợp nhất.</p>
                        <a href="#" class="btn btn-info btn-lg me-2">Liên Hệ</a>
                        <a href="#" class="btn btn-outline-info btn-lg">Tư Vấn Ngay</a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Nút điều hướng và phân trang -->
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
                                View Details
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