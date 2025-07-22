@extends('client.layouts.app')

@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="mb-0 fw-bold text-dark">
                <i class="fas fa-shopping-bag me-2 text-primary"></i>
                Đơn hàng của tôi
            </h2>
            <p class="text-muted mb-0">Quản lý và theo dõi tình trạng đơn hàng của bạn</p>
        </div>
    </div>

    <!-- Advanced Filter Section -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h6 class="card-title mb-3">
                <i class="fas fa-filter me-2"></i>
                Tìm kiếm & Lọc đơn hàng
            </h6>
            <form method="GET" class="row g-3">
                <div class="col-lg-4 col-md-6">
                    <label class="form-label small fw-semibold text-muted">Mã đơn hàng</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="ma_don" class="form-control"
                            placeholder="Nhập mã đơn hàng..."
                            value="{{ request('ma_don') }}">
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <label class="form-label small fw-semibold text-muted">Tháng/Năm</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-calendar text-muted"></i>
                        </span>
                        <input type="text" name="thang_nam" class="form-control"
                            id="filter-thang-nam"
                            placeholder="Chọn tháng..."
                            value="{{ request('thang_nam') }}">
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <label class="form-label small fw-semibold text-muted">Thao tác</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="fas fa-search me-1"></i>
                            Lọc
                        </button>
                        <a href="{{ route('client.donhang.index') }}" class="btn btn-outline-secondary flex-fill">
                            <i class="fas fa-redo me-1"></i>
                            Đặt lại
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Status Filter Tabs -->
    <div class="card shadow-sm mb-4">
        <div class="card-body py-3">
            <div class="d-flex flex-wrap gap-2">
                @php $filter = request('loc'); @endphp
                <a href="{{ route('client.donhang.index') }}"
                    class="btn {{ !$filter ? 'btn-primary' : 'btn-outline-primary' }} btn-sm rounded-pill">
                    <i class="fas fa-list me-1"></i>
                    Tất cả
                </a>
                <a href="{{ route('client.donhang.index', ['loc' => 'cho_xu_ly']) }}"
                    class="btn {{ $filter === 'cho_xu_ly' ? 'btn-warning text-dark' : 'btn-outline-warning' }} btn-sm rounded-pill">
                    <i class="fas fa-clock me-1"></i>
                    Chờ xử lý
                </a>
                <a href="{{ route('client.donhang.index', ['loc' => 'dang_giao']) }}"
                    class="btn {{ $filter === 'dang_giao' ? 'btn-info' : 'btn-outline-info' }} btn-sm rounded-pill">
                    <i class="fas fa-shipping-fast me-1"></i>
                    Đang giao
                </a>
                <a href="{{ route('client.donhang.index', ['loc' => 'hoan_thanh']) }}"
                    class="btn {{ $filter === 'hoan_thanh' ? 'btn-success' : 'btn-outline-success' }} btn-sm rounded-pill">
                    <i class="fas fa-check-circle me-1"></i>
                    Hoàn thành
                </a>
                <a href="{{ route('client.donhang.index', ['loc' => 'huy']) }}"
                    class="btn {{ $filter === 'huy' ? 'btn-danger' : 'btn-outline-danger' }} btn-sm rounded-pill">
                    <i class="fas fa-times-circle me-1"></i>
                    Đã hủy / Thất bại
                </a>
                <a href="{{ route('client.donhang.index', ['loc' => 'hoan_tra']) }}"
                    class="btn {{ $filter === 'hoan_tra' ? 'btn-secondary' : 'btn-outline-secondary' }} btn-sm rounded-pill">
                    <i class="fas fa-undo me-1"></i>
                    Đã yêu cầu hoàn trả
                </a>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Orders List -->
    @if ($donHangs->isEmpty())
    <div class="card shadow-sm">
        <div class="card-body text-center py-5">
            <div class="mb-4">
                <i class="fas fa-shopping-cart fa-4x text-muted"></i>
            </div>
            <h5 class="text-muted">Chưa có đơn hàng nào</h5>
            <p class="text-muted">Hãy khám phá và mua sắm những sản phẩm yêu thích nhé!</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">
                <i class="fas fa-shopping-bag me-2"></i>
                Mua sắm ngay
            </a>
        </div>
    </div>
    @else
    <!-- Desktop View -->
    <div class="d-none d-lg-block">
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 fw-semibold">Mã ĐH</th>
                            <th class="border-0 fw-semibold">Sản phẩm</th>
                            <th class="border-0 fw-semibold">Ngày đặt</th>
                            <th class="border-0 fw-semibold">Tổng tiền</th>
                            <th class="border-0 fw-semibold">Trạng thái</th>
                            <th class="border-0 fw-semibold">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($donHangs as $donHang)
                        <tr class="align-middle">
                            <td>
                                <span class="badge bg-light text-dark fw-semibold">
                                    {{ $donHang->ma_don_hang }}
                                </span>
                            </td>
                            <td>
                                @foreach ($donHang->chiTiet as $item)
                                <div class="d-flex align-items-center {{ !$loop->last ? 'mb-3' : '' }}">
                                    @if($item->sanPham && $item->sanPham->image)
                                    <img src="{{ asset('storage/' . $item->sanPham->image) }}"
                                        alt="{{ $item->sanPham->ten_san_pham }}"
                                        class="rounded me-3"
                                        style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                    <img src="https://placehold.co/50x50/e9ecef/6c757d?text=No+Image"
                                        alt="No Image"
                                        class="rounded me-3"
                                        style="width: 50px; height: 50px; object-fit: cover;">
                                    @endif
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fw-semibold">{{ $item->sanPham->ten_san_pham ?? 'Sản phẩm không tồn tại' }}</h6>
                                        @if ($item->variant)
                                        <div class="mb-1">
                                            @if($item->variant->color)
                                            <span class="badge bg-secondary me-1">{{ $item->variant->color->ten_mau }}</span>
                                            @endif
                                            @if($item->variant->size)
                                            <span class="badge bg-info">{{ $item->variant->size->ten_kich_thuoc }}</span>
                                            @endif
                                        </div>
                                        @endif
                                        <small class="text-muted">Số lượng: {{ $item->so_luong }}</small>
                                    </div>
                                </div>
                                @endforeach
                            </td>
                            <td>
                                <div>
                                    <span class="fw-semibold">{{ $donHang->ngay_dat->format('d/m/Y') }}</span>
                                    <br>
                                    <small class="text-muted">{{ $donHang->ngay_dat->format('H:i') }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold text-primary">{{ $donHang->thanh_toan_formatted }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $donHang->trang_thai_mau }} rounded-pill">
                                    {{ $donHang->trang_thai_text }}
                                </span>
                                @if ($donHang->hoanTra)
                                @switch($donHang->hoanTra->trang_thai)
                                @case('cho_xu_ly')
                                <span class="badge bg-secondary rounded-pill d-block mt-1">Chờ xử lý hoàn trả</span>
                                @break
                                @case('dang_tra')
                                <span class="badge bg-info rounded-pill d-block mt-1">Đang hoàn trả</span>
                                @break
                                @case('da_hoan_tra')
                                <span class="badge bg-success rounded-pill d-block mt-1">Hoàn trả thành công</span>
                                @break
                                @case('tu_choi')
                                <span class="badge bg-danger rounded-pill d-block mt-1">Hoàn trả bị từ chối</span>
                                @break
                                @endswitch
                                @endif
                            </td>
                            <td>
                                <div class="btn-group-vertical btn-group-sm" role="group">
                                    <a href="{{ route('client.donhang.show', $donHang->id) }}"
                                        class="btn btn-outline-info btn-sm mb-1">
                                        <i class="fas fa-eye me-1"></i>
                                        Chi tiết
                                    </a>

                                    @if ($donHang->trang_thai === 'shipping')
                                    <form action="{{ route('client.donhang.nhanhang', $donHang->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-success btn-sm mb-1 w-100"
                                            onclick="return confirm('Xác nhận đã nhận hàng?')">
                                            <i class="fas fa-check me-1"></i>
                                            Đã nhận hàng
                                        </button>
                                    </form>
                                    @endif

                                    @if ($donHang->trang_thai === 'completed' && !$donHang->hoanTra)
                                    <a href="{{ route('donhang.khieunai', $donHang->id) }}"
                                        class="btn btn-warning btn-sm mb-1">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Khiếu nại / Trả hàng
                                    </a>
                                    @endif

                                    @if ($donHang->hoanTra && $donHang->hoanTra->trang_thai === 'tu_choi')
                                    <button class="btn btn-outline-danger btn-sm mb-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalTuChoi{{ $donHang->id }}">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Xem lý do
                                    </button>
                                    @endif

                                    @if ($donHang->trang_thai === 'pending')
                                    <form action="{{ route('donhang.huy', $donHang->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-outline-danger btn-sm mb-1 w-100"
                                            onclick="return confirm('Bạn có chắc muốn hủy đơn này?')">
                                            <i class="fas fa-times me-1"></i>
                                            Hủy đơn
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Mobile View -->
    <div class="d-lg-none">
        @foreach ($donHangs as $donHang)
        <div class="card shadow-sm mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="badge bg-light text-dark fw-semibold">{{ $donHang->ma_don_hang }}</span>
                <span class="badge bg-{{ $donHang->trang_thai_mau }} rounded-pill">
                    {{ $donHang->trang_thai_text }}
                </span>
            </div>
            <div class="card-body">
                <!-- Products -->
                @foreach ($donHang->chiTiet as $item)
                <div class="d-flex align-items-center {{ !$loop->last ? 'mb-3 pb-3 border-bottom' : '' }}">
                    @if($item->sanPham && $item->sanPham->image)
                    <img src="{{ asset('storage/' . $item->sanPham->image) }}"
                        alt="{{ $item->sanPham->ten_san_pham }}"
                        class="rounded me-3"
                        style="width: 60px; height: 60px; object-fit: cover;">
                    @else
                    <img src="https://placehold.co/60x60/e9ecef/6c757d?text=No+Image"
                        alt="No Image"
                        class="rounded me-3"
                        style="width: 60px; height: 60px; object-fit: cover;">
                    @endif
                    <div class="flex-grow-1">
                        <h6 class="mb-1 fw-semibold">{{ $item->sanPham->ten_san_pham ?? 'Sản phẩm không tồn tại' }}</h6>
                        @if ($item->variant)
                        <div class="mb-1">
                            @if($item->variant->color)
                            <span class="badge bg-secondary me-1">{{ $item->variant->color->ten_mau }}</span>
                            @endif
                            @if($item->variant->size)
                            <span class="badge bg-info">{{ $item->variant->size->ten_kich_thuoc }}</span>
                            @endif
                        </div>
                        @endif
                        <small class="text-muted">Số lượng: {{ $item->so_luong }}</small>
                    </div>
                </div>
                @endforeach

                <!-- Order Info -->
                <div class="row mt-3">
                    <div class="col-6">
                        <small class="text-muted">Ngày đặt:</small>
                        <div class="fw-semibold">{{ $donHang->ngay_dat->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="col-6 text-end">
                        <small class="text-muted">Tổng tiền:</small>
                        <div class="fw-bold text-primary">{{ $donHang->thanh_toan_formatted }}</div>
                    </div>
                </div>

                <!-- Return Status -->
                @if ($donHang->hoanTra)
                <div class="mt-2">
                    @switch($donHang->hoanTra->trang_thai)
                    @case('cho_xu_ly')
                    <span class="badge bg-secondary rounded-pill">Chờ xử lý hoàn trả</span>
                    @break
                    @case('dang_tra')
                    <span class="badge bg-info rounded-pill">Đang hoàn trả</span>
                    @break
                    @case('da_hoan_tra')
                    <span class="badge bg-success rounded-pill">Hoàn trả thành công</span>
                    @break
                    @case('tu_choi')
                    <span class="badge bg-danger rounded-pill">Hoàn trả bị từ chối</span>
                    @break
                    @endswitch
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="{{ route('client.donhang.show', $donHang->id) }}"
                        class="btn btn-outline-info btn-sm">
                        <i class="fas fa-eye me-1"></i>
                        Chi tiết
                    </a>

                    @if ($donHang->trang_thai === 'shipping')
                    <form action="{{ route('client.donhang.nhanhang', $donHang->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-success btn-sm"
                            onclick="return confirm('Xác nhận đã nhận hàng?')">
                            <i class="fas fa-check me-1"></i>
                            Đã nhận hàng
                        </button>
                    </form>
                    @endif

                    @if ($donHang->trang_thai === 'completed' && !$donHang->hoanTra)
                    <a href="{{ route('donhang.khieunai', $donHang->id) }}"
                        class="btn btn-warning btn-sm">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Khiếu nại / Trả hàng
                    </a>
                    @endif

                    @if ($donHang->hoanTra && $donHang->hoanTra->trang_thai === 'tu_choi')
                    <button class="btn btn-outline-danger btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTuChoi{{ $donHang->id }}">
                        <i class="fas fa-info-circle me-1"></i>
                        Xem lý do
                    </button>
                    @endif

                    @if ($donHang->trang_thai === 'pending')
                    <form action="{{ route('donhang.huy', $donHang->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm"
                            onclick="return confirm('Bạn có chắc muốn hủy đơn này?')">
                            <i class="fas fa-times me-1"></i>
                            Hủy đơn
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if ($donHangs->isNotEmpty())
    <div class="mt-4 d-flex justify-content-center">
        {{ $donHangs->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
    @endif
</div>

<!-- Modals for Return Rejection Reasons -->
@foreach ($donHangs as $donHang)
@if ($donHang->hoanTra && $donHang->hoanTra->trang_thai === 'tu_choi')
<div class="modal fade" id="modalTuChoi{{ $donHang->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle text-danger me-2"></i>
                    Lý do từ chối hoàn trả
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ $donHang->hoanTra->ly_do_tu_choi ?? 'Không có ghi chú' }}
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>
@endif
@endforeach

@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/vn.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">

<style>
    /* Custom Styles */
    .btn-group-vertical .btn:not(:last-child) {
        border-bottom-left-radius: 0;
        border-bottom-right-radius: 0;
    }

    .btn-group-vertical .btn:not(:first-child) {
        border-top-left-radius: 0;
        border-top-right-radius: 0;
        margin-top: -1px;
    }

    .card {
        border: none;
        border-radius: 12px;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }

    .badge.rounded-pill {
        padding: 0.5em 0.8em;
        font-size: 0.75em;
    }

    @media (max-width: 991.98px) {
        .container-fluid {
            padding-left: 15px;
            padding-right: 15px;
        }
    }

    /* Custom card hover effect */
    .card:hover {
        transform: translateY(-2px);
        transition: all 0.3s ease;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
    }

    /* Status badge animations */
    .badge {
        transition: all 0.3s ease;
    }

    .badge:hover {
        transform: scale(1.05);
    }

    .pagination {
        justify-content: center;
        flex-wrap: wrap;
    }

    .page-item .page-link {
        border-radius: 50px;
        padding: 0.4rem 0.8rem;
        margin: 0 3px;
    }
</style>

<script>
    flatpickr("#filter-thang-nam", {
        locale: "vn",
        dateFormat: "Y-m",
        altInput: true,
        altFormat: "F Y",
        plugins: [
            new monthSelectPlugin({
                shorthand: true,
                dateFormat: "Y-m",
                altFormat: "F Y"
            })
        ]
    });

    // Auto-hide alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                if (alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        });
    });
</script>
@endsection