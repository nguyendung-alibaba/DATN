@extends('client.layouts.app') {{-- hoặc layouts.master tùy bạn --}}
@section('content')
<div class="container mt-4">
    <h2 class="mb-4">🛒 Giỏ hàng của bạn</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($items->isEmpty())
        <div class="alert alert-info">Bạn chưa có sản phẩm nào trong giỏ hàng.</div>
    @else
        <form method="POST" action="{{ route('cart.clear') }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger mb-3">🗑 Xóa toàn bộ giỏ hàng</button>
        </form>

        <table class="table table-bordered">
            <thead class="table-dark">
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
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ $item->product->ten_san_pham ?? '[SP đã xóa]' }}
                        </td>
                        <td>
                            @if ($item->variant)
                                Màu: {{ $item->variant->color->ten_mau ?? '' }},
                                Size: {{ $item->variant->size->ten_size ?? '' }}
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ number_format($item->don_gia, 0, ',', '.') }} đ</td>
                        <td>
                            <form method="POST" action="{{ route('cart.update', $item->cart_item_id) }}">
                                @csrf
                                @method('PUT')
                                <input type="number" name="so_luong" value="{{ $item->so_luong }}" min="1" class="form-control d-inline-block" style="width: 80px;">
                                <button class="btn btn-sm btn-primary">Cập nhật</button>
                            </form>
                        </td>
                        <td>{{ number_format($item->don_gia * $item->so_luong, 0, ',', '.') }} đ</td>
                        <td>
                            <form method="POST" action="{{ route('cart.destroy', $item->cart_item_id) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr class="fw-bold bg-light">
                    <td colspan="5" class="text-end">Tổng tiền:</td>
                    <td colspan="2">{{ number_format($tong_tien, 0, ',', '.') }} đ</td>
                </tr>
            </tbody>
        </table>

        <a href="{{ route('checkout.index') }}" class="btn btn-success float-end">🧾 Tiến hành thanh toán</a>
    @endif
</div>
@endsection
