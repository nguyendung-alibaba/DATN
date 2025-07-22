@foreach($products as $product)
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
                        @if($i <= floor($product['rating']))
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
                <span class="h4 fw-bolder text-primary">{{ number_format($product['price']) }}₫</span>
                @if(isset($product['original_price']) && $product['original_price'] > $product['price'])
                <span class="text-decoration-line-through text-muted ms-2">{{ number_format($product['original_price']) }}₫</span>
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