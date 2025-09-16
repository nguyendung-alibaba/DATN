@extends('admin.layouts.admin')

@section('title', 'Danh sách đơn hàng')

@section('content')
<h3>Danh sách đơn hàng</h3>

{{-- BỘ LỌC ĐƠN HÀNG --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">
            <i class="bi bi-funnel"></i> Bộ lọc đơn hàng
        </span>
    </div>

    <div class="card-body bg-light">
        <form method="GET" action="{{ route('don-hang.index') }}" class="row g-3 align-items-end">

            {{-- Mã đơn --}}
            <div class="col-md-4">
                <label class="form-label fw-semibold">Mã đơn hàng</label>
                <input type="text" name="ma_don" class="form-control shadow-sm"
                       placeholder="Nhập mã đơn hàng..."
                       value="{{ request('ma_don') }}">
            </div>

            {{-- Tháng/Năm --}}
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tháng/Năm</label>
                <input type="text" name="thang_nam" id="filter-thang-nam"
                       class="form-control shadow-sm"
                       placeholder="Chọn tháng..."
                       value="{{ request('thang_nam') }}">
            </div>

            {{-- Nút lọc + Đặt lại --}}
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-success flex-fill shadow-sm">
                    <i class="bi bi-search"></i> Lọc
                </button>
                <a href="{{ route('don-hang.index') }}" class="btn btn-outline-success flex-fill shadow-sm">
                    <i class="bi bi-arrow-repeat"></i> Đặt lại
                </a>
            </div>
        </form>

        {{-- Trạng thái --}}
        <div class="mt-4">
            <div class="btn-group w-100" role="group">
                @php $filter = request('loc'); @endphp
                <a href="{{ route('don-hang.index') }}"
                   class="btn btn-sm {{ !$filter ? 'btn-primary' : 'btn-outline-primary' }}">Tất cả</a>
                <a href="{{ route('don-hang.index', ['loc' => 'cho_xu_ly']) }}"
                   class="btn btn-sm {{ $filter === 'cho_xu_ly' ? 'btn-primary' : 'btn-outline-primary' }}">Chờ xử lý</a>
                <a href="{{ route('don-hang.index', ['loc' => 'dang_giao']) }}"
                   class="btn btn-sm {{ $filter === 'dang_giao' ? 'btn-primary' : 'btn-outline-primary' }}">Đang giao</a>
                <a href="{{ route('don-hang.index', ['loc' => 'hoan_thanh']) }}"
                   class="btn btn-sm {{ $filter === 'hoan_thanh' ? 'btn-primary' : 'btn-outline-primary' }}">Hoàn thành</a>
                <a href="{{ route('don-hang.index', ['loc' => 'huy']) }}"
                   class="btn btn-sm {{ $filter === 'huy' ? 'btn-primary' : 'btn-outline-primary' }}">Đã hủy / Thất bại</a>
                <a href="{{ route('don-hang.index', ['loc' => 'hoan_tra']) }}"
                   class="btn btn-sm {{ $filter === 'hoan_tra' ? 'btn-warning text-dark' : 'btn-outline-warning' }}">Hoàn trả</a>
                <a href="{{ route('don-hang.index', ['loc' => 'da_hoan']) }}"
                   class="btn btn-sm {{ $filter === 'da_hoan' ? 'btn-success' : 'btn-outline-success' }}">Đã hoàn tiền</a>
            </div>
        </div>
    </div>
</div>


{{-- DANH SÁCH ĐƠN HÀNG --}}
<table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th>Mã ĐH</th>
            <th>Người nhận</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Ngày đặt</th>
            <th width="350">Thao tác</th>
        </tr>
    </thead>
    <tbody id="orders-table-body"> @foreach ($donHangs as $donHang)
        <tr data-donhang-id="{{ $donHang->id }}">
            <td>{{ $donHang->ma_don_hang }}</td>
            <td>{{ $donHang->ten_nguoi_nhan }}</td>
            <td>{{ $donHang->thanh_toan_formatted }}</td>
            <td class="trang-thai-cell"> {{-- Sử dụng Blade Component để hiển thị trạng thái --}}
                @include('components.donhang-status', [
                'status' => $donHang->trang_thai,
                'hoanTra' => $donHang->hoanTra, // Truyền đối tượng hoanTra nếu có
                'soLanGiaoThatBai' => $donHang->so_lan_giao_that_bai // Truyền số lần giao thất bại
                ])
            </td>
            <td>{{ $donHang->ngay_dat->format('d/m/Y H:i') }}</td>
            <td class="thao-tac-cell"> {{-- Sử dụng Blade Component để hiển thị các nút thao tác --}}
                @include('components.donhang-actions', ['donHang' => $donHang])
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@if ($donHangs->isNotEmpty())
<div class="mt-4 d-flex justify-content-center">
    {{ $donHangs->withQueryString()->links('pagination::bootstrap-5') }}
</div>
@endif
@endsection

{{-- MODALS --}}
@section('modals')
{{-- Modal từ chối hoàn tiền (riêng lẻ cho từng đơn hàng) --}}
@foreach ($donHangs as $donHang)
@if ($donHang->hoanTra && $donHang->hoanTra->trang_thai === 'cho_xu_ly' && !$donHang->hoanTra->ly_do_tu_choi)
<div class="modal fade" id="modalTuChoi_{{ $donHang->id }}" tabindex="-1" aria-labelledby="modalTuChoiLabel_{{ $donHang->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.hoantra.tuChoi', $donHang->id) }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTuChoiLabel_{{ $donHang->id }}">Từ chối hoàn tiền đơn #{{ $donHang->ma_don_hang }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <textarea name="ly_do_tu_choi" class="form-control" rows="4" required placeholder="Nhập lý do từ chối..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Xác nhận từ chối</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@endforeach

{{-- Modal hoàn tiền (chung) --}}
<div class="modal fade" id="modalHoanTien" tabindex="-1" aria-labelledby="modalHoanTienLabel" aria-hidden="true">
    <div class="modal-dialog">
        {{-- Action của form này sẽ được cập nhật bằng JavaScript khi modal mở --}}
        <form method="POST" action="" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="don_hang_id" id="inputDonHangId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalHoanTienLabel">Xác nhận hoàn tiền đơn <span id="donHangMaText"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Người hoàn tiền</label>
                        <select name="nguoi_hoan_id" class="form-select" required>
                            @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3" id="thoiDiemHoanContainer" style="display: none;">
                        <label>Thời điểm hoàn tiền</label>
                        <input type="datetime-local" name="thoi_gian_hoan" class="form-control">
                    </div>
                    <div class="mb-3" id="billImageContainer" style="display: none;">
                        <label for="billImage" class="form-label">Ảnh bill (biên lai) hoàn tiền</label>
                        <input type="file" class="form-control" id="billImage" name="hinh_anh_bill">
                        <div class="form-text">Tải lên ảnh xác nhận giao dịch (PNG, JPG, JPEG, GIF, SVG, tối đa 2MB).</div>
                    </div>
                    {{-- Các trường địa chỉ sẽ được điều khiển bằng JS --}}

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Xác nhận hoàn tiền</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

<script src="https://js.pusher.com/7.0/pusher.min.js"></script>
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modalHoanTien = document.getElementById('modalHoanTien');
        const formHoanTien = modalHoanTien.querySelector('form');

        // Khởi tạo Flatpickr cho bộ lọc tháng/năm
        flatpickr("#filter-thang-nam", {
            dateFormat: "m-Y",
            plugins: [
                new monthSelectPlugin({
                    shorthand: true,
                    dateFormat: "m-Y",
                    altFormat: "F Y",
                    theme: "light"
                })
            ]
        });

        // Event delegation cho nút "Hoàn tiền" (btn-mo-modal-hoan-tien)
        document.addEventListener('click', function(event) {
            // Kiểm tra xem phần tử được click có class 'btn-mo-modal-hoan-tien' hay không
            if (event.target.classList.contains('btn-mo-modal-hoan-tien')) {
                const button = event.target;
                const id = button.getAttribute('data-id');
                const ma = button.getAttribute('data-ma');
                const phuongthuc = button.getAttribute('data-phuongthuc').toLowerCase();

                // Cập nhật action của form hoàn tiền
                formHoanTien.action = `/admin/hoan-tra/hoan-tien/${id}`; // Đảm bảo route này tồn tại!
                modalHoanTien.querySelector('#inputDonHangId').value = id;
                modalHoanTien.querySelector('#donHangMaText').innerText = "#" + ma;

                const thoiDiemHoanContainer = modalHoanTien.querySelector('#thoiDiemHoanContainer');
                const thoiDiemHoanInput = thoiDiemHoanContainer.querySelector('input');

                const billImageContainer = modalHoanTien.querySelector('#billImageContainer');
                const billImageInput = billImageContainer.querySelector('input');

                // Hiển thị/ẩn "Thời điểm hoàn tiền"

                // Hiển thị/ẩn "Ảnh bill"
                if (['momo', 'bank', 'vietcombank', 'zalopay'].includes(phuongthuc)) {
                    billImageContainer.style.display = 'block';
                    billImageInput.required = true;
                } else {
                    billImageContainer.style.display = 'none';
                    billImageInput.required = false;
                    billImageInput.value = '';
                }

                // Hiển thị/ẩn các trường địa chỉ
                // Kích hoạt modal
                const bsModal = new bootstrap.Modal(modalHoanTien);
                bsModal.show();
            }
        });
    });
</script>
@endsection