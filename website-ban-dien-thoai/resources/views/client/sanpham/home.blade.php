@extends('client.layouts.app')

@section('title', 'SmartPhone Pro - Latest iPhones & Samsung Phones')

@section('styles')

@section('content')
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <span class="badge bg-light text-dark mb-3">New Arrivals</span>
                <h1 class="display-4 fw-bold mb-4">Latest Smartphones at Unbeatable Prices</h1>
                <p class="lead mb-4">Discover the newest iPhone and Samsung models with exclusive deals and free shipping.</p>
                <div class="d-flex flex-column flex-sm-row gap-3">
                    <a href="#" class="btn btn-light btn-lg">Shop Now</a>
                    <a href="#" class="btn btn-outline-light btn-lg">Compare Models</a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://cdn2.cellphones.com.vn/insecure/rs:fill:0:0/q:90/plain/https://cellphones.com.vn/media/wysiwyg/Phone/Apple/iPhone-16/iPhone-16-Pro-Max-12.jpg"
                    alt="Latest Smartphones" class="img-fluid">
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 border-bottom">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 text-center mb-4">
                <div class="feature-icon bg-success bg-opacity-10">
                    <i class="bi bi-truck fs-3 text-success"></i>
                </div>
                <h5 class="fw-bold">Free Shipping</h5>
                <p class="text-muted">On orders over $500</p>
            </div>
            <div class="col-lg-3 col-md-6 text-center mb-4">
                <div class="feature-icon bg-primary bg-opacity-10">
                    <i class="bi bi-shield-check fs-3 text-primary"></i>
                </div>
                <h5 class="fw-bold">2-Year Warranty</h5>
                <p class="text-muted">Full protection</p>
            </div>
            <div class="col-lg-3 col-md-6 text-center mb-4">
                <div class="feature-icon bg-info bg-opacity-10">
                    <i class="bi bi-headset fs-3 text-info"></i>
                </div>
                <h5 class="fw-bold">24/7 Support</h5>
                <p class="text-muted">Expert assistance</p>
            </div>
            <div class="col-lg-3 col-md-6 text-center mb-4">
                <div class="feature-icon bg-warning bg-opacity-10">
                    <i class="bi bi-arrow-repeat fs-3 text-warning"></i>
                </div>
                <h5 class="fw-bold">Easy Returns</h5>
                <p class="text-muted">30-day policy</p>
            </div>
        </div>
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