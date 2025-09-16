@extends('client.layouts.app')

@section('title', 'Kết quả tìm kiếm')

@section('content')
    <div class="container py-5">
        <h2>SmartPhone Pro | Kết quả cho: "{{ $query }}"</h2>

        @if($results->count())
            <div class="row g-4 mt-4">
                @foreach($results as $product)
                    <div class="col-md-4">
                        <div class="card h-100">
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->ten_san_pham }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->ten_san_pham }}</h5>
                                <p class="text-danger fw-bold">
                                    {{ number_format($product->gia_ban ?? 0) }}đ
                                </p>
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary w-100">Xem Chi Tiết</a>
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
