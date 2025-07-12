@extends('admin.layouts.admin')

@section('title', 'Chi tiết đơn hàng')

@section('content')
<h3>Chi tiết đơn hàng: {{ $donHang->ma_don_hang }}</h3>

<p>Người nhận: {{ $donHang->ten_nguoi_nhan }} | SĐT: {{ $donHang->so_dien_thoai }}</p>
<p>Địa chỉ: {{ $donHang->dia_chi }} | Email: {{ $donHang->email }}</p>

@php
$paymentMap = [
'cod' => 'Thanh toán khi nhận hàng (COD)',
'vnpay' => 'Thanh toán qua VNPay',
'bank' => 'Chuyển khoản ngân hàng',
'credit_card' => 'Thẻ tín dụng'
];

$badgeClasses = [
'Chờ xác nhận' => 'badge bg-warning text-dark',
'Đã xác nhận' => 'badge bg-primary',
'Đang giao hàng' => 'badge bg-info',
'Hoàn thành' => 'badge bg-success',
'Đã hủy' => 'badge bg-danger',
'Thất bại' => 'badge bg-secondary',
];

$badgeClass = $badgeClasses[$donHang->trang_thai] ?? 'badge bg-light text-dark';
@endphp

<p>Phương thức thanh toán:
    <span class="badge bg-light text-dark">
        {{ $paymentMap[$donHang->phuong_thuc_thanh_toan] ?? 'Không xác định' }}
    </span>
</p>

<p>Ghi chú: {{ $donHang->ghi_chu }}</p>
<p>Trạng thái: <span class="{{ $badgeClass }}">{{ $donHang->trang_thai }}</span></p>

{{-- ======= Thông tin hoàn trả từ bảng hoan_tra_hang (nếu có) ======= --}}
@if ($donHang->hoanTra)
<div class="card mt-4 border-warning">
    <div class="card-header bg-warning text-dark">
        <strong>📢 Yêu cầu hoàn trả / khiếu nại</strong>
    </div>
    <div class="card-body">
        <p><strong>Lý do:</strong> {{ $donHang->hoanTra->ly_do }}</p>
        <p><strong>Phương thức hoàn tiền:</strong> {{ $donHang->hoanTra->phuong_thuc_hoan ?? 'Không cung cấp' }}</p>
        <p><strong>Số tài khoản:</strong> {{ $donHang->hoanTra->stk_nguoi_nhan ?? 'Không cung cấp' }}</p>
        <p><strong>Thời gian yêu cầu:</strong> {{ \Carbon\Carbon::parse($donHang->hoanTra->ngay_yeu_cau)->format('d/m/Y H:i') }}</p>
        <p><strong>Trạng thái xử lý:</strong>
            @switch($donHang->hoanTra->trang_thai)
            @case('cho_xu_ly') <span class="badge bg-secondary">Chờ xử lý</span> @break
            @case('dang_tra') <span class="badge bg-info text-dark">Đang xử lý</span> @break
            @case('da_hoan_tra') <span class="badge bg-success">Đã hoàn trả</span> @break
            @case('tu_choi') <span class="badge bg-danger">Đã từ chối</span> @break
            @default <span class="badge bg-light text-dark">{{ $donHang->hoanTra->trang_thai }}</span>
            @endswitch
        </p>
    </div>
</div>
@endif

@if ($donHang->hoanTra && $donHang->hoanTra->isRejected())
<div class="alert alert-danger mt-3">
    <h5>❌ Yêu cầu hoàn trả đã bị từ chối</h5>
    <p><strong>Thời gian xử lý:</strong> {{ $donHang->hoanTra->updated_at->format('d/m/Y H:i') }}</p>
    <p><strong>Lý do gửi yêu cầu:</strong> {{ $donHang->hoanTra->ly_do }}</p>
    <p><strong>Lý do từ chối:</strong> {{ $donHang->hoanTra->ly_do_tu_choi ?? 'Không có ghi chú' }}</p>
</div>
@endif

<h4 class="mt-4">Sản phẩm:</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Tên SP</th>
            <th>Biến thể</th>
            <th>Số lượng</th>
            <th>Đơn giá</th>
            <th>Thành tiền</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($donHang->chiTiet as $ct)
        <tr>
            <td>{{ $ct->ten_san_pham }}</td>
            <td>{{ $ct->variant?->color?->ten_mau ?? '' }} / {{ $ct->variant?->size?->ten_size ?? '' }}</td>
            <td>{{ $ct->so_luong }}</td>
            <td>{{ number_format($ct->don_gia) }}đ</td>
            <td>{{ number_format($ct->thanh_tien) }}đ</td>
        </tr>
        @endforeach
    </tbody>
</table>

@if ($donHang->trang_thai === 'Chờ xác nhận')
<form method="POST" action="{{ route('donhang.confirm', $donHang->id) }}">
    @csrf
    <button type="submit" class="btn btn-success" onclick="return confirm('Xác nhận đơn hàng này?')">Xác nhận đơn hàng</button>
</form>
@endif

<a href="{{ route('don-hang.index') }}" class="btn btn-secondary mt-3">Quay lại</a>
<p><strong>Số lần giao thất bại:</strong> {{ $donHang->so_lan_giao_that_bai }}</p>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add any custom JavaScript here if needed
    });
</script>
@endsection