@extends('admin.layouts.admin')

@section('title', 'Cập nhật đơn hàng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="m-0">Cập nhật đơn hàng</h2>
    <a href="{{ route('donhang.index') }}" class="btn btn-primary">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
</div>

<form action="{{ route('donhang.update', $order->id) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="content-card">
        <!-- Thông tin đơn hàng (read-only) -->
        <div class="content-card-body">
            <h3>Thông tin đơn hàng</h3>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Mã đơn hàng:</strong> {{ $order->ma_don_hang }}</p>
                    <p><strong>Người đặt:</strong> {{ $order->user->name }}</p>
                    <p><strong>Ngày đặt:</strong> {{ $order->ngay_dat }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Phương thức thanh toán:</strong> {{ $order->phuong_thuc_thanh_toan }}</p>
                    <p><strong>Tổng tiền:</strong> {{ number_format($order->tong_tien) }} VNĐ</p>
                    <p><strong>Trạng thái:</strong> 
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
            </div>
        </div>

        <!-- Thông tin người nhận (editable) -->
        <div class="content-card-body">
            <h3>Thông tin người nhận</h3>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="ten_nguoi_nhan" class="form-label">Tên người nhận <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('ten_nguoi_nhan') is-invalid @enderror" 
                               id="ten_nguoi_nhan" name="ten_nguoi_nhan" 
                               value="{{ old('ten_nguoi_nhan', $order->ten_nguoi_nhan) }}" required>
                        @error('ten_nguoi_nhan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" 
                               value="{{ old('email', $order->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="so_dien_thoai" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('so_dien_thoai') is-invalid @enderror" 
                               id="so_dien_thoai" name="so_dien_thoai" 
                               value="{{ old('so_dien_thoai', $order->so_dien_thoai) }}" required>
                        @error('so_dien_thoai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="dia_chi" class="form-label">Địa chỉ <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('dia_chi') is-invalid @enderror" 
                                  id="dia_chi" name="dia_chi" rows="3" required>{{ old('dia_chi', $order->dia_chi) }}</textarea>
                        @error('dia_chi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <label for="ghi_chu" class="form-label">Ghi chú</label>
                        <textarea class="form-control @error('ghi_chu') is-invalid @enderror" 
                                  id="ghi_chu" name="ghi_chu" rows="3">{{ old('ghi_chu', $order->ghi_chu) }}</textarea>
                        @error('ghi_chu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Chi tiết sản phẩm (read-only) -->
        <div class="content-card-body">
            <h3>Chi tiết sản phẩm</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Sản phẩm</th>
                            <th class="text-center">Số lượng</th>
                            <th class="text-end">Đơn giá</th>
                            <th class="text-end">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->chiTiet as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($item->sanPham->hinh_anh)
                                        <img src="{{ asset('uploads/sanpham/' . $item->sanPham->hinh_anh) }}" 
                                             alt="{{ $item->sanPham->ten_san_pham }}" 
                                             class="me-2" style="width: 50px; height: 50px; object-fit: cover;">
                                    @endif
                                    <div>
                                        <strong>{{ $item->sanPham->ten_san_pham }}</strong>
                                        @if($item->bien_the_id)
                                            <br><small class="text-muted">Biến thể: {{ $item->bienThe->ten_bien_the ?? 'N/A' }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">{{ $item->so_luong }}</td>
                            <td class="text-end">{{ number_format($item->don_gia) }} VNĐ</td>
                            <td class="text-end">{{ number_format($item->thanh_tien) }} VNĐ</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="3" class="text-end">Tổng cộng:</th>
                            <th class="text-end">{{ number_format($order->tong_tien) }} VNĐ</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Nút cập nhật -->
        <div class="content-card-body">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('donhang.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Hủy
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Cập nhật thông tin đơn hàng
                </button>
            </div>
        </div>
    </div>
</form>
@endsection