@extends('client.layouts.app')

@section('title', $product->name . ' - SmartPhone Pro')

@section('content')

    <div class="container py-5">
        <div class="row g-4">
            <!-- Hình ảnh sản phẩm -->
            <div class="col-md-6">
                <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">
            </div>

            <!-- Thông tin sản phẩm -->
            <div class="col-md-6">
                <h1 class="fw-bold">{{ $product->name }}</h1>

                <!-- Đánh giá sao -->
                <div class="rating-stars mb-3">
                    @for($i = 0; $i < 5; $i++)
                        <i class="bi bi-star{{ $i < $product->rating ? '-fill' : '' }}"></i>
                    @endfor
                </div>

                <!-- Giá -->
                <p class="fs-4 text-danger fw-bold">
                    {{ number_format($product->price_after_discount, 0, ',', '.') }}đ
                    @if($product->discount)
                        <span class="price-original ms-3 text-muted text-decoration-line-through">
                            {{ number_format($product->original_price, 0, ',', '.') }}đ
                        </span>
                    @endif
                </p>

                <p class="mt-4">{{ $product->description }}</p>

                <!-- Form thêm vào giỏ hàng -->
                <form action="{{ route('cart.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->product_id }}">

                    <div class="mb-3">
                        <label for="quantity" class="form-label fw-bold">Số lượng</label>
                        <input type="number" name="quantity" value="1" min="1" class="form-control" style="width: 100px;">
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-cart-plus"></i> Thêm vào giỏ
                    </button>
                </form>

                <a href="{{ route('products.index') }}" class="btn btn-link text-decoration-none mt-3">
                    <i class="bi bi-arrow-left-circle"></i> Quay lại trang chủ
                </a>
            </div>
        </div>
    </div>

@endsection