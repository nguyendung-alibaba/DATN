@extends('admin.layouts.admin')

@section('title', 'Danh sách đơn hàng')

@section('content')
<h3>Danh sách đơn hàng</h3>

{{-- FORM LỌC --}}
<form method="GET" class="row mb-4 g-2 align-items-end">
    <div class="col-md-4">
        <input type="text" name="ma_don" class="form-control" placeholder="Nhập mã đơn hàng..." value="{{ request('ma_don') }}">
    </div>
    <div class="col-md-3">
        <input type="text" name="thang_nam" class="form-control" id="filter-thang-nam" placeholder="Chọn tháng..." value="{{ request('thang_nam') }}">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-outline-secondary w-100">Lọc</button>
    </div>
    <div class="col-md-3">
        <a href="{{ route('don-hang.index') }}" class="btn btn-outline-danger w-100">Đặt lại</a>
    </div>
</form>

{{-- BỘ LỌC --}}
<div class="mb-3">
    <div class="btn-group" role="group">
        @php $filter = request('loc'); @endphp
        <a href="{{ route('don-hang.index') }}" class="btn btn-sm {{ !$filter ? 'btn-primary' : 'btn-outline-primary' }}">Tất cả</a>
        <a href="{{ route('don-hang.index', ['loc' => 'cho_xu_ly']) }}" class="btn btn-sm {{ $filter === 'cho_xu_ly' ? 'btn-primary' : 'btn-outline-primary' }}">Chờ xử lý</a>
        <a href="{{ route('don-hang.index', ['loc' => 'dang_giao']) }}" class="btn btn-sm {{ $filter === 'dang_giao' ? 'btn-primary' : 'btn-outline-primary' }}">Đang giao</a>
        <a href="{{ route('don-hang.index', ['loc' => 'hoan_thanh']) }}" class="btn btn-sm {{ $filter === 'hoan_thanh' ? 'btn-primary' : 'btn-outline-primary' }}">Hoàn thành</a>
        <a href="{{ route('don-hang.index', ['loc' => 'huy']) }}" class="btn btn-sm {{ $filter === 'huy' ? 'btn-primary' : 'btn-outline-primary' }}">Đã hủy / Thất bại</a>
        <a href="{{ route('don-hang.index', ['loc' => 'hoan_tra']) }}" class="btn btn-sm {{ $filter === 'hoan_tra' ? 'btn-warning text-dark' : 'btn-outline-warning' }}">Yêu cầu hoàn trả</a>
        <a href="{{ route('don-hang.index', ['loc' => 'da_hoan']) }}" class="btn btn-sm {{ $filter === 'da_hoan' ? 'btn-success' : 'btn-outline-success' }}">Đã hoàn tiền</a>
    </div>
</div>

{{-- DANH SÁCH --}}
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
    <tbody>
        @foreach ($donHangs as $donHang)
        <tr>
            <td>{{ $donHang->ma_don_hang }}</td>
            <td>{{ $donHang->ten_nguoi_nhan }}</td>
            <td>{{ $donHang->thanh_toan_formatted }}</td>
            <td>
                <span class="badge bg-{{ $donHang->trang_thai_mau }}">
                    {{ $donHang->trang_thai_text }}
                </span>
                @if ($donHang->hoanTra)
                @php
                $ht = $donHang->hoanTra;
                $badge = match($ht->trang_thai) {
                'cho_xu_ly', 'pending' => 'warning',
                'dang_tra' => 'info text-dark',
                'da_hoan_tra' => 'success',
                'tu_choi' => 'danger',
                default => 'secondary'
                };
                @endphp
                <span class="badge bg-{{ $badge }} d-block mt-1">
                    Hoàn trả: {{ strtoupper($ht->trang_thai) }}
                </span>
                @endif

                @if ($donHang->so_lan_giao_that_bai > 0)
                <small class="text-muted d-block">Giao thất bại: {{ $donHang->so_lan_giao_that_bai }} lần</small>
                @endif
            </td>
            <td>{{ $donHang->ngay_dat->format('d/m/Y H:i') }}</td>
            <td>
                <a href="{{ route('don-hang.show', $donHang->id) }}" class="btn btn-sm btn-info">Chi tiết</a>

                @if ($donHang->trang_thai === 'pending')
                <form action="{{ route('donhang.confirm', $donHang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-sm btn-success" onclick="return confirm('Xác nhận đơn hàng này?')">Xác nhận</button>
                </form>
                @endif

                @if ($donHang->trang_thai === 'confirmed')
                <form action="{{ route('donhang.giaohang', $donHang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-sm btn-warning" onclick="return confirm('Chuyển sang giao hàng?')">Giao hàng</button>
                </form>
                @endif

                @if ($donHang->trang_thai === 'shipping')
                <form action="{{ route('donhang.trahang', $donHang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-sm btn-secondary" onclick="return confirm('Xử lý giao hàng thất bại?')">Giao thất bại</button>
                </form>
                @endif

                @if ($donHang->trang_thai === 'failed')
                <form action="{{ route('donhang.nhanve', $donHang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-sm btn-dark" onclick="return confirm('Xác nhận nhận hàng về kho?')">Nhận về kho</button>
                </form>
                @endif

                @if (in_array($donHang->trang_thai, ['pending', 'confirmed', 'failed']))
                <form action="{{ route('donhang.huy', $donHang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hủy đơn hàng này?')">Hủy đơn</button>
                </form>
                @endif

                @if ($donHang->hoanTra && $donHang->hoanTra->trang_thai === 'cho_xu_ly')
                @if (!$donHang->hoanTra->ly_do_tu_choi)
                <button class="btn btn-sm btn-success btn-mo-modal-hoan-tien"
                    data-bs-toggle="modal"
                    data-bs-target="#modalHoanTien"
                    data-id="{{ $donHang->id }}"
                    data-ma="{{ $donHang->ma_don_hang }}"
                    data-phuongthuc="{{ $donHang->hoanTra->phuong_thuc_hoan }}">
                    ✔ Hoàn tiền
                </button>

                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalTuChoi_{{ $donHang->id }}">
                    ✖ Từ chối
                </button>
                @else
                <span class="badge bg-danger d-block mt-1">Đã từ chối hoàn tiền</span>
                <small class="text-muted">{{ Str::limit($donHang->hoanTra->ly_do_tu_choi, 500) }}</small>
                @endif
                @endif

                @if (in_array($donHang->trang_thai, ['failed', 'returned', 'failed_returned']))
                <form action="{{ route('don-hang.destroy', $donHang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa đơn hàng này?')">Xóa đơn</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $donHangs->links() }}
@endsection

{{-- MODALS --}}
@section('modals')
@foreach ($donHangs as $donHang)
@if ($donHang->hoanTra && $donHang->hoanTra->trang_thai === 'cho_xu_ly' && !$donHang->hoanTra->ly_do_tu_choi)
<div class="modal fade" id="modalTuChoi_{{ $donHang->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.hoantra.tuChoi', $donHang->id) }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Từ chối hoàn tiền đơn #{{ $donHang->ma_don_hang }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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

<div class="modal fade" id="modalHoanTien" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.hoantra.hoanTien.post', $donHang->id) }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="don_hang_id" id="inputDonHangId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Xác nhận hoàn tiền đơn <span id="donHangMaText"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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
                    <div id="addressFieldsContainer" style="display: none;">
                        <div class="mb-3">
                            <label for="so_nha_hoan_tra" class="form-label">Số nhà / địa chỉ</label>
                            <input type="text" name="so_nha_hoan_tra" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="tinh_id_hoan_tra" class="form-label">Tỉnh / Thành phố</label>
                            <select name="tinh_id_hoan_tra" id="tinh_id_hoan_tra" class="form-select">
                                <option value="">-- Chọn tỉnh --</option>
                                {{-- Options sẽ được load bằng JS --}}
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="phuong_xa_id_hoan_tra" class="form-label">Phường / Xã</label>
                            <select name="phuong_xa_id_hoan_tra" id="phuong_xa_id_hoan_tra" class="form-select">
                                <option value="">-- Chọn phường / xã --</option>
                                {{-- Options sẽ được load bằng JS --}}
                            </select>
                        </div>
                    </div>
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

@section('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('modalHoanTien');
        const addressFieldsContainer = modal.querySelector('#addressFieldsContainer');
        const soNhaInput = modal.querySelector('input[name="so_nha_hoan_tra"]');
        const tinhSelect = modal.querySelector('#tinh_id_hoan_tra');
        const phuongXaSelect = modal.querySelector('#phuong_xa_id_hoan_tra');

        modal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const ma = button.getAttribute('data-ma');
            const phuongthuc = button.getAttribute('data-phuongthuc').toLowerCase();

            modal.querySelector('#inputDonHangId').value = id;
            modal.querySelector('#donHangMaText').innerText = "#" + ma;

            const thoiDiemHoanContainer = modal.querySelector('#thoiDiemHoanContainer');
            const thoiDiemHoanInput = thoiDiemHoanContainer.querySelector('input');

            const billImageContainer = modal.querySelector('#billImageContainer');
            const billImageInput = billImageContainer.querySelector('input');

            // Hiển thị/ẩn "Thời điểm hoàn tiền"
            if (phuongthuc === 'tiền mặt') {
                thoiDiemHoanContainer.style.display = 'block';
                thoiDiemHoanInput.required = true;
            } else {
                thoiDiemHoanContainer.style.display = 'none';
                thoiDiemHoanInput.required = false;
                thoiDiemHoanInput.value = '';
            }

            // Hiển thị/ẩn "Ảnh bill"
            if (['momo', 'bank', 'vietcombank'].includes(phuongthuc)) {
                billImageContainer.style.display = 'block';
                billImageInput.required = true; // Ảnh bill là bắt buộc cho các phương thức này
            } else {
                billImageContainer.style.display = 'none';
                billImageInput.required = false;
                billImageInput.value = '';
            }

            // Hiển thị/ẩn các trường địa chỉ
            if (phuongthuc === 'tiền mặt') {
                addressFieldsContainer.style.display = 'block';
                soNhaInput.required = true;
                tinhSelect.required = true;
                phuongXaSelect.required = true;
                // Gọi hàm để tải lại danh sách tỉnh/thành phố khi modal mở
                loadProvinces();
            } else {
                addressFieldsContainer.style.display = 'none';
                soNhaInput.required = false;
                tinhSelect.required = false;
                phuongXaSelect.required = false;
                // Reset giá trị và options khi ẩn
                soNhaInput.value = '';
                tinhSelect.innerHTML = '<option value="">-- Chọn tỉnh --</option>';
                phuongXaSelect.innerHTML = '<option value="">-- Chọn phường / xã --</option>';
            }
        });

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

        // Function để tải danh sách tỉnh/thành phố
        function loadProvinces() {
            tinhSelect.innerHTML = '<option value="">-- Đang tải --</option>';
            fetch('/api/tinh-thanh')
                .then(res => res.json())
                .then(data => {
                    tinhSelect.innerHTML = '<option value="">-- Chọn tỉnh --</option>';
                    data.forEach(tinh => {
                        const option = document.createElement('option');
                        option.value = tinh.id;
                        option.textContent = tinh.ten_tinh;
                        tinhSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error loading provinces:', error));
        }

        // Khi tỉnh thay đổi → load phường xã
        tinhSelect.addEventListener('change', function() {
            const tinhId = this.value;
            phuongXaSelect.innerHTML = '<option>-- Đang tải --</option>';

            if (tinhId) {
                fetch(`/api/phuong-xa?tinh_id=${tinhId}`)
                    .then(res => res.json())
                    .then(data => {
                        phuongXaSelect.innerHTML = '<option value="">-- Chọn phường / xã --</option>';
                        data.forEach(px => {
                            const opt = document.createElement('option');
                            opt.value = px.id;
                            opt.textContent = px.ten_phuong_xa;
                            phuongXaSelect.appendChild(opt);
                        });
                    })
                    .catch(error => console.error('Error loading communes:', error));
            } else {
                phuongXaSelect.innerHTML = '<option value="">-- Chọn phường / xã --</option>';
            }
        });
    });
</script>
@endsection