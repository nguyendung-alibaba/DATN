@extends('admin.layouts.admin')

@section('title', 'Chi tiết đơn hàng')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm bg-gradient-primary text-white">
                <div class="card-body py-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-2 fw-bold">
                                <i class="fas fa-receipt me-2"></i>
                                Chi tiết đơn hàng
                            </h2>
                            <p class="mb-0 h5 opacity-90">{{ $donHang->ma_don_hang }}</p>
                        </div>
                        <div class="text-end">
                            @php
                            $badgeClasses = [
                            'Chờ xác nhận' => 'badge bg-warning text-dark fs-6',
                            'Đã xác nhận' => 'badge bg-info fs-6',
                            'Đang giao hàng' => 'badge bg-primary fs-6',
                            'Hoàn thành' => 'badge bg-success fs-6',
                            'Đã hủy' => 'badge bg-danger fs-6',
                            'Thất bại' => 'badge bg-secondary fs-6',
                            ];
                            $badgeClass = $badgeClasses[$donHang->trang_thai] ?? 'badge bg-light text-dark fs-6';
                            @endphp
                            <span class="{{ $badgeClass }} px-3 py-2">
                                <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                {{ $donHang->trang_thai }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 text-primary">
                        <i class="fas fa-user-circle me-2"></i>
                        Thông tin khách hàng
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="avatar bg-light rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                        <i class="fas fa-user text-primary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0">{{ $donHang->ten_nguoi_nhan }}</h6>
                                    <small class="text-muted">Người nhận</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="avatar bg-light rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                        <i class="fas fa-phone text-success"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0">{{ $donHang->so_dien_thoai }}</h6>
                                    <small class="text-muted">Số điện thoại</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="avatar bg-light rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                        <i class="fas fa-envelope text-info"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0">{{ $donHang->email }}</h6>
                                    <small class="text-muted">Email</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <div class="avatar bg-light rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                        <i class="fas fa-map-marker-alt text-danger"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0">{{ $donHang->dia_chi }}</h6>
                                    <small class="text-muted">Địa chỉ giao hàng</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($donHang->hoanTra)
            <div class="card border-0 shadow-sm mb-4 border-start border-warning border-4">
                <div class="card-header bg-gradient-warning text-dark py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Yêu cầu hoàn trả / khiếu nại
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted">Lý do</label>
                            <p class="mb-0">{{ $donHang->hoanTra->ly_do }}</p>
                        </div>
                        <div class="mb-0">
                                <small class="text-muted d-block">Ảnh minh chứng</small>
                                @php
                                $hinhAnhMinhChung = [];
                                // Kiểm tra xem mối quan hệ hoanTra có tồn tại và trường hinh_anh_minh_chung có dữ liệu không
                                if ($donHang->hoanTra && $donHang->hoanTra->hinh_anh_minh_chung) {
                                // Thử ép kiểu thủ công nếu Model::casts không hoạt động
                                if (is_string($donHang->hoanTra->hinh_anh_minh_chung)) {
                                $decoded = json_decode($donHang->hoanTra->hinh_anh_minh_chung, true);
                                if (is_array($decoded)) {
                                $hinhAnhMinhChung = $decoded;
                                } else {
                                // Nếu không phải JSON hợp lệ (ví dụ: chuỗi đơn), bọc nó vào mảng
                                $hinhAnhMinhChung = [$donHang->hoanTra->hinh_anh_minh_chung];
                                }
                                } elseif (is_array($donHang->hoanTra->hinh_anh_minh_chung)) {
                                // Nếu đã là mảng (nhờ casts), sử dụng trực tiếp
                                $hinhAnhMinhChung = $donHang->hoanTra->hinh_anh_minh_chung;
                                }
                                }
                                @endphp

                                @if (!empty($hinhAnhMinhChung))
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach ($hinhAnhMinhChung as $imagePath)
                                    @if ($imagePath) {{-- Đảm bảo đường dẫn không rỗng --}}
                                    <a href="{{ asset('storage/' . $imagePath) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $imagePath) }}" alt="Ảnh minh chứng" class="img-thumbnail" style="max-width: 100px; height: auto;">
                                    </a>
                                    @endif
                                    @endforeach
                                </div>
                                @else
                                <span class="fw-semibold text-muted">Không có ảnh minh chứng</span>
                                @endif
                            </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted">Thời gian yêu cầu</label>
                            <p class="mb-0">{{ \Carbon\Carbon::parse($donHang->hoanTra->ngay_yeu_cau)->format('d/m/Y H:i') }}</p>
                        </div>

                        {{-- THÊM ĐIỀU KIỆN MỚI TẠI ĐÂY: Chỉ hiển thị khối này nếu không phải trạng thái 'tu_choi' --}}
                        @if ($donHang->hoanTra->trang_thai !== 'tu_choi')
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted">Phương thức hoàn tiền</label>
                            <p class="mb-0">{{ $donHang->hoanTra->phuong_thuc_hoan ?? 'Không cung cấp' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted">Số tài khoản</label>
                            <p class="mb-0">{{ $donHang->hoanTra->stk_nguoi_nhan ?? 'Không cung cấp' }}</p>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Thông tin hoàn tiền</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    {{-- Phương thức hoàn tiền --}}
                                    <div class="col-md-4">
                                        <small class="text-muted d-block">Phương thức hoàn tiền</small>
                                        <span class="fw-semibold">
                                            {{ $donHang->hoanTra->phuong_thuc_hoan ?? 'Không xác định' }}
                                        </span>
                                    </div>

                                    {{-- Số tài khoản người nhận nếu có --}}
                                    @if ($donHang->hoanTra->stk_nguoi_nhan)
                                    <div class="col-md-4">
                                        <small class="text-muted d-block">Số tài khoản nhận</small>
                                        <span class="fw-semibold">{{ $donHang->hoanTra->stk_nguoi_nhan }}</span>
                                    </div>
                                    @endif

                                    {{-- Ngày hoàn trả --}}
                                    @if ($donHang->hoanTra->ngay_hoan_tra)
                                    <div class="col-md-4">
                                        <small class="text-muted d-block">Thời gian hoàn tiền</small>
                                        <span class="fw-semibold">
                                            {{ \Carbon\Carbon::parse($donHang->hoanTra->ngay_hoan_tra)->format('d/m/Y H:i') }}
                                        </span>
                                    </div>
                                    @endif

                                    {{-- Người hoàn tiền --}}
                                    @if ($donHang->hoanTra->nguoiHoan)
                                    <div class="col-md-4">
                                        <small class="text-muted d-block">Người hoàn tiền</small>
                                        <span class="fw-semibold">
                                            {{ $donHang->hoanTra->nguoiHoan->name }}
                                            @if ($donHang->hoanTra->nguoiHoan->email)
                                            ({{ $donHang->hoanTra->nguoiHoan->email }})
                                            @endif
                                        </span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif {{-- KẾT THÚC ĐIỀU KIỆN MỚI --}}

                        <div class="col-12">
                            <label class="form-label fw-semibold text-muted">Trạng thái xử lý</label>
                            <div>
                                @switch($donHang->hoanTra->trang_thai)
                                @case('cho_xu_ly')
                                <span class="badge bg-secondary fs-6 px-3 py-2">
                                    <i class="fas fa-clock me-1"></i>Chờ xử lý
                                </span>
                                @break
                                @case('dang_tra')
                                <span class="badge bg-info fs-6 px-3 py-2">
                                    <i class="fas fa-cog fa-spin me-1"></i>Đang xử lý
                                </span>
                                @break
                                @case('da_hoan_tra')
                                <span class="badge bg-success fs-6 px-3 py-2">
                                    <i class="fas fa-check me-1"></i>Đã hoàn trả
                                </span>
                                @break
                                @case('tu_choi')
                                <span class="badge bg-danger fs-6 px-3 py-2">
                                    <i class="fas fa-times me-1"></i>Đã từ chối
                                </span>
                                @break
                                @default
                                <span class="badge bg-light text-dark fs-6 px-3 py-2">{{ $donHang->hoanTra->trang_thai }}</span>
                                @endswitch
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Vẫn giữ nguyên khối alert cảnh báo bị từ chối --}}
            @if ($donHang->hoanTra && $donHang->hoanTra->trang_thai === 'tu_choi')
            <div class="alert alert-danger border-0 shadow-sm mb-4">
                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-times-circle fa-2x text-danger"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="alert-heading">Yêu cầu hoàn trả đã bị từ chối</h5>
                        <hr>
                        <p class="mb-2"><strong>Thời gian xử lý:</strong> {{ $donHang->hoanTra->updated_at->format('d/m/Y H:i') }}</p>
                        <p class="mb-2"><strong>Lý do gửi yêu cầu:</strong> {{ $donHang->hoanTra->ly_do }}</p>
                        <p class="mb-0"><strong>Lý do từ chối:</strong> {{ $donHang->hoanTra->ly_do_tu_choi ?? 'Không có ghi chú' }}</p>
                    </div>
                </div>
            </div>
            @endif
            @endif {{-- Đóng thẻ @if ($donHang->hoanTra) --}}

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 text-primary">
                        <i class="fas fa-shopping-bag me-2"></i>
                        Sản phẩm đặt hàng
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 fw-semibold py-3">Sản phẩm</th>
                                    <th class="border-0 fw-semibold py-3">Biến thể</th>
                                    <th class="border-0 fw-semibold py-3 text-center">Số lượng</th>
                                    <th class="border-0 fw-semibold py-3 text-end">Đơn giá</th>
                                    <th class="border-0 fw-semibold py-3 text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($donHang->chiTiet as $ct)
                                <tr class="border-bottom">
                                    <td class="py-4">
                                        <div class="d-flex align-items-center">
                                            @if ($ct->sanPham && $ct->sanPham->image)
                                            <img src="{{ asset('storage/' . $ct->sanPham->image) }}"
                                                alt="{{ $ct->sanPham->ten_san_pham }}"
                                                class="me-3 rounded product-image">
                                            @else
                                            <img src="https://placehold.co/60x60/e9ecef/6c757d?text=No+Image"
                                                alt="No Image"
                                                class="me-3 rounded product-image">
                                            @endif
                                            <div>
                                                <h6 class="mb-0 fw-semibold">{{ $ct->sanPham->ten_san_pham ?? 'Sản phẩm không tồn tại' }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        @if ($ct->variant)
                                        <div class="d-flex flex-column gap-2">
                                            <span class="badge bg-secondary-subtle text-secondary border">
                                                <i class="fas fa-palette me-1"></i>
                                                {{ $ct->variant->color->name ?? 'Không xác định' }}
                                            </span>
                                            <span class="badge bg-info-subtle text-info border">
                                                <i class="fas fa-expand-arrows-alt me-1"></i>
                                                {{ $ct->variant->size->name ?? 'Không xác định' }}
                                            </span>
                                        </div>
                                        @else
                                        <em class="text-muted">
                                            <i class="fas fa-minus me-1"></i>
                                            Không có biến thể
                                        </em>
                                        @endif
                                    </td>
                                    <td class="py-4 text-center">
                                        <span class="badge bg-primary-subtle text-primary border fs-6 px-3 py-2">
                                            {{ $ct->so_luong }}
                                        </span>
                                    </td>
                                    <td class="py-4 text-end fw-semibold">
                                        <span class="text-muted">{{ number_format($ct->don_gia) }}đ</span>
                                    </td>
                                    <td class="py-4 text-end">
                                        <span class="fw-bold text-primary h6 mb-0">{{ number_format($ct->thanh_tien) }}đ</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 text-primary">
                        <i class="fas fa-info-circle me-2"></i>
                        Thông tin thanh toán
                    </h5>
                </div>
                <div class="card-body">
                    @php
                    $paymentMap = [
                    'cod' => ['name' => 'Thanh toán khi nhận hàng (COD)', 'icon' => 'fas fa-money-bill-wave', 'color' => 'success'],
                    'vnpay' => ['name' => 'Thanh toán qua VNPay', 'icon' => 'fab fa-cc-visa', 'color' => 'primary'],
                    'bank' => ['name' => 'Chuyển khoản ngân hàng', 'icon' => 'fas fa-university', 'color' => 'info'],
                    'credit_card' => ['name' => 'Thẻ tín dụng', 'icon' => 'fas fa-credit-card', 'color' => 'warning']
                    ];
                    $paymentInfo = $paymentMap[$donHang->phuong_thuc_thanh_toan] ?? ['name' => 'Không xác định', 'icon' => 'fas fa-question-circle', 'color' => 'secondary'];
                    @endphp

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-muted small">Phương thức thanh toán</label>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar bg-{{ $paymentInfo['color'] }}-subtle rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 40px; height: 40px;">
                                    <i class="{{ $paymentInfo['icon'] }} text-{{ $paymentInfo['color'] }}"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <span class="fw-semibold">{{ $paymentInfo['name'] }}</span>
                            </div>
                        </div>
                    </div>

                    @if ($donHang->ghi_chu)
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-muted small">Ghi chú</label>
                        <div class="bg-light rounded p-3">
                            <i class="fas fa-comment-alt text-muted me-2"></i>
                            <span>{{ $donHang->ghi_chu }}</span>
                        </div>
                    </div>
                    @endif

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-muted small">Số lần giao thất bại</label>
                        <div class="d-flex align-items-center">
                            @if($donHang->so_lan_giao_that_bai > 0)
                            <span class="badge bg-danger fs-6 px-3 py-2">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                {{ $donHang->so_lan_giao_that_bai }} lần
                            </span>
                            @else
                            <span class="badge bg-success fs-6 px-3 py-2">
                                <i class="fas fa-check me-1"></i>
                                Chưa có lần thất bại
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4 mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 text-primary">
                        <i class="fas fa-calculator me-2"></i>
                        Tổng kết đơn hàng
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="fw-semibold text-muted">Tổng tiền hàng:</span>
                            <span class="fw-semibold">{{ number_format($donHang->tong_tien_hang) }}đ</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="fw-semibold text-muted">Phí vận chuyển:</span>
                            <span class="fw-semibold">{{ number_format($donHang->phi_van_chuyen) }}đ</span>
                        </li>
                        @if ($donHang->ma_giam_gia) {{-- Assuming you have a discount code field --}}
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="fw-semibold text-muted">Mã giảm giá ({{ $donHang->ma_giam_gia->ma ?? 'N/A' }}):</span>
                            <span class="fw-semibold text-danger">- {{ number_format($donHang->giam_gia) }}đ</span>
                        </li>
                        @endif
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 pt-3 border-top mt-3">
                            <h5 class="mb-0 text-primary">Tổng cộng:</h5>
                            <h4 class="mb-0 text-primary fw-bold">{{ number_format($donHang->tong_thanh_toan) }}đ</h4>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    @if ($donHang->trang_thai === 'Chờ xác nhận') {{-- Đã thay đổi 'pending' thành 'Chờ xác nhận' cho đồng bộ với badge --}}
                    <form method="POST" action="{{ route('donhang.confirm', $donHang->id) }}" class="mb-3">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 py-3"
                            onclick="return confirm('Xác nhận đơn hàng này?')">
                            <i class="fas fa-check-circle me-2"></i>
                            Xác nhận đơn hàng
                        </button>
                    </form>
                    @endif

                    <a href="{{ route('don-hang.index') }}" class="btn btn-outline-secondary w-100 py-3">
                        <i class="fas fa-arrow-left me-2"></i>
                        Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --bs-gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --bs-gradient-warning: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .bg-gradient-primary {
        background: var(--bs-gradient-primary) !important;
    }

    .bg-gradient-warning {
        background: var(--bs-gradient-warning) !important;
    }

    .avatar {
        transition: all 0.3s ease;
    }

    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important; /* Lighter shadow on hover */
    }

    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, .05);
    }

    .badge {
        font-weight: 500;
    }

    .border-start.border-4 {
        border-width: 4px !important;
    }

    @media (max-width: 768px) {
        .avatar {
            width: 35px !important;
            height: 35px !important;
        }

        .card-body {
            padding: 1rem;
        }
    }

    /* ĐỊNH NGHĨA CSS MỚI CHO ẢNH SẢN PHẨM */
    .product-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        opacity: 0;
        /* MẶC ĐỊNH ẨN ẢY */
        transition: opacity 0.3s ease;
    }

    .product-image.loaded {
        opacity: 1;
        /* HIỂN THỊ KHI ĐÃ TẢI XONG */
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add smooth scrolling animation for cards (giữ nguyên logic này)
        const cards = document.querySelectorAll('.card');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        });

        cards.forEach((card) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });

        // Cập nhật logic loading animation cho hình ảnh
        const productImages = document.querySelectorAll('img.product-image'); // Chỉ chọn các ảnh có class .product-image
        productImages.forEach(img => {
            // Kiểm tra nếu ảnh đã hoàn tất tải (thường xảy ra với ảnh từ cache)
            if (img.complete) {
                img.classList.add('loaded'); // Thêm class 'loaded' ngay lập tức
            } else {
                // Nếu chưa tải, thêm trình lắng nghe sự kiện 'load'
                img.addEventListener('load', function() {
                    this.classList.add('loaded'); // Khi tải xong, thêm class 'loaded'
                });
            }
        });
    });
</script>
@endsection