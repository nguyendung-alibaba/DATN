@extends('client.layouts.app')

@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="container py-5">
    <h3 class="mb-4">Đơn hàng của tôi</h3>
     <form method="GET" action="{{ route('client.donhang.index') }}" class="mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-auto">
                <select name="trang_thai" class="form-select" onchange="this.form.submit()">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending" {{ request('trang_thai') == 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                    <option value="shipping" {{ request('trang_thai') == 'shipping' ? 'selected' : '' }}>Đang giao</option>
                    <option value="completed" {{ request('trang_thai') == 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                    <option value="cancelled" {{ request('trang_thai') == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                </select>
            </div>
        </div>
    </form>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($donHangs->isEmpty())
        <p>Bạn chưa có đơn hàng nào.</p>
    @else
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Mã ĐH</th>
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
                            <td>{{ $donHang->ngay_dat->format('d/m/Y H:i') }}</td>
                            <td>{{ $donHang->thanh_toan_formatted }}</td>
                            <td>
                                <span class="badge bg-{{ $donHang->trang_thai_mau }}">
                                    {{ $donHang->trang_thai_text }}
                                </span>
                            </td>
                            <td>
                                {{-- Xem chi tiết --}}
                                <a href="{{ route('client.donhang.show', $donHang->id) }}" class="btn btn-sm btn-info mb-1">
                                    Chi tiết
                                </a>

                                {{-- Đã nhận hàng (chỉ nếu đang giao) --}}
                                @if ($donHang->trang_thai === 'shipping')
                                    <form action="{{ route('client.donhang.nhanhang', $donHang->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button class="btn btn-sm btn-success mb-1" onclick="return confirm('Xác nhận đã nhận hàng?')">
                                            Đã nhận hàng
                                        </button>
                                    </form>
                                @endif

                                {{-- Khiếu nại / Trả hàng (chỉ khi đã hoàn thành và chưa khiếu nại) --}}
                                @if ($donHang->trang_thai === 'completed' && !$donHang->ly_do_khieu_nai)
                                    <a href="{{ route('donhang.khieunai', $donHang->id) }}" class="btn btn-sm btn-warning mb-1">
                                        Khiếu nại / Trả hàng
                                    </a>
                                @endif

                                {{-- Hủy đơn (nếu đang chờ xác nhận) --}}
                                @if ($donHang->trang_thai === 'pending')
                                    <form action="{{ route('donhang.huy', $donHang->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger mb-1" onclick="return confirm('Bạn có chắc muốn hủy đơn này?')">
                                            Hủy đơn
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Phân trang --}}
            {{ $donHangs->links() }}
        </div>
    @endif
</div>
<style>
body {
        background: #f6f8fa;
    }
    h3 {
        font-weight: 700;
        letter-spacing: 1px;
        color: #2d6cdf;
    }
    .order-table th, .order-table td {
        vertical-align: middle !important;
        text-align: center;
        font-size: 1.07em;
    }
    .order-table th {
        background: linear-gradient(90deg, #e3eefd 0%, #f8f9fa 100%);
        font-weight: 700;
        color: #2d6cdf;
        border: none;
    }
    .order-table td {
        background: #fcfcfd;
        border: none;
    }
    .order-table tr {
        transition: background 0.2s;
    }
    .order-table tr:hover {
        background: #f1f6ff;
    }
    .badge {
        font-size: 1em;
        padding: 0.5em 1.2em;
        border-radius: 16px;
        font-weight: 500;
        letter-spacing: 0.5px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .badge.bg-pending { background: #fff3cd; color: #856404; }
    .badge.bg-shipping { background: #cce5ff; color: #004085; }
    .badge.bg-completed { background: #d4edda; color: #155724; }
    .badge.bg-cancelled { background: #f8d7da; color: #721c24; }
    .badge.bg-returned { background: #e2e3e5; color: #383d41; }
    .btn {
        min-width: 100px;
        border-radius: 8px !important;
        font-size: 0.98em;
        font-weight: 500;
        transition: background 0.2s, color 0.2s;
    }
    .btn-info { background: #e3eefd; color: #2d6cdf; border: none; }
    .btn-info:hover { background: #2d6cdf; color: #fff; }
    .btn-success { background: #d4edda; color: #155724; border: none; }
    .btn-success:hover { background: #155724; color: #fff; }
    .btn-warning { background: #fff3cd; color: #856404; border: none; }
    .btn-warning:hover { background: #856404; color: #fff; }
    .btn-outline-danger { border: 1px solid #dc3545; color: #dc3545; background: #fff; }
    .btn-outline-danger:hover { background: #dc3545; color: #fff; }
    .form-select {
        min-width: 200px;
        border-radius: 8px;
        border: 1px solid #d0d7de;
        font-size: 1em;
        box-shadow: 0 1px 4px rgba(0,0,0,0.03);
    }
    .alert-success {
        font-size: 1.08em;
        border-radius: 10px;
        background: #e3fcec;
        color: #155724;
        border: none;
        margin-bottom: 18px;
    }
    .pagination {
        justify-content: center;
        margin-top: 18px;
    }
    .table-responsive {
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        margin-bottom: 20px;
        background: #fff;
    }
    .order-status-icon {
        font-size: 1.2em;
        margin-right: 4px;
        vertical-align: middle;
    }
</style>
@endsection