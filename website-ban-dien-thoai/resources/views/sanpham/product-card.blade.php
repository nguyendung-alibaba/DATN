<div class="card product-card h-100">
    <div class="position-relative">
        <img src="{{ asset('storage/uploads/sanpham/' . $product['image']) ?? 'https://via.placeholder.com/300x300/f8f9fa/6c757d?text=' . urlencode($product['name']) }}" 
             class="card-img-top" alt="{{ $product['name'] }}" style="height: 250px; object-fit: cover;">
        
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
                    @if($i <= floor($product['rating']))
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