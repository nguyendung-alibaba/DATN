@if ($donHang->hoanTra)
<div class="card shadow-sm mb-4">
    <div class="card-header bg-light">
        <h5 class="card-title mb-0"><i class="fas fa-undo me-2 text-warning"></i>Thông tin yêu cầu hoàn trả</h5>
    </div>
    <div class="card-body p-4">
        <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between px-0">
                <span>Trạng thái</span>
                <span class="badge bg-{{ $donHang->hoanTra->trang_thai === 'da_hoan_tra' ? 'success' : ($donHang->hoanTra->trang_thai === 'dang_tra' ? 'info' : ($donHang->hoanTra->trang_thai === 'tu_choi' ? 'danger' : 'secondary')) }} rounded-pill">
                    {{ ucfirst(str_replace('_', ' ', $donHang->hoanTra->trang_thai)) }}
                </span>
            </li>
            <li class="list-group-item d-flex justify-content-between px-0">
                <span>Thời gian yêu cầu</span>
                <span class="fw-semibold">{{ \Carbon\Carbon::parse($donHang->hoanTra->ngay_yeu_cau)->format('d/m/Y H:i') }}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between px-0">
                <span>Phương thức hoàn</span>
                <span class="fw-semibold">{{ $donHang->hoanTra->phuong_thuc_hoan }}</span>
            </li>
            @if($donHang->hoanTra->stk_nguoi_nhan)
            <li class="list-group-item d-flex justify-content-between px-0">
                <span>Số tài khoản</span>
                <span class="fw-semibold">{{ $donHang->hoanTra->stk_nguoi_nhan }}</span>
            </li>
            @endif
             @if ($donHang->hoanTra->ten_chu_tai_khoan)
            <li class="list-group-item d-flex justify-content-between px-0">
                <span>Chủ tài khoản</span>
                <span class="fw-semibold">{{ $donHang->hoanTra->ten_chu_tai_khoan }}</span>
            </li>
            @endif
            <li class="list-group-item px-0 pt-3">
                <span class="d-block text-muted">Lý do</span>
                <p class="fw-semibold mb-0">{{ $donHang->hoanTra->ly_do }}</p>
            </li>
            @php
            // Logic xử lý ảnh minh chứng đã được đơn giản hóa
            $hinhAnhMinhChung = is_string($donHang->hoanTra->hinh_anh_minh_chung) ? json_decode($donHang->hoanTra->hinh_anh_minh_chung, true) : $donHang->hoanTra->hinh_anh_minh_chung;
            if (json_last_error() !== JSON_ERROR_NONE && is_string($donHang->hoanTra->hinh_anh_minh_chung)) {
                $hinhAnhMinhChung = [$donHang->hoanTra->hinh_anh_minh_chung]; // Xử lý trường hợp là chuỗi đơn
            }
            @endphp
            @if (!empty($hinhAnhMinhChung) && is_array($hinhAnhMinhChung))
                <li class="list-group-item px-0 pt-3">
                    <span class="d-block text-muted mb-2">Ảnh minh chứng</span>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($hinhAnhMinhChung as $imagePath)
                        @if ($imagePath)
                        <a href="{{ asset('storage/' . $imagePath) }}" data-bs-toggle="tooltip" title="Xem ảnh đầy đủ" target="_blank">
                            <img src="{{ asset('storage/' . $imagePath) }}" alt="Ảnh minh chứng" class="img-thumbnail" style="width: 70px; height: 70px; object-fit: cover;">
                        </a>
                        @endif
                        @endforeach
                    </div>
                </li>
            @endif
        </ul>
    </div>
</div>
@endif

@if ($donHang->ngay_hoan_tien)
<div class="card shadow-sm mb-4">
    <div class="card-header bg-light">
        <h5 class="card-title mb-0"><i class="fas fa-money-bill-wave me-2 text-info"></i>Thông tin hoàn tiền</h5>
    </div>
    <div class="card-body p-4">
        <ul class="list-group list-group-flush">
             @if ($donHang->hoanTra && $donHang->hoanTra->nguoiHoan)
            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                <span class="text-muted">Người hoàn tiền</span>
                <span class="fw-semibold">{{ $donHang->hoanTra->nguoiHoan->name }}</span>
            </li>
            @endif
            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                <span class="text-muted">Thời gian</span>
                 <span class="fw-semibold">{{ \Carbon\Carbon::parse($donHang->ngay_hoan_tien)->format('d/m/Y H:i') }}</span>
            </li>
        </ul>
        @if ($donHang->hoanTra && $donHang->hoanTra->hinh_anh_bill)
        <div class="mt-3">
             <span class="d-block text-muted mb-2">Ảnh biên lai</span>
             <a href="{{ asset('storage/' . $donHang->hoanTra->hinh_anh_bill) }}" target="_blank">
                <img src="{{ asset('storage/' . $donHang->hoanTra->hinh_anh_bill) }}" alt="Ảnh bill" class="img-fluid rounded border">
            </a>
        </div>
        @endif
    </div>
</div>
@endif

@if ($donHang->hoanTra && $donHang->hoanTra->isRejected())
<div class="card shadow-sm mb-4 border-danger">
    <div class="card-body p-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-times-circle fs-2 text-danger me-3"></i>
            <div>
                <h5 class="card-title mb-1 text-danger">Yêu cầu bị từ chối</h5>
                <p class="mb-1"><strong>Lý do:</strong> {{ $donHang->hoanTra->ly_do_tu_choi }}</p>
                <small class="text-muted">Xử lý lúc: {{ \Carbon\Carbon::parse($donHang->hoanTra->updated_at)->format('d/m/Y H:i') }}</small>
            </div>
        </div>
    </div>
</div>
@endif