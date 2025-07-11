@extends('admin.layouts.admin')

@section('title', 'Danh sách đơn hàng')

@section('content')
    <h3 class="mb-4"><i class="fas fa-boxes"></i> Danh sách đơn hàng</h3>

    {{-- Bộ lọc --}}
    {{-- Bộ lọc dạng nút --}}
{{-- Bộ lọc trạng thái dạng nút đẹp --}}
<form method="GET" action="{{ route('don-hang.index') }}" class="mb-4">
    @php
        $trangThaiOptions = [
            '' => ['label' => 'Tất cả', 'icon' => 'fa-list'],
            'pending' => ['label' => 'Chờ xác nhận', 'icon' => 'fa-clock'],
            'confirmed' => ['label' => 'Đã xác nhận', 'icon' => 'fa-check-circle'],
            'shipping' => ['label' => 'Đang giao', 'icon' => 'fa-truck'],
            'failed' => ['label' => 'Giao thất bại', 'icon' => 'fa-times-circle'],
            'returned' => ['label' => 'Đã nhận về kho', 'icon' => 'fa-box-open'],
            'cancelled' => ['label' => 'Đã hủy', 'icon' => 'fa-ban'],
        ];
        $activeTrangThai = request('trang_thai');
    @endphp

    <div class="d-flex flex-wrap gap-2">
        @foreach ($trangThaiOptions as $value => $info)
            @php
                $isActive = $activeTrangThai === $value;
                $inputId = 'trangthai-' . ($value === '' ? 'all' : $value);
            @endphp

            <input type="radio" class="btn-check" name="trang_thai" value="{{ $value }}"
                id="{{ $inputId }}" autocomplete="off"
                onchange="this.form.submit()"
                {{ $isActive ? 'checked' : '' }}>

            <label class="btn {{ $isActive ? 'btn-primary text-white shadow' : 'btn-outline-primary' }}"
                for="{{ $inputId }}">
                <i class="fas {{ $info['icon'] }} me-1"></i> {{ $info['label'] }}
            </label>
        @endforeach
    </div>
</form>

    

    {{-- Bảng đơn hàng --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã ĐH</th>
                    <th>Người nhận</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($donHangs as $donHang)
                    <tr>
                        <td><strong>#{{ $donHang->ma_don_hang }}</strong></td>
                        <td>{{ $donHang->ten_nguoi_nhan }}</td>
                        <td class="text-end text-success fw-bold">{{ $donHang->thanh_toan_formatted }}</td>
                        <td>
                            <span class="badge bg-{{ $donHang->trang_thai_mau }}">
                                {{ $donHang->trang_thai_text }}
                            </span>
                            @if ($donHang->so_lan_giao_that_bai > 0)
                                <br>
                                <small class="text-muted fst-italic">Thất bại: {{ $donHang->so_lan_giao_that_bai }} lần</small>
                            @endif
                        </td>
                        <td>{{ $donHang->ngay_dat->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1 justify-content-center">

                                {{-- Chi tiết + Xóa --}}
                                <a href="{{ route('don-hang.show', $donHang->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Chi tiết
                                </a>
                                <form action="{{ route('don-hang.destroy', $donHang->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Xóa đơn hàng này?')">
                                        <i class="fas fa-trash-alt"></i> Xóa
                                    </button>
                                </form>

                                {{-- Các thao tác theo trạng thái --}}
                                @if ($donHang->trang_thai === 'pending')
                                    <form action="{{ route('donhang.confirm', $donHang->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Xác nhận
                                        </button>
                                    </form>
                                @endif

                                @if ($donHang->trang_thai === 'confirmed')
                                    <form action="{{ route('donhang.giaohang', $donHang->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-warning">
                                            <i class="fas fa-truck"></i> Giao hàng
                                        </button>
                                    </form>
                                @endif

                                @if ($donHang->trang_thai === 'confirmed' && $donHang->so_lan_giao_that_bai > 0 && $donHang->so_lan_giao_that_bai < 2)
                                    <form action="{{ route('donhang.giaohang', $donHang->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-warning">
                                            <i class="fas fa-sync"></i> Giao lại
                                        </button>
                                    </form>
                                @endif

                                @if ($donHang->trang_thai === 'shipping')
                                    <form action="{{ route('donhang.trahang', $donHang->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-secondary">
                                            <i class="fas fa-times-circle"></i> Giao thất bại
                                        </button>
                                    </form>
                                @endif

                                @if ($donHang->trang_thai === 'failed')
                                    <form action="{{ route('donhang.nhanve', $donHang->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-dark">
                                            <i class="fas fa-box-open"></i> Về kho
                                        </button>
                                    </form>
                                    <form action="{{ route('donhang.huy', $donHang->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-ban"></i> Hủy đơn
                                        </button>
                                    </form>
                                @endif

                                @if (in_array($donHang->trang_thai, ['pending', 'confirmed']))
                                    <form action="{{ route('donhang.huy', $donHang->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-ban"></i> Hủy đơn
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

    {{-- Phân trang --}}
    <div class="d-flex justify-content-center mt-3">
        {{ $donHangs->appends(request()->query())->links() }}
    </div>
@endsection
