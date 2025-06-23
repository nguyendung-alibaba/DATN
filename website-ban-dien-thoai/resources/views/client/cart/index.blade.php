@extends('client.layouts.app')

@section('title', 'Giỏ hàng của bạn - SmartPhone Pro')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">🛒 Giỏ hàng của bạn</h2>

    {{-- THÔNG BÁO --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($items->isEmpty())
        <div class="alert alert-info">Bạn chưa có sản phẩm nào trong giỏ hàng. <a href="{{ route('products.index') }}">Tiếp tục mua sắm</a>.</div>
    @else
        <div class="d-flex justify-content-between align-items-center mb-3">
            <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('Bạn có chắc chắn muốn xóa toàn bộ giỏ hàng?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">🗑 Xóa toàn bộ giỏ hàng</button>
            </form>

            <a href="{{ route('checkout.index') }}" class="btn btn-success">🧾 Tiến hành thanh toán</a>
        </div>

        <form method="POST" action="{{ route('cart.update_all') }}">
            @csrf
            @method('PUT')

            <table class="table table-bordered align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>#</th>
                        <th>Sản phẩm</th>
                        <th>Biến thể</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->product->ten_san_pham ?? '[Đã xóa]' }}</td>
                        <td>
                            Màu: {{ $item->variant->color->name ?? 'N/A' }},
                            Size: {{ $item->variant->size->name ?? 'N/A' }}
                        </td>
                        <td class="text-end">{{ number_format($item->don_gia, 0, ',', '.') }} đ</td>
                        <td class="text-center">
                            <input type="number" name="quantities[{{ $item->cart_item_id }}]" value="{{ $item->so_luong }}"
                                min="1" class="form-control text-center" style="width: 80px;">
                        </td>
                        <td class="text-end">{{ number_format($item->don_gia * $item->so_luong, 0, ',', '.') }} đ</td>
                        <td class="text-center">
                            <button type="submit" form="delete-form-{{ $item->cart_item_id }}" class="btn btn-sm btn-danger"
                                onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">Xóa</button>
                        </td>
                    </tr>
                    @endforeach

                    {{-- tổng tiền và voucher --}}

                    {{-- <tr class="fw-bold bg-light">
                        <td colspan="5" class="text-end">Tổng tiền:</td>
                        <td colspan="2" class="text-end text-danger">
                            @if(isset($voucher))
                                <del class="me-2">{{ number_format($tong_tien, 0, ',', '.') }} đ</del>
                                <span class="text-success fw-bold">
                                    {{ number_format($tong_tien * (1 - $voucher->discount / 100), 0, ',', '.') }} đ
                                </span>
                            @else
                                {{ number_format($tong_tien, 0, ',', '.') }} đ
                            @endif
                        </td>
                    </tr> --}}

                    {{-- nếu huỷ voucher cập nhật lại số tiền sau khi huỷ --}}
                    <tr class="fw-bold bg-light">
                        <td colspan="5" class="text-end">Tổng tiền:</td>
                        <td colspan="2" class="text-end text-danger">
                            @if(isset($voucher))
                                <del class="me-2">{{ number_format($tong_tien, 0, ',', '.') }} đ</del>
                                <span class="text-success fw-bold">
                                    {{ number_format($tien_sau_giam, 0, ',', '.') }} đ
                                </span>
                            @else
                                {{ number_format($tong_tien, 0, ',', '.') }} đ
                            @endif
                        </td>
                    </tr>
                    
                </tbody>
            </table>

            <div class="d-flex justify-content-between mt-4">
                <button type="submit" class="btn btn-primary">🔄 Cập nhật giỏ hàng</button>

                <div>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary me-2">❮ Tiếp tục mua sắm</a>
                    <a href="{{ route('checkout.index') }}" class="btn btn-success">🧾 Tiến hành thanh toán</a>
                </div>
            </div>
        </form>

            {{-- FORM ÁP DỤNG MÃ GIẢM GIÁ --}}
        <form action="{{ route('cart.applyVoucher') }}" method="POST" class="d-flex mb-3">
            @csrf
            <input type="text" name="voucher_code" class="form-control me-2" placeholder="Nhập mã giảm giá" required>
            <button type="submit" class="btn btn-outline-primary">Áp dụng mã</button>
        </form>

        {{-- Hiển thị mã giảm giá nếu đã áp dụng --}}
        @if(session('voucher_code'))
            <div class="alert alert-info">
                ✅ Đã áp dụng mã <strong>{{ session('voucher_code') }}</strong>             
            </div>
        @endif


        {{-- FORM XÓA TỪNG ITEM --}}
        @foreach($items as $item)
            <form id="delete-form-{{ $item->cart_item_id }}" method="POST" action="{{ route('cart.destroy', $item->cart_item_id) }}">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    @endif
</div>
@endsection
