@extends('client.layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-primary">Thanh Toán Đơn Hàng</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
        @csrf
        <div class="row">
            {{-- THÔNG TIN KHÁCH HÀNG --}}
            <div class="col-md-6">
                <h4>Thông tin khách hàng</h4>
                <div class="mb-3">
                    <label class="form-label">Họ và tên</label>
                    <input type="text" name="ten_khach_hang" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" name="so_dien_thoai" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Địa chỉ</label>
                    <input type="text" name="dia_chi" class="form-control" required>
                </div>

                <!-- <div class="mb-3">
                    <label class="form-label">Mã giảm giá</label>
                    <input type="text" name="ma_giam_gia" class="form-control">
                </div> -->

                <div class="mb-3">
                    <label class="form-label">Ghi chú</label>
                    <textarea name="ghi_chu" class="form-control" rows="3"></textarea>
                </div>
            </div>

            {{-- DANH SÁCH SẢN PHẨM --}}
            <div class="col-md-6">
                <h4>Đơn hàng của bạn</h4>

                @php
                    $tongTien = 0;
                    foreach ($products as $product) {
                        $tongTien += $product->gia_ban * 1; // hoặc $product->don_gia * $product->so_luong nếu lấy từ giỏ hàng
                    }
                @endphp

                <ul class="list-group mb-3" id="productList">
                    @foreach($products as $product)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div class="d-flex">
                            <img src="{{ asset('storage/' . $product->image) }}" width="60" height="60" class="rounded me-3">
                            <div>
                                <div><strong>{{ $product->ten_san_pham }}</strong></div>
                                <div class="text-muted">{{ number_format($product->gia_ban, 0, ',', '.') }}₫</div>
                            </div>
                        </div>
                        <span>x1</span>
                    </li>
                    @endforeach
                </ul>

                {{-- Chọn phí vận chuyển --}}
                <div class="mb-3">
                    <label class="form-label">Phí vận chuyển</label>
                    <select name="phi_van_chuyen" id="phiShip" class="form-select" onchange="capNhatTongTien()">
                        <option value="0">Miễn phí (Freeship)</option>
                        <option value="30000">30.000₫</option>
                    </select>
                </div>

                {{-- Tổng cộng --}}
                <div class="mb-3">
                    <label class="form-label">Tổng thanh toán</label>
                    <input type="text" id="tongThanhToan" class="form-control" value="{{ number_format($tongTien, 0, ',', '.') }}₫" readonly>
                </div>

                {{-- Hidden field để submit đúng dữ liệu --}}
                <input type="hidden" name="tong_tien" id="tongTienHidden" value="{{ $tongTien }}">

                <button type="submit" class="btn btn-success w-100">🧾 Xác nhận đặt hàng</button>
            </div>
        </div>
    </form>
</div>

{{-- JS cập nhật tổng tiền khi chọn phí ship --}}
<script>
    function capNhatTongTien() {
        const phiShip = parseInt(document.getElementById('phiShip').value);
        const tienHang = {{ $tongTien }};
        const tong = tienHang + phiShip;

        document.getElementById('tongThanhToan').value = tong.toLocaleString('vi-VN') + '₫';
        document.getElementById('tongTienHidden').value = tong;
    }
</script>
@endsection
