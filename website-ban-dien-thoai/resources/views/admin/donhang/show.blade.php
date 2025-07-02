@extends('admin.layouts.admin')

@section('title', 'Chi tiết đơn hàng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="m-0">Chi tiết đơn hàng</h2>
    <a href="{{ route('donhang.index') }}" class="btn btn-primary">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
</div>

<div class="content-card">
    <div class="content-card-body">
        <h3>Thông tin đơn hàng</h3>
        <p>Mã đơn hàng: {{ $order->ma_don_hang }}</p>
        <p>Người đặt: {{ $order->user->name }}</p>
        <p>Người nhận: {{ $order->ten_nguoi_nhan }}</p>
        <p>Ngày đặt: {{ $order->ngay_dat }}</p>
        <p>Trạng thái: 
            <span class="badge bg-{{ $order->trang_thai == 'pending' ? 'warning' : 
                ($order->trang_thai == 'confirmed' ? 'info' : 
                ($order->trang_thai == 'processing' ? 'primary' : 
                ($order->trang_thai == 'shipping' ? 'secondary' : 
                ($order->trang_thai == 'delivered' ? 'success' : 
                ($order->trang_thai == 'completed' ? 'success' : 
                ($order->trang_thai == 'cancelled' ? 'danger' : 
                ($order->trang_thai == 'failed' ? 'danger' : 'secondary'))))))) }}">
                {{ $order->trang_thai_text }}
            </span>
        </p>
    </div>

    <div class="content-card-body">
        <h3>Cập nhật trạng thái đơn hàng</h3>
        <form action="{{ route('donhang.updateStatus', $order->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="trang_thai" class="form-label">Trạng thái mới</label>
                        <select class="form-select" id="trang_thai" name="trang_thai" required>
                            <option value="pending" {{ $order->trang_thai == 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                            <option value="confirmed" {{ $order->trang_thai == 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                            <option value="processing" {{ $order->trang_thai == 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                            <option value="shipping" {{ $order->trang_thai == 'shipping' ? 'selected' : '' }}>Đang giao hàng</option>
                            <option value="delivered" {{ $order->trang_thai == 'delivered' ? 'selected' : '' }}>Đã giao hàng</option>
                            <option value="completed" {{ $order->trang_thai == 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                            <option value="cancelled" {{ $order->trang_thai == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                            <option value="failed" {{ $order->trang_thai == 'failed' ? 'selected' : '' }}>Thất bại</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="ghi_chu" class="form-label">Ghi chú (tùy chọn)</label>
                        <textarea class="form-control" id="ghi_chu" name="ghi_chu" rows="3" placeholder="Ghi chú cho việc thay đổi trạng thái">{{ $order->ghi_chu ?? '' }}</textarea>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle"></i> Cập nhật trạng thái
            </button>
        </form>
    </div>

    <div class="content-card-body">
        <h3>Chi tiết đơn hàng</h3>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->chiTiet as $item)
                <tr>
                    <td>{{ $item->sanPham->ten_san_pham }}</td> 
                    <td>{{ $item->so_luong }}</td>
                    <td>{{ $item->don_gia }}</td>
                    <td>{{ $item->thanh_tien }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="content-card-body">
        <h3>Thông tin thanh toán</h3>
        <p>Phương thức thanh toán: {{ $order->phuong_thuc_thanh_toan }}</p>
        <p>Tổng tiền: {{ $order->tong_tien }}</p>
        <p>Ghi chú: {{ $order->ghi_chu }}</p>
    </div>


    <div class="content-card-body">
        <h3>Thông tin người nhận</h3>
        <p>Tên người nhận: {{ $order->ten_nguoi_nhan }}</p>
        <p>Địa chỉ: {{ $order->dia_chi }}</p>
        <p>Số điện thoại: {{ $order->so_dien_thoai }}</p>
    </div>
</div>
@endsection