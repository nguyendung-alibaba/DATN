@extends('admin.layouts.admin')
@section('title', 'Báo cáo thống kê doanh số')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">📊 Báo cáo doanh số</h3>

    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <label for="tu_ngay">Từ ngày:</label>
            <input type="date" class="form-control" name="tu_ngay" value="{{ $tuNgay }}">
        </div>
        <div class="col-md-4">
            <label for="den_ngay">Đến ngày:</label>
            <input type="date" class="form-control" name="den_ngay" value="{{ $denNgay }}">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-primary me-2">Lọc</button>
            <a href="{{ route('thong-ke.export', request()->all()) }}" class="btn btn-success">📁 Xuất báo cáo</a>
        </div>
    </form>

    {{-- Tổng doanh thu --}}
    <div class="mb-4">
        <h5>💰 Tổng doanh thu: <span class="text-success">{{ number_format($tongDoanhThu) }}₫</span></h5>
    </div>
    {{-- Biểu đồ doanh thu theo ngày --}}
<div class="card mb-4">
    <div class="card-header bg-secondary text-white">📈 Biểu đồ doanh thu theo ngày</div>
    <div class="card-body">
        <canvas id="doanhThuChart" height="100"></canvas>
    </div>
</div>


    {{-- Chi tiết từng đơn --}}
    <div class="card mb-4">
        <div class="card-header bg-info text-white">📦 Chi tiết đơn hàng</div>
        <div class="table-responsive p-3">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($thongTinDon as $don)
                        <tr>
                            <td>{{ $don['ma_don_hang'] }}</td>
                            <td>{{ $don['ngay_dat'] }}</td>
                            <td>{{ number_format($don['tong_tien']) }}₫</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Top sản phẩm bán chạy --}}
    <div class="card mb-4">
        <div class="card-header bg-warning">🏆 Top 5 sản phẩm bán chạy</div>
        <ul class="list-group list-group-flush">
            @foreach ($sanPhamBanChay as $item)
                <li class="list-group-item d-flex justify-content-between">
                    <strong>{{ $item->sanPham->ten_san_pham ?? 'Sản phẩm không tồn tại' }}</strong>
                    <span>{{ $item->tong_ban }} sản phẩm</span>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Sản phẩm sắp hết hàng --}}
    <div class="card">
        <div class="card-header bg-danger text-white">⚠️ Sản phẩm sắp hết hàng</div>
        <ul class="list-group list-group-flush">
            @foreach ($sapHetHang as $sp)
                <li class="list-group-item d-flex justify-content-between">
                    <strong>{{ $sp->ten_san_pham }}</strong>
                    <span>Còn lại: {{ $sp->so_luong_ton }}</span>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="card">
        <div class="card-header bg-danger text-white">⚠️ Sản phẩm đã hết hàng</div>
        <ul class="list-group list-group-flush">
            @foreach ($hetHang as $sp)
                <li class="list-group-item d-flex justify-content-between">
                    <strong>{{ $sp->ten_san_pham }}</strong>
                    <span>Còn lại: {{ $sp->so_luong_ton }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('doanhThuChart').getContext('2d');
    const doanhThuChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Doanh thu (₫)',
                data: @json($data),
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString('vi-VN') + '₫';
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
