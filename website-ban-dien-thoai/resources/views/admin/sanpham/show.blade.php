@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="fas fa-box text-primary me-2"></i>
                Chi tiết sản phẩm
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('sanpham.index') }}">Sản phẩm</a></li>
                    <li class="breadcrumb-item active">{{ $sanpham->ten_san_pham }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('sanpham.edit', $sanpham->product_id) }}" class="btn btn-warning btn-sm me-2">
                <i class="fas fa-edit me-1"></i>Chỉnh sửa
            </a>
            <a href="{{ route('sanpham.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Quay lại
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    @if($sanpham->image)
                        <div class="text-center">
                            <img src="{{ asset('storage/' . $sanpham->image) }}"
                                 class="img-fluid rounded-3 shadow-sm product-image"
                                 style="max-height: 400px; object-fit: cover; width: 100%;"
                                 alt="{{ $sanpham->ten_san_pham }}">
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-image text-muted" style="font-size: 4rem;"></i>
                            <p class="text-muted mt-3">Chưa có hình ảnh</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-gradient-primary text-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Thông tin sản phẩm
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <label class="form-label text-muted small fw-bold">ID SẢN PHẨM</label>
                                <div class="fw-semibold">#{{ $sanpham->product_id }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <label class="form-label text-muted small fw-bold">TÊN SẢN PHẨM</label>
                                <div class="fw-semibold text-primary">{{ $sanpham->ten_san_pham }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <label class="form-label text-muted small fw-bold">DANH MỤC</label>
                                <div>
                                    <span class="badge bg-light text-dark border">
                                        <i class="fas fa-tag me-1"></i>
                                        {{ $sanpham->danhMuc->ten_danh_muc ?? 'Chưa phân loại' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <label class="form-label text-muted small fw-bold">THƯƠNG HIỆU</label>
                                <div>
                                    <span class="badge bg-light text-dark border">
                                        <i class="fas fa-award me-1"></i>
                                        {{ $sanpham->thuongHieu->ten_thuong_hieu ?? 'Chưa có' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <label class="form-label text-muted small fw-bold">GIÁ GỐC</label>
                                <div class="h5 text-muted text-decoration-line-through">
                                    {{ number_format($sanpham->gia_goc) }}₫
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <label class="form-label text-muted small fw-bold">GIÁ BÁN</label>
                                <div class="h4 text-danger fw-bold">
                                    {{ number_format($sanpham->gia_ban) }}₫
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <label class="form-label text-muted small fw-bold">TỒN KHO</label>
                                <div>
                                    <span class="badge {{ $sanpham->so_luong_ton > 10 ? 'bg-success' : ($sanpham->so_luong_ton > 0 ? 'bg-warning' : 'bg-danger') }}">
                                        <i class="fas fa-boxes me-1"></i>
                                        {{ $sanpham->so_luong_ton }} sản phẩm
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <label class="form-label text-muted small fw-bold">TRẠNG THÁI</label>
                                <div>
                                    <span class="badge {{ $sanpham->trang_thai ? 'bg-success' : 'bg-secondary' }}">
                                        <i class="fas {{ $sanpham->trang_thai ? 'fa-eye' : 'fa-eye-slash' }} me-1"></i>
                                        {{ $sanpham->trang_thai ? 'Hiển thị' : 'Ẩn' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="info-item">
                                <label class="form-label text-muted small fw-bold">TÍNH NĂNG</label>
                                <div class="d-flex gap-2 flex-wrap">
                                    <span class="badge {{ $sanpham->is_featured ? 'bg-success' : 'bg-light text-dark' }}">
                                        <i class="fas fa-star me-1"></i>
                                        {{ $sanpham->is_featured ? 'Nổi bật' : 'Không nổi bật' }}
                                    </span>
                                    <span class="badge {{ $sanpham->is_bestseller ? 'bg-warning text-dark' : 'bg-light text-dark' }}">
                                        <i class="fas fa-fire me-1"></i>
                                        {{ $sanpham->is_bestseller ? 'Bán chạy' : 'Không bán chạy' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($sanpham->mo_ta_ngan || $sanpham->mo_ta_chi_tiet)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-info text-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-align-left me-2"></i>
                        Mô tả sản phẩm
                    </h5>
                </div>
                <div class="card-body p-4">
                    @if($sanpham->mo_ta_ngan)
                    <div class="mb-4">
                        <h6 class="text-muted small fw-bold mb-2">MÔ TẢ NGẮN</h6>
                        <div class="border-start border-primary border-3 ps-3">
                            <p class="mb-0">{{ $sanpham->mo_ta_ngan }}</p>
                        </div>
                    </div>
                    @endif

                    @if($sanpham->mo_ta_chi_tiet)
                    <div>
                        <h6 class="text-muted small fw-bold mb-2">MÔ TẢ CHI TIẾT</h6>
                        <div class="border-start border-info border-3 ps-3">
                            <p class="mb-0">{{ $sanpham->mo_ta_chi_tiet }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-success text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-palette me-2"></i>
                        Biến thể sản phẩm
                    </h5>
                    @if($sanpham->variants && count($sanpham->variants))
                    <span class="badge bg-light text-dark">
                        {{ count($sanpham->variants) }} biến thể
                    </span>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if($sanpham->variants && count($sanpham->variants))
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 text-muted fw-bold small text-center">
                                        <i class="fas fa-image me-1"></i>HÌNH ẢNH
                                    </th>
                                    <th class="border-0 text-muted fw-bold small">
                                        <i class="fas fa-palette me-1"></i>MÀU SẮC
                                    </th>
                                    <th class="border-0 text-muted fw-bold small">
                                        <i class="fas fa-ruler me-1"></i>KÍCH CỠ
                                    </th>
                                    <th class="border-0 text-muted fw-bold small">
                                        <i class="fas fa-tag me-1"></i>GIÁ
                                    </th>
                                    <th class="border-0 text-muted fw-bold small">
                                        <i class="fas fa-boxes me-1"></i>SỐ LƯỢNG
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sanpham->variants as $variant)
                                <tr>
                                    <td class="align-middle text-center">
                                        {{-- SỬA LỖI Ở ĐÂY: Đổi $variant->image thành $variant->thumbnail --}}
                                        @if($variant->thumbnail)
                                            <img src="{{ asset('storage/' . $variant->thumbnail) }}" class="variant-thumbnail" alt="Ảnh biến thể">
                                        @else
                                            <div class="variant-thumbnail-placeholder">
                                                <i class="fas fa-camera text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge bg-light text-dark border">
                                            {{ $variant->color->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge bg-light text-dark border">
                                            {{ $variant->size->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <span class="fw-bold text-primary">
                                            {{ number_format($variant->price) }}₫
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge {{ $variant->quantity > 10 ? 'bg-success' : ($variant->quantity > 0 ? 'bg-warning' : 'bg-danger') }}">
                                            {{ $variant->quantity }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-palette text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3 mb-0">Chưa có biến thể nào cho sản phẩm này</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-warning text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-comments me-2"></i>
                        Bình luận & Đánh giá
                    </h5>
                    {{-- Giả sử bạn có quan hệ 'comments' trong model SanPham --}}
                    @if(isset($sanpham->comments) && count($sanpham->comments))
                    <span class="badge bg-light text-dark">
                        {{ count($sanpham->comments) }} bình luận
                    </span>
                    @else
                    <span class="badge bg-light text-dark">0 bình luận</span>
                    @endif
                </div>
                <div class="card-body p-4">
                    {{-- Statistics Row --}}
                    <div class="row mb-4">
                        {{-- (Các cột thống kê giữ nguyên) --}}
                    </div>

                    {{-- Star Rating Distribution --}}
                    <div class="mb-4">
                        {{-- (Phần phân bố đánh giá giữ nguyên) --}}
                    </div>

                    {{-- Comments List --}}
                    <div class="comments-section">
                        {{-- (Phần sắp xếp bình luận giữ nguyên) --}}

                        @forelse($sanpham->comments ?? [] as $comment)
                            {{-- (Code hiển thị từng comment giữ nguyên) --}}
                        @empty
                            {{-- Empty State --}}
                            <div class="text-center py-5">
                                <i class="fas fa-comments text-muted" style="font-size: 4rem;"></i>
                                <h5 class="text-muted mt-3">Chưa có bình luận nào</h5>
                                <p class="text-muted mb-0">Sản phẩm này chưa có bình luận hoặc đánh giá từ khách hàng</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* (Toàn bộ CSS giữ nguyên) */
.bg-gradient-primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
}

.bg-gradient-info {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
}

.bg-gradient-success {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
}

.card {
    transition: all 0.3s ease;
    border-radius: 12px;
}

.card:hover {
    transform: translateY(-2px);
}

.product-image {
    transition: transform 0.3s ease;
    border-radius: 12px;
}

.product-image:hover {
    transform: scale(1.05);
}

.info-item {
    padding: 0.5rem;
    border-radius: 8px;
    transition: background-color 0.2s ease;
}

.info-item:hover {
    background-color: #f8f9fa;
}

.badge {
    font-size: 0.85em;
    padding: 0.5em 0.8em;
    border-radius: 6px;
}

.table th {
    font-size: 0.85rem;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    vertical-align: middle;
}

.table td {
    vertical-align: middle;
}

.breadcrumb-item + .breadcrumb-item::before {
    color: #6c757d;
}

.shadow-sm {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
}

/* Styles for Variant Image */
.variant-thumbnail {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #dee2e6;
    padding: 2px;
}

.variant-thumbnail-placeholder {
    width: 50px;
    height: 50px;
    border-radius: 8px;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}
</style>
@endsection