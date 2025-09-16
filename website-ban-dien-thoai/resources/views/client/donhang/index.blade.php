@extends('client.layouts.app')

@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="container py-5">
    <h3 class="mb-4">Đơn hàng của tôi</h3>

    {{-- LỌC NÂNG CAO --}}
    <form method="GET" class="row mb-4 g-2">
        <div class="col-md-4">
            <input type="text" name="ma_don" class="form-control" placeholder="Nhập mã đơn hàng..." value="{{ request('ma_don') }}">
        </div>
        <div class="col-md-4">
            <input type="text" name="thang_nam" class="form-control" id="filter-thang-nam" placeholder="Chọn tháng..." value="{{ request('thang_nam') }}">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-outline-secondary">Lọc</button>
        </div>
        <div class="col-md-4">
            <a href="{{ route('client.donhang.index') }}" class="btn btn-outline-danger w-100">Đặt lại</a>
        </div>
    </form>

    {{-- BỘ LỌC TRẠNG THÁI --}}
    <div class="mb-3">
        <div class="btn-group" role="group">
            @php $filter = request('loc'); @endphp
            <a href="{{ route('client.donhang.index') }}" class="btn btn-sm {{ !$filter ? 'btn-primary' : 'btn-outline-primary' }}">Tất cả</a>
            <a href="{{ route('client.donhang.index', ['loc' => 'cho_xu_ly']) }}" class="btn btn-sm {{ $filter === 'cho_xu_ly' ? 'btn-primary' : 'btn-outline-primary' }}">Chờ xử lý</a>
            <a href="{{ route('client.donhang.index', ['loc' => 'dang_giao']) }}" class="btn btn-sm {{ $filter === 'dang_giao' ? 'btn-primary' : 'btn-outline-primary' }}">Đang giao</a>
            <a href="{{ route('client.donhang.index', ['loc' => 'hoan_thanh']) }}" class="btn btn-sm {{ $filter === 'hoan_thanh' ? 'btn-primary' : 'btn-outline-primary' }}">Hoàn thành</a>
            <a href="{{ route('client.donhang.index', ['loc' => 'huy', ]) }}" class="btn btn-sm {{ $filter === 'huy' ? 'btn-primary' : 'btn-outline-primary' }}">Đã hủy / Thất bại</a>
            <a href="{{ route('client.donhang.index', ['loc' => 'hoan_tra']) }}" class="btn btn-sm {{ $filter === 'hoan_tra' ? 'btn-warning text-dark' : 'btn-outline-warning' }}">Đã yêu cầu hoàn trả</a>
        </div>
    </div>

    {{-- THÔNG BÁO --}}
    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- DANH SÁCH ĐƠN --}}
    @if ($donHangs->isEmpty())
    <p>Bạn chưa có đơn hàng nào.</p>
    @else
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Mã ĐH</th>
                    <th>Sản phẩm</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($donHangs as $donHang)
                <tr>
                    <td>{{ $donHang->ma_don_hang }}</td>
                    <td>
                        {{-- Lặp qua từng sản phẩm trong chi tiết đơn hàng --}}
                        @foreach ($donHang->chiTiet as $item)
                        <div class="d-flex align-items-center mb-2">
                            {{-- Hình ảnh sản phẩm --}}
                            @if($item->sanPham && $item->sanPham->image)
                            <img src="{{ asset('storage/' . $item->sanPham->image) }}"
                                alt="{{ $item->sanPham->ten_san_pham }}"
                                style="width: 60px; height: 60px; object-fit: cover; margin-right: 10px; border-radius: 5px;">
                            @else
                                {{-- Placeholder nếu không có hình ảnh hoặc sản phẩm không tồn tại --}}
                                <img src="https://placehold.co/60x60/cccccc/ffffff?text=No+Image" alt="No Image" style="width: 60px; height: 60px; object-fit: cover; margin-right: 10px; border-radius: 5px;">
                            @endif
                            <div>
                                {{-- Tên sản phẩm --}}
                                <strong>{{ $item->sanPham->ten_san_pham ?? 'Sản phẩm không tồn tại' }}</strong>
                                <br>
                                {{-- Thông tin biến thể --}}
                                @if ($item->variant)
                                <small class="text-muted">
                                    @if($item->variant->color)
                                    <span class="badge bg-secondary me-1">{{ $item->variant->color->ten_mau }}</span>
                                    @endif
                                    @if($item->variant->size)
                                    <span class="badge bg-info">{{ $item->variant->size->ten_kich_thuoc }}</span>
                                    @endif
                                </small>
                                @endif
                                <br>
                                <small class="text-muted">Số lượng: {{ $item->so_luong }}</small>
                            </div>
                        </div>
                        @endforeach
                    </td>
                    <td>{{ $donHang->ngay_dat->format('d/m/Y H:i') }}</td>
                    <td>{{ $donHang->thanh_toan_formatted }}</td>
                    <td>
                        <span class="badge bg-{{ $donHang->trang_thai_mau }}">
                            {{ $donHang->trang_thai_text }}
                        </span>
                        {{-- Hiển thị trạng thái hoàn trả bị từ chối ở cột trạng thái --}}
                        @if ($donHang->hoanTra)
                        @switch($donHang->hoanTra->trang_thai)
                            @case('cho_xu_ly') <span class="badge bg-secondary d-block mt-1">Chờ xử lý hoàn trả</span> @break
                            @case('dang_tra') <span class="badge bg-info d-block mt-1">Đang hoàn trả</span> @break
                            @case('da_hoan_tra') <span class="badge bg-success d-block mt-1">Hoàn trả thành công</span> @break
                            @case('tu_choi') <span class="badge bg-danger d-block mt-1">Hoàn trả bị từ chối</span> @break {{-- Đã thêm lại dòng này --}}
                        @endswitch
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('client.donhang.show', $donHang->id) }}" class="btn btn-sm btn-info mb-1">Chi tiết</a>

                        @if ($donHang->trang_thai === 'shipping')
                        <form action="{{ route('client.donhang.nhanhang', $donHang->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success mb-1" onclick="return confirm('Xác nhận đã nhận hàng?')">Đã nhận hàng</button>
                        </form>
                        @endif

                        @if ($donHang->trang_thai === 'completed' && !$donHang->hoanTra)
                        <a href="{{ route('donhang.khieunai', $donHang->id) }}" class="btn btn-sm btn-warning mb-1">Khiếu nại / Trả hàng</a>
                        @endif

                        {{-- Nút "Xem lý do" vẫn ở cột thao tác --}}
                        @if ($donHang->hoanTra && $donHang->hoanTra->trang_thai === 'tu_choi')
                        <button class="btn btn-sm btn-outline-danger mb-1" data-bs-toggle="modal" data-bs-target="#modalTuChoi{{ $donHang->id }}">
                            Xem lý do
                        </button>
                        @endif

                        @if ($donHang->trang_thai === 'pending')
                        <form action="{{ route('donhang.huy', $donHang->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger mb-1" onclick="return confirm('Bạn có chắc muốn hủy đơn này?')">Hủy đơn</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $donHangs->appends(request()->query())->links() }}
    </div>
    @endif
</div>

{{-- Các Modal "Lý do từ chối hoàn trả" được đặt TẤT CẢ ở cuối trang, sau vòng lặp đơn hàng --}}
@foreach ($donHangs as $donHang)
    @if ($donHang->hoanTra && $donHang->hoanTra->trang_thai === 'tu_choi')
    <div class="modal fade" id="modalTuChoi{{ $donHang->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lý do từ chối hoàn trả</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    {{ $donHang->hoanTra->ly_do_tu_choi ?? 'Không có ghi chú' }}
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach

@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/vn.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">

<script>
    flatpickr("#filter-thang-nam", {
        locale: "vn",
        dateFormat: "Y-m", // Giá trị gửi lên server
        altInput: true,
        altFormat: "F Y", // Dạng hiển thị: "Tháng 7 2025"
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