@extends('admin.layouts.admin')

@section('title', 'Chi tiết đơn hàng')

@section('content')
    <div class="content-card p-4">
        <h3 class="mb-3 text-primary"><i class="fas fa-receipt me-2"></i>Đơn hàng: #{{ $donHang->ma_don_hang }}</h3>

        {{-- Thông tin người nhận --}}
        <div class="mb-3">
            <p class="mb-1"><strong>👤 Người nhận:</strong> {{ $donHang->ten_nguoi_nhan }} | 📞 {{ $donHang->so_dien_thoai }}</p>
            <p class="mb-1"><strong>📍 Địa chỉ:</strong> {{ $donHang->dia_chi }}</p>
            <p class="mb-1"><strong>📧 Email:</strong> {{ $donHang->email }}</p>
        </div>

        {{-- Thông tin thanh toán --}}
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

        <div class="mb-3">
            <p class="mb-1"><strong>💳 Phương thức thanh toán:</strong>
                <span class="badge bg-light text-dark">{{ $paymentMap[$donHang->phuong_thuc_thanh_toan] ?? 'Không xác định' }}</span>
            </p>
            <p class="mb-1"><strong>📝 Ghi chú:</strong> {{ $donHang->ghi_chu ?? 'Không có' }}</p>
            <p class="mb-1"><strong>📦 Trạng thái:</strong> <span class="{{ $badgeClass }}">{{ $donHang->trang_thai }}</span></p>
            <p class="mb-1"><strong>🚫 Số lần giao thất bại:</strong> {{ $donHang->so_lan_giao_that_bai }}</p>
        </div>

        {{-- Khiếu nại --}}
        @if ($donHang->ly_do_khieu_nai)
            <div class="alert alert-warning">
                <h5 class="mb-2">📢 Khiếu nại đã gửi</h5>
                <p><strong>⏰ Thời gian:</strong> {{ \Carbon\Carbon::parse($donHang->ngay_khieu_nai)->format('d/m/Y H:i') }}</p>
                <p><strong>❗ Lý do:</strong> {{ $donHang->ly_do_khieu_nai }}</p>
            </div>
        @endif

        {{-- Hoàn tiền --}}
        @if ($donHang->ngay_hoan_tien)
            <div class="alert alert-info">
                <h5 class="mb-2">💸 Đơn hàng đã hoàn tiền</h5>
                <p><strong>Phương thức:</strong> {{ strtoupper($donHang->phuong_thuc_hoan) }}</p>
                @if ($donHang->stk_nguoi_nhan)
                    <p><strong>Số tài khoản nhận:</strong> {{ $donHang->stk_nguoi_nhan }}</p>
                @endif
                <p><strong>Thời gian:</strong> {{ \Carbon\Carbon::parse($donHang->ngay_hoan_tien)->format('d/m/Y H:i') }}</p>
            </div>
        @endif

        {{-- Danh sách sản phẩm --}}
        <h4 class="mt-4">🛍️ Sản phẩm</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-light">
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
                            <td>{{ $ct->variant?->color?->ten_mau ?? '-' }} / {{ $ct->variant?->size?->ten_size ?? '-' }}</td>
                            <td>{{ $ct->so_luong }}</td>
                            <td>{{ number_format($ct->don_gia) }}đ</td>
                            <td>{{ number_format($ct->thanh_tien) }}đ</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Xác nhận nếu đang chờ --}}
        @if ($donHang->trang_thai === 'Chờ xác nhận')
            <form method="POST" action="{{ route('donhang.confirm', $donHang->id) }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check-circle me-1"></i> Xác nhận đơn hàng
                </button>
            </form>
        @endif

        <a href="{{ route('don-hang.index') }}" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách
        </a>
    </div>

    {{-- Style nội bộ --}}
    <style>
        .content-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        }

        .table td, .table th {
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: #f8fafc;
        }

        .alert h5 {
            font-size: 1.125rem;
            font-weight: 600;
        }

        h3, h4 {
            font-weight: 600;
        }
    </style>
@endsection
