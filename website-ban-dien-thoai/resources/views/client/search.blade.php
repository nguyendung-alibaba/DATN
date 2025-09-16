@extends('client.layouts.app')

@section('title', 'Kết quả tìm kiếm')

@section('styles')
<style>
    .sort-btn {
        padding: 8px 16px;
        border: 2px solid transparent;
        border-radius: 8px;
        background-color: #f8f9fa;
        color: #333;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .sort-btn:hover {
        border-color: #dc3545;
        background-color: #ffe5e5;
        color: #dc3545;
    }

    .sort-btn.active {
        border-color: #dc3545;
        background-color: #ffe5e5;
        color: #dc3545;
        font-weight: 600;
    }

    .product-image {
        object-fit: cover;
        height: 250px;
        width: 100%;
        border-radius: 8px 8px 0 0;
    }

    .card-title {
        min-height: 50px;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <h3>SmartPhone Pro | Tìm kiếm từ khóa "{{ $query }}"</h3>
    <h5 class="text-xl font-semibold mb-4">
        Tìm thấy {{ $soLuong }} sản phẩm cho từ khóa "{{ $query }}"
    </h5>

    {{-- lọc sản phẩm theo giá tiền ngày ra mắt mới nhất --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <form method="GET" action="{{ route('search') }}" class="d-flex align-items-center">
            <input type="hidden" name="query" value="{{ $query }}">
            <div class="mb-4">
                <label class="form-label fw-bold mb-2 d-block">
                    <i class="bi bi-sort-down me-1"></i> Sắp xếp theo:
                </label>
                <div class="sort-buttons d-flex flex-wrap gap-2">
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" class="sort-btn {{ request('sort') == 'price_desc' ? 'active' : '' }}">
                        <i class="bi bi-sort-up"></i> Giá Cao - Thấp
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" class="sort-btn {{ request('sort') == 'price_asc' ? 'active' : '' }}">
                        <i class="bi bi-sort-down"></i> Giá Thấp - Cao
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" class="sort-btn {{ request('sort') == 'newest' ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i> Mới Nhất
                    </a>
                </div>
            </div>
        </form>
    </div>

    @if($results->count())
        <div class="row g-4 mt-4">
            @foreach($results as $product)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top product-image" alt="{{ $product->ten_san_pham }}">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <h5 class="card-title">{{ $product->ten_san_pham }}</h5>
                            <p class="text-danger fw-bold">
                                {{ number_format($product->gia_ban ?? 0) }}đ
                            </p>
                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary w-100 mt-auto">Xem Chi Tiết</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted mt-4">Không tìm thấy sản phẩm nào.</p>
    @endif
</div>
@endsection
