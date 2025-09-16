@extends('admin.layouts.admin')

@section('title', 'Danh sách đơn hàng')
@section('content')
<h3>Danh sách đơn hàng</h3>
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

                {{-- Trạng thái hoàn trả --}}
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
                {{-- Chi tiết --}}
                <a href="{{ route('don-hang.show', $donHang->id) }}" class="btn btn-sm btn-info">Chi tiết</a>

                {{-- Xác nhận --}}
                @if ($donHang->trang_thai === 'pending')
                <form action="{{ route('donhang.confirm', $donHang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-sm btn-success" onclick="return confirm('Xác nhận đơn hàng này?')">Xác nhận</button>
                </form>
                @endif

                {{-- Giao hàng --}}
                @if ($donHang->trang_thai === 'confirmed')
                <form action="{{ route('donhang.giaohang', $donHang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-sm btn-warning" onclick="return confirm('Chuyển sang giao hàng?')">Giao hàng</button>
                </form>
                @endif

                {{-- Giao thất bại --}}
                @if ($donHang->trang_thai === 'shipping')
                <form action="{{ route('donhang.trahang', $donHang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-sm btn-secondary" onclick="return confirm('Xử lý giao hàng thất bại?')">Giao thất bại</button>
                </form>
                @endif

                {{-- Nhận về kho --}}
                @if ($donHang->trang_thai === 'failed')
                <form action="{{ route('donhang.nhanve', $donHang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-sm btn-dark" onclick="return confirm('Xác nhận nhận hàng về kho?')">Nhận về kho</button>
                </form>
                @endif

                {{-- Hủy đơn --}}
                @if (in_array($donHang->trang_thai, ['pending', 'confirmed', 'failed']))
                <form action="{{ route('donhang.huy', $donHang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hủy đơn hàng này?')">Hủy đơn</button>
                </form>
                @endif
                @if (in_array($donHang->trang_thai, ['failed', 'returned', 'failed_returned']))
                <form action="{{ route('don-hang.destroy', $donHang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE') {{-- 🛠️ Bắt buộc để giả lập DELETE --}}
                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa đơn hàng này?')">Xóa đơn</button>
                </form>

                @endif

                {{-- HOÀN TIỀN / TỪ CHỐI --}}
                @if ($donHang->hoanTra && $donHang->hoanTra->trang_thai === 'cho_xu_ly')
                @if (!$donHang->hoanTra->ly_do_tu_choi)
                {{-- Nút Hoàn tiền --}}
                <form method="POST" action="{{ route('admin.hoantra.hoanTien', $donHang->id) }}" style="display:inline;">
                    @csrf
                    <button class="btn btn-sm btn-success" onclick="return confirm('Xác nhận hoàn tiền đơn hàng này?')">✔ Hoàn tiền</button>
                </form>

                {{-- Nút mở modal --}}
                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalTuChoi_{{ $donHang->id }}">
                    ✖ Từ chối
                </button>
                @else
                <span class="badge bg-danger d-block mt-1">Đã từ chối hoàn tiền</span>
                <small class="text-muted">{{ Str::limit($donHang->hoanTra->ly_do_tu_choi, 500) }}</small>
                @endif
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- MODAL từ chối hoàn tiền --}}

{{-- PHÂN TRANG --}}
{{ $donHangs->links() }}
@endsection
{{-- Sau @endsection, đưa modal ra ngoài layout chính --}}
@section('modals')
@foreach ($donHangs as $donHang)
@if ($donHang->hoanTra && $donHang->hoanTra->trang_thai === 'cho_xu_ly' && !$donHang->hoanTra->ly_do_tu_choi)
<div class="modal fade" id="modalTuChoi_{{ $donHang->id }}" tabindex="-1" aria-labelledby="modalLabel_{{ $donHang->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.hoantra.tuChoi', $donHang->id) }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel_{{ $donHang->id }}">Từ chối hoàn tiền đơn #{{ $donHang->ma_don_hang }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Lý do từ chối</label>
                        <textarea name="ly_do_tu_choi" class="form-control" rows="4" required placeholder="Nhập lý do từ chối..."></textarea>
                    </div>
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
@endsection
@section('scripts')
<!-- Modal script (nếu bạn vẫn cần) -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modals = document.querySelectorAll('.modal');
        console.log('Có tất cả modal:', modals.length);

        document.querySelectorAll('[data-bs-toggle="modal"]').forEach(btn => {
            btn.addEventListener('click', function () {
                const target = btn.getAttribute('data-bs-target');
                console.log('Mở modal:', target);
            });
        });
    });
</script>

<!-- Flatpickr và plugin chọn tháng -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/vn.js"></script>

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
</script>
@endsection
