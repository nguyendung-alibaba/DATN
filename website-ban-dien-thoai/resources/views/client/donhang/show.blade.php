@extends('client.layouts.app')

@section('title', 'Chi tiết đơn hàng')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col">
            <div class="d-flex align-items-center mb-3">
                <div>
                    <h2 class="mb-1 fw-bold text-dark">
                        <i class="fas fa-file-invoice me-2 text-primary"></i>
                        Chi tiết đơn hàng
                    </h2>
                    <p class="text-muted mb-0">Mã đơn hàng: <span class="fw-bold text-primary">#{{ $donHang->ma_don_hang }}</span></p>
                </div>
            </div>
        </div>
    </div>

    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Thông tin đơn hàng
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <i class="fas fa-flag text-primary me-3 fs-5"></i>
                                <div>
                                    <small class="text-muted d-block">Trạng thái</small>
                                    <span class="badge bg-{{ 
                                        $donHang->trang_thai == 'pending' ? 'secondary' :
                                        ($donHang->trang_thai == 'confirmed' ? 'primary' :
                                        ($donHang->trang_thai == 'shipping' ? 'info' :
                                        ($donHang->trang_thai == 'completed' ? 'success' :
                                        ($donHang->trang_thai == 'cancelled' ? 'danger' : 'warning')))) 
                                    }} rounded-pill px-3 py-2">
                                        {{ ucfirst(__($donHang->trang_thai)) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <i class="fas fa-calendar-alt text-primary me-3 fs-5"></i>
                                <div>
                                    <small class="text-muted d-block">Ngày đặt</small>
                                    <span class="fw-semibold">{{ \Carbon\Carbon::parse($donHang->ngay_dat)->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <i class="fas fa-credit-card text-primary me-3 fs-5"></i>
                                <div>
                                    <small class="text-muted d-block">Phương thức thanh toán</small>
                                    <span class="fw-semibold">{{ $donHang->phuong_thuc_thanh_toan_text }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start p-3 bg-light rounded">
                                <i class="fas fa-map-marker-alt text-primary me-3 fs-5 mt-1"></i>
                                <div>
                                    <small class="text-muted d-block">Địa chỉ giao hàng</small>
                                    <span class="fw-semibold">{{ $donHang->dia_chi }}</span>
                                </div>
                            </div>
                        </div>
                        @if($donHang->ghi_chu)
                        <div class="col-12">
                            <div class="d-flex align-items-start p-3 bg-light rounded">
                                <i class="fas fa-sticky-note text-primary me-3 fs-5 mt-1"></i>
                                <div>
                                    <small class="text-muted d-block">Ghi chú</small>
                                    <span class="fw-semibold">{{ $donHang->ghi_chu }}</span>
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($donHang->trang_thai == 'completed')
                        @foreach($donHang->chiTiet as $item)
                        <div class="border p-3 mt-3">
                            <h5 style="color: rgb(13 110 253);">{{ $item->sanpham->ten_san_pham }}</h5>
                            <form action="{{ route('reviews.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item->sanpham->product_id }}">
                                <input type="hidden" name="order_id" value="{{ $donHang->id }}">

                                <label>Chọn số sao:</label>
                                <select name="rating" class="form-control mb-2">
                                    <option value="5">⭐⭐⭐⭐⭐</option>
                                    <option value="4">⭐⭐⭐⭐</option>
                                    <option value="3">⭐⭐⭐</option>
                                    <option value="2">⭐⭐</option>
                                    <option value="1">⭐</option>
                                </select>

                                <textarea name="comment" class="form-control mb-2" placeholder="Nhập bình luận..."></textarea>

                                <label>Ảnh thực tế (tùy chọn):</label>
                                <input type="file" name="images[]" class="form-control mb-2" multiple>

                                <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
                            </form>
                        </div>
                        @endforeach
                        @endif
                    </div>
                </div>
            </div>

            @if ($donHang->hoanTra)
            <div class="card shadow-sm mb-4 border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-undo me-2"></i>
                        Thông tin hoàn trả
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <small class="text-muted d-block">Thời gian gửi yêu cầu</small>
                                <span class="fw-semibold">{{ \Carbon\Carbon::parse($donHang->hoanTra->ngay_yeu_cau)->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <small class="text-muted d-block">Trạng thái hoàn trả</small>
                                <span class="badge bg-{{ $donHang->hoanTra->trang_thai === 'da_hoan_tra' ? 'success' : ($donHang->hoanTra->trang_thai === 'dang_tra' ? 'info' : ($donHang->hoanTra->trang_thai === 'tu_choi' ? 'danger' : 'secondary')) }} rounded-pill">
                                    {{ ucfirst(str_replace('_', ' ', $donHang->hoanTra->trang_thai)) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <small class="text-muted d-block">Phương thức hoàn</small>
                                <span class="fw-semibold">{{ $donHang->hoanTra->phuong_thuc_hoan }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <small class="text-muted d-block">Số tài khoản</small>
                                <span class="fw-semibold">{{ $donHang->hoanTra->stk_nguoi_nhan }}</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-0">
                                <small class="text-muted d-block">Lý do hoàn trả</small>
                                <span class="fw-semibold">{{ $donHang->hoanTra->ly_do }}</span>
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
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if ($donHang->ngay_hoan_tien)
            <div class="card shadow-sm mb-4 border-info">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-money-bill-wave me-2"></i>
                        Thông tin hoàn tiền
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Phương thức hoàn tiền</small>
                            <span class="fw-semibold">{{ $donHang->hoanTra->phuong_thuc_hoan }}</span>
                        </div>
                        @if ($donHang->hoanTra && $donHang->hoanTra->nguoiHoan)
                        <div class="col-md-4">
                            <small class="text-muted d-block">Người hoàn tiền</small>
                            <span class="fw-semibold">
                                {{ $donHang->hoanTra->nguoiHoan->name }}
                                ({{ $donHang->hoanTra->nguoiHoan->email }})
                            </span>
                        </div>
                        @endif

                        @if ($donHang->hoanTra->stk_nguoi_nhan) {{-- Kiểm tra hoanTra trước khi truy cập stk_nguoi_nhan --}}
                        <div class="col-md-4">
                            <small class="text-muted d-block">Số tài khoản nhận</small>
                            <span class="fw-semibold">{{ $donHang->hoanTra->stk_nguoi_nhan }}</span>
                        </div>
                        @endif

                        {{-- Nếu có tên chủ tài khoản, hiển thị nó --}}
                        @if ($donHang->hoanTra->ten_chu_tai_khoan)
                        <div class="col-md-4">
                            <small class="text-muted d-block">Tên chủ tài khoản</small>
                            <span class="fw-semibold">{{ $donHang->hoanTra->ten_chu_tai_khoan }}</span>
                        </div>
                        @endif

                        <div class="col-md-4">
                            <small class="text-muted d-block">Thời gian hoàn tiền</small>
                            {{-- Đảm bảo $donHang->ngay_hoan_tien có giá trị và là đối tượng Carbon --}}
                            <span class="fw-semibold">
                                @if($donHang->ngay_hoan_tien)
                                {{ \Carbon\Carbon::parse($donHang->ngay_hoan_tien)->format('d/m/Y H:i') }}
                                @else
                                Chưa cập nhật
                                @endif
                            </span>
                        </div>

                        ---

                        {{-- THÊM PHẦN NÀY ĐỂ HIỂN THỊ ẢNH BILL --}}
                        @if ($donHang->hoanTra && $donHang->hoanTra->hinh_anh_bill)
                        <div class="col-12 mt-3">
                            <small class="text-muted d-block">Ảnh bill (biên lai) hoàn tiền</small>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <a href="{{ asset('storage/' . $donHang->hoanTra->hinh_anh_bill) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $donHang->hoanTra->hinh_anh_bill) }}"
                                        alt="Ảnh bill hoàn tiền"
                                        class="img-thumbnail"
                                        style="max-width: 150px; height: auto;">
                                </a>
                            </div>
                        </div>
                        @else
                        {{-- Tùy chọn: Hiển thị thông báo nếu không có ảnh bill --}}
                        {{-- <div class="col-12 mt-3">
                <small class="text-muted d-block">Ảnh bill (biên lai) hoàn tiền</small>
                <span class="fw-semibold text-muted">Không có ảnh bill</span>
            </div> --}}
                        @endif
                        {{-- KẾT THÚC PHẦN THÊM --}}

                    </div>
                </div>
            </div>
            @endif

            @if ($donHang->hoanTra && $donHang->hoanTra->isRejected())
            <div class="card shadow-sm mb-4 border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-times-circle me-2"></i>
                        Yêu cầu hoàn trả bị từ chối
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Thời gian xử lý</small>
                            <span class="fw-semibold">{{ \Carbon\Carbon::parse($donHang->hoanTra->updated_at)->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Lý do từ chối</small>
                            <span class="fw-semibold text-danger">{{ $donHang->hoanTra->ly_do_tu_choi }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Danh sách sản phẩm
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive d-none d-lg-block">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 fw-semibold">Sản phẩm</th>
                                    <th class="border-0 fw-semibold">Biến thể</th>
                                    <th class="border-0 fw-semibold text-center">Số lượng</th>
                                    <th class="border-0 fw-semibold text-end">Đơn giá</th>
                                    <th class="border-0 fw-semibold text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($donHang->chiTiet as $ct)
                                <tr>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            @if ($ct->sanPham && $ct->sanPham->image)
                                            <img src="{{ asset('storage/' . $ct->sanPham->image) }}"
                                                alt="{{ $ct->sanPham->ten_san_pham }}"
                                                class="me-3 rounded"
                                                style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                            <img src="https://placehold.co/60x60/e9ecef/6c757d?text=No+Image"
                                                alt="No Image"
                                                class="me-3 rounded"
                                                style="width: 60px; height: 60px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <h6 class="mb-0 fw-semibold">{{ $ct->sanPham->ten_san_pham ?? 'Sản phẩm không tồn tại' }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        @if ($ct->variant)
                                        <div class="d-flex flex-column gap-1">
                                            <span class="badge bg-secondary">{{ $ct->variant->color->name ?? 'Không xác định' }}</span>
                                            <span class="badge bg-info">{{ $ct->variant->size->name ?? 'Không xác định' }}</span>
                                        </div>
                                        @else
                                        <em class="text-muted">Không có biến thể</em>
                                        @endif
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="badge bg-light text-dark fs-6">{{ $ct->so_luong }}</span>
                                    </td>
                                    <td class="py-3 text-end fw-semibold">{{ number_format($ct->don_gia) }}đ</td>
                                    <td class="py-3 text-end fw-bold text-primary">{{ number_format($ct->thanh_tien) }}đ</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-lg-none">
                        @foreach ($donHang->chiTiet as $ct)
                        <div class="p-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div class="d-flex">
                                @if ($ct->sanPham && $ct->sanPham->image)
                                <img src="{{ asset('storage/' . $ct->sanPham->image) }}"
                                    alt="{{ $ct->sanPham->ten_san_pham }}"
                                    class="me-3 rounded"
                                    style="width: 80px; height: 80px; object-fit: cover;">
                                @else
                                <img src="https://placehold.co/80x80/e9ecef/6c757d?text=No+Image"
                                    alt="No Image"
                                    class="me-3 rounded"
                                    style="width: 80px; height: 80px; object-fit: cover;">
                                @endif
                                <div class="flex-grow-1">
                                    <h6 class="mb-2 fw-semibold">{{ $ct->sanPham->ten_san_pham ?? 'Sản phẩm không tồn tại' }}</h6>

                                    @if ($ct->variant)
                                    <div class="mb-2">
                                        <span class="badge bg-secondary me-1">{{ $ct->variant->color->name ?? 'Không xác định' }}</span>
                                        <span class="badge bg-info">{{ $ct->variant->size->name ?? 'Không xác định' }}</span>
                                    </div>
                                    @endif

                                    <div class="row g-2 text-sm">
                                        <div class="col-4">
                                            <small class="text-muted d-block">Số lượng</small>
                                            <span class="fw-semibold">{{ $ct->so_luong }}</span>
                                        </div>
                                        <div class="col-4">
                                            <small class="text-muted d-block">Đơn giá</small>
                                            <span class="fw-semibold">{{ number_format($ct->don_gia) }}đ</span>
                                        </div>
                                        <div class="col-4">
                                            <small class="text-muted d-block">Thành tiền</small>
                                            <span class="fw-bold text-primary">{{ number_format($ct->thanh_tien) }}đ</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-4 border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calculator me-2"></i>
                        Tổng kết đơn hàng
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <span class="text-muted">Tổng cộng:</span>
                        <h4 class="mb-0 fw-bold text-primary">{{ $donHang->thanh_toan_formatted }}</h4>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-cogs me-2"></i>
                        Thao tác
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if ($donHang->trang_thai === 'shipping')
                        <form action="{{ route('client.donhang.hoanThanh', $donHang->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success btn-lg w-100"
                                onclick="return confirm('Xác nhận bạn đã nhận được hàng?')">
                                <i class="fas fa-check-circle me-2"></i>
                                Tôi đã nhận được hàng
                            </button>
                        </form>
                        @endif

                        @if ($donHang->trang_thai === 'completed' && !$donHang->hoanTra)
                        <a href="{{ route('donhang.khieunai', $donHang->id) }}" class="btn btn-warning btn-lg">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Khiếu nại / Trả hàng
                        </a>
                        @endif

                        @if (in_array($donHang->trang_thai, ['pending', 'confirmed']))
                        <form action="{{ route('donhang.huy', $donHang->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-lg w-100"
                                onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">
                                <i class="fas fa-times-circle me-2"></i>
                                Hủy đơn hàng
                            </button>
                        </form>
                        @endif

                        <a href="{{ route('client.donhang.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-list me-2"></i>
                            Xem tất cả đơn hàng
                        </a>
                        <a href="{{ route('client.donhang.index') }}" class="btn btn-outline-secondary btn-lg mt-3">
                            <i class="fas fa-arrow-left me-2"></i>
                            Quay lại
                        </a>
                    </div>
                </div>
            </div>

            @if(in_array($donHang->trang_thai, ['pending', 'confirmed', 'shipping', 'completed']))
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-info text-white">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-truck me-2"></i>
                        Tiến trình đơn hàng
                    </h6>
                </div>
                <div class="card-body">
                    <div class="progress-steps">
                        <div class="step {{ in_array($donHang->trang_thai, ['pending', 'confirmed', 'shipping', 'completed']) ? 'completed' : '' }}">
                            <div class="step-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div class="step-content">
                                <h6>Đặt hàng</h6>
                                <small class="text-muted">Đơn hàng được tạo</small>
                            </div>
                        </div>
                        <div class="step {{ in_array($donHang->trang_thai, ['confirmed', 'shipping', 'completed']) ? 'completed' : '' }}">
                            <div class="step-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="step-content">
                                <h6>Xác nhận</h6>
                                <small class="text-muted">Đơn hàng được xác nhận</small>
                            </div>
                        </div>
                        <div class="step {{ in_array($donHang->trang_thai, ['shipping', 'completed']) ? 'completed' : '' }}">
                            <div class="step-icon">
                                <i class="fas fa-shipping-fast"></i>
                            </div>
                            <div class="step-content">
                                <h6>Đang giao</h6>
                                <small class="text-muted">Hàng đang trên đường</small>
                            </div>
                        </div>
                        <div class="step {{ $donHang->trang_thai === 'completed' ? 'completed' : '' }}">
                            <div class="step-icon">
                                <i class="fas fa-flag-checkered"></i>
                            </div>
                            <div class="step-content">
                                <h6>Hoàn thành</h6>
                                <small class="text-muted">Đã giao hàng</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* Custom Styles */
    .card {
        border: none;
        border-radius: 12px;
    }

    .card:hover {
        transform: translateY(-2px);
        transition: all 0.3s ease;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
    }

    .badge.rounded-pill {
        padding: 0.5em 0.8em;
        font-size: 0.8em;
    }

    .progress-steps {
        position: relative;
    }

    .step {
        display: flex;
        align-items: flex-start;
        margin-bottom: 20px;
        position: relative;
    }

    .step:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 20px;
        top: 40px;
        height: 30px;
        width: 2px;
        background: #dee2e6;
    }

    .step.completed:not(:last-child)::after {
        background: #28a745;
    }

    .step-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #dee2e6;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        flex-shrink: 0;
        color: #6c757d;
        position: relative;
        z-index: 1;
    }

    .step.completed .step-icon {
        background: #28a745;
        color: white;
    }

    .step-content h6 {
        margin-bottom: 2px;
        font-size: 0.9rem;
    }

    .step-content small {
        font-size: 0.8rem;
    }

    @media (max-width: 991.98px) {
        .container-fluid {
            padding-left: 15px;
            padding-right: 15px;
        }
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .card {
        animation: fadeInUp 0.5s ease-out;
    }

    /* Table hover effects */
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }
</style>

@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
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