@extends('admin.layouts.admin')

@section('title', 'Dashboard & Báo Cáo Thống Kê')

@section('styles')
<style>
    /* CSS từ file dashboard ban đầu */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --info-gradient: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        --danger-gradient: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
        --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        --hover-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    .dashboard-container {
        animation: fadeInUp 0.8s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dashboard-title {
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 700;
        font-size: 2.5rem;
        margin-bottom: 2rem;
        text-align: center;
        position: relative;
    }

    .dashboard-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: var(--primary-gradient);
        border-radius: 2px;
    }

    .modern-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        overflow: hidden;
        position: relative;
        margin-bottom: 2rem;
    }

    .modern-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
    }

    .modern-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--hover-shadow);
    }

    .card-title-modern {
        color: #2c3e50;
        font-weight: 600;
        font-size: 1.4rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-title-modern::before {
        content: '';
        width: 4px;
        height: 25px;
        background: var(--primary-gradient);
        border-radius: 2px;
    }

    .stat-card {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.7) 100%);
        border-radius: 15px;
        padding: 1.5rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(5px);
    }

    .stat-card.clickable-card {
        cursor: pointer;
        user-select: none;
    }

    .stat-card.clickable-card:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .stat-card.clickable-card:active {
        transform: translateY(-2px) scale(0.98);
    }

    .click-indicator {
        position: absolute;
        top: 15px;
        right: 15px;
        opacity: 0;
        transition: all 0.3s ease;
        color: #7f8c8d;
        font-size: 0.9rem;
    }

    .stat-card.clickable-card:hover .click-indicator {
        opacity: 1;
        transform: translateX(5px);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: var(--primary-gradient);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 1;
    }

    .stat-card:hover::before {
        opacity: 0.1;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .stat-card.primary::before {
        background: var(--primary-gradient);
    }

    .stat-card.success::before {
        background: var(--success-gradient);
    }

    .stat-card.warning::before {
        background: var(--warning-gradient);
    }

    .stat-card.info::before {
        background: var(--info-gradient);
    }

    .stat-card.danger::before {
        background: var(--danger-gradient);
    }

    .stat-number {
        font-size: 2.2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 2;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #7f8c8d;
        font-weight: 500;
        position: relative;
        z-index: 2;
    }

    .analysis-stat {
        text-align: center;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.6);
        border-radius: 12px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .analysis-stat::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: var(--primary-gradient);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .analysis-stat:hover::before {
        opacity: 0.1;
    }

    .analysis-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .analysis-number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.3rem;
        position: relative;
        z-index: 2;
    }

    .analysis-label {
        font-size: 0.85rem;
        color: #7f8c8d;
        font-weight: 500;
        position: relative;
        z-index: 2;
    }

    /* Đã nâng cấp CSS cho biểu đồ */
    .chart-container {
        position: relative;
        padding: 1.5rem; /* Tăng padding để biểu đồ có thêm không gian */
        background: rgba(255, 255, 255, 0.9); /* Làm nền sáng hơn một chút */
        border-radius: 20px; /* Bo tròn góc nhiều hơn */
        margin-top: 1.5rem;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1); /* Thêm bóng nhẹ */
        min-height: 380px; /* Đặt chiều cao tối thiểu cho container biểu đồ */
        display: flex; /* Dùng flexbox để căn giữa canvas */
        align-items: center;
        justify-content: center;
    }

    canvas {
        max-height: 450px; /* Tăng chiều cao tối đa cho canvas */
        width: 100% !important; /* Đảm bảo canvas sử dụng toàn bộ chiều rộng có thể */
        height: auto !important; /* Đảm bảo tỷ lệ khung hình được duy trì */
        filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.15)); /* Bóng mềm mại hơn */
    }

    .card-body {
        padding: 2rem;
    }

    .icon-wrapper {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        background: rgba(255, 255, 255, 0.8);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .icon-wrapper.primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .icon-wrapper.success {
        background: linear-gradient(135deg, #4facfe, #00f2fe);
    }

    .icon-wrapper.warning {
        background: linear-gradient(135deg, #fa709a, #fee140);
    }

    .icon-wrapper.info {
        background: linear-gradient(135deg, #a8edea, #fed6e3);
    }

    .pulse-animation {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }

        100% {
            transform: scale(1);
        }
    }

    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple-effect 0.6s ease-out;
        pointer-events: none;
    }

    @keyframes ripple-effect {
        to {
            transform: scale(2);
            opacity: 0;
        }
    }

    .row-animated {
        animation: staggerFadeIn 0.6s ease-out;
    }

    @keyframes staggerFadeIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .modern-badge {
        display: inline-block;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        color: white;
        background: var(--primary-gradient);
        margin-left: 0.5rem;
    }

    @media (max-width: 768px) {
        .dashboard-title {
            font-size: 2rem;
        }

        .stat-number {
            font-size: 1.8rem;
        }

        .analysis-number {
            font-size: 1.4rem;
        }
        .chart-container {
            min-height: 300px; /* Điều chỉnh chiều cao tối thiểu cho màn hình nhỏ */
            padding: 1rem;
        }
        canvas {
            max-height: 300px; /* Điều chỉnh max-height cho màn hình nhỏ */
        }
    }

    /* Thêm style riêng cho các card báo cáo nếu cần, hoặc sử dụng lại style đã có */
    .card-header {
        font-weight: 600;
        font-size: 1.1rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid dashboard-container">
    <h1 class="dashboard-title">Dashboard & Báo cáo quản trị</h1>

    {{-- Form LỌC DỮ LIỆU theo ngày --}}
    <div class="modern-card">
        <div class="card-body">
            <h5 class="card-title-modern">
                ⚙️ Lọc dữ liệu theo thời gian
                <span class="modern-badge">Tùy chỉnh</span>
            </h5>
            <form method="GET" class="filter-form">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="tu_ngay">Từ ngày:</label>
                        <input type="date" class="form-control" name="tu_ngay" value="{{ $tuNgay }}">
                    </div>
                    <div class="col-md-4">
                        <label for="den_ngay">Đến ngày:</label>
                        <input type="date" class="form-control" name="den_ngay" value="{{ $denNgay }}">
                    </div>
                    <div class="col-md-4 d-flex">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-filter"></i> Lọc dữ liệu
                        </button>
                        {{-- Thêm nút xuất báo cáo nếu có route và controller xử lý --}}
                        <a href="{{ route('thong-ke.export', request()->all()) }}" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Xuất báo cáo
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- DANH SÁCH CẦN LÀM (Từ file dashboard ban đầu) --}}
    <div class="modern-card">
        <div class="card-body">
            <h5 class="card-title-modern">
                📋 Danh sách cần làm
                <span class="modern-badge">Theo dõi</span>
            </h5>
            <div class="row row-animated">
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-card primary pulse-animation clickable-card"
                        data-status="cho_lay_hang"
                        data-url="{{ route('don-hang.index', ['trang_thai' => 'cho_lay_hang']) }}"
                        title="Nhấn để xem danh sách đơn hàng chờ lấy hàng">
                        <div class="icon-wrapper primary">
                            <i class="fas fa-clock text-white"></i>
                        </div>
                        <div class="stat-number">{{ $choLayHang }}</div>
                        <div class="stat-label">Chờ lấy hàng</div>
                        <div class="click-indicator">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-card success clickable-card"
                        data-status="da_xu_ly"
                        data-url="{{ route('don-hang.index', ['trang_thai' => 'da_xu_ly']) }}"
                        title="Nhấn để xem danh sách đơn hàng đã xử lý">
                        <div class="icon-wrapper success">
                            <i class="fas fa-check-circle text-white"></i>
                        </div>
                        <div class="stat-number">{{ $daXuLy }}</div>
                        <div class="stat-label">Đã xử lý</div>
                        <div class="click-indicator">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-card info clickable-card"
                        data-status="van_chuyen"
                        data-url="{{ route('don-hang.index', ['trang_thai' => 'van_chuyen']) }}"
                        title="Nhấn để xem danh sách đơn hàng đang vận chuyển">
                        <div class="icon-wrapper info">
                            <i class="fas fa-shipping-fast text-white"></i>
                        </div>
                        <div class="stat-number">{{ $vanChuyen }}</div>
                        <div class="stat-label">Đang vận chuyển</div>
                        <div class="click-indicator">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-card warning clickable-card"
                        data-status="tra_hoan"
                        data-url="{{ route('don-hang.index', ['trang_thai' => 'tra_hoan']) }}"
                        title="Nhấn để xem danh sách đơn hàng trả/hoàn/hủy">
                        <div class="icon-wrapper warning">
                            <i class="fas fa-exclamation-triangle text-white"></i>
                        </div>
                        <div class="stat-number">{{ $donTraHoan }}</div>
                        <div class="stat-label">Trả hàng / Hoàn tiền / Hủy</div>
                        <div class="click-indicator">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PHÂN TÍCH BÁN HÀNG (Từ file dashboard ban đầu) --}}
    <div class="modern-card">
        <div class="card-body">
            <h5 class="card-title-modern">
                📊 Phân tích bán hàng
                <span class="modern-badge">Tổng quan</span>
            </h5>
            <div class="row row-animated">
                <div class="col-md-2 col-6 mb-3">
                    <div class="analysis-stat">
                        <div class="analysis-number">{{ number_format($tongDoanhThu) }}₫</div>
                        <div class="analysis-label">💰 Doanh số</div>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="analysis-stat">
                        <div class="analysis-number">{{ $luotTruyCap }}</div>
                        <div class="analysis-label">👥 Lượt truy cập</div>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="analysis-stat">
                        <div class="analysis-number">{{ $productClicks }}</div>
                        <div class="analysis-label">🖱️ Product Clicks</div>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="analysis-stat">
                        <div class="analysis-number">{{ $tongDonHang }}</div>
                        <div class="analysis-label">📦 Đơn hàng</div>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="analysis-stat">
                        <div class="analysis-number">{{ number_format($tiLeChuyenDoi, 2) }}%</div>
                        <div class="analysis-label">📈 Tỉ lệ chuyển đổi</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- BIỂU ĐỒ DOANH THU THEO THÁNG --}}
    <div class="modern-card">
        <div class="card-body">
            <h5 class="card-title-modern">
                📈 Doanh thu theo tháng
                <span class="modern-badge">Biểu đồ</span>
            </h5>
            <div class="chart-container">
                <canvas id="doanhThuChartThang"></canvas>
            </div>
        </div>
    </div>

    {{-- BIỂU ĐỒ DOANH THU THEO NGÀY --}}
    <div class="modern-card">
        <div class="card-body">
            <h5 class="card-title-modern">
                📈 Doanh thu theo ngày
                <span class="modern-badge">Chi tiết</span>
            </h5>
            <div class="chart-container">
                <canvas id="doanhThuChartNgay"></canvas>
            </div>
        </div>
    </div>

    {{-- BIỂU ĐỒ SẢN PHẨM BÁN CHẠY --}}
    <div class="modern-card">
        <div class="card-body">
            <h5 class="card-title-modern">
                🏆 Top 5 sản phẩm bán chạy
                <span class="modern-badge">Thịnh hành</span>
            </h5>
            <div class="chart-container">
                <canvas id="topSanPhamChart"></canvas>
            </div>
        </div>
    </div>

    {{-- CHI TIẾT ĐƠN HÀNG (Từ file báo cáo thống kê, bổ sung) --}}
    <div class="modern-card">
        <div class="card-body">
            <h5 class="card-title-modern">
                📦 Chi tiết đơn hàng
                <span class="modern-badge">Danh sách</span>
            </h5>
            <div class="table-responsive p-3">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Người nhận</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($donHangChiTiet as $don) {{-- Dùng $donHangChiTiet từ DashboardController --}}
                        <tr>
                            <td>{{ $don['ma_don_hang'] }}</td>
                            <td>{{ $don['ten_nguoi_nhan'].' - '.$don['email'] }}</td>
                            <td>{{ $don['ngay_dat'] }}</td>
                            <td>{{ number_format($don['thanh_toan']) }}₫</td> {{-- Sửa thành thanh_toan --}}
                            <td>
                                <a href="{{ route('dashboard.show', $don['id']) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Xem chi tiết
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center">Không có đơn hàng nào trong khoảng thời gian này.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- SẢN PHẨM SẮP HẾT HÀNG (Từ file báo cáo thống kê, bổ sung) --}}
    <div class="modern-card">
        <div class="card-body">
            <h5 class="card-title-modern">
                ⚠️ Sản phẩm sắp hết hàng
                <span class="modern-badge badge-danger">Cảnh báo</span>
            </h5>
            <ul class="list-group list-group-flush">
                @forelse ($sapHetHang as $sp) {{-- Dùng $sapHetHang từ DashboardController --}}
                <li class="list-group-item d-flex justify-content-between">
                    <strong>{{ $sp->ten_san_pham }}</strong>
                    <span>Còn lại: {{ $sp->so_luong_ton }}</span>
                </li>
                @empty
                <li class="list-group-item text-center">Không có sản phẩm nào sắp hết hàng.</li>
                @endforelse
            </ul>
        </div>
    </div>

    {{-- SẢN PHẨM ĐÃ HẾT HÀNG (Từ file báo cáo thống kê, bổ sung) --}}
    <div class="modern-card">
        <div class="card-body">
            <h5 class="card-title-modern">
                ⛔ Sản phẩm đã hết hàng
                <span class="modern-badge badge-danger">Hết hàng</span>
            </h5>
            <ul class="list-group list-group-flush">
                @forelse ($hetHang as $sp) {{-- Dùng $hetHang từ DashboardController --}}
                <li class="list-group-item d-flex justify-content-between">
                    <strong>{{ $sp->ten_san_pham }}</strong>
                    <span>Còn lại: {{ $sp->so_luong_ton }}</span>
                </li>
                @empty
                <li class="list-group-item text-center">Không có sản phẩm nào đã hết hàng.</li>
                @endforelse
            </ul>
        </div>
    </div>

</div> {{-- End dashboard-container --}}
@endsection

@section('scripts')
{{-- Thư viện Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script>
    Chart.register(ChartDataLabels);

    // --- Biểu đồ doanh thu theo tháng ---
    const ctxDoanhThuThang = document.getElementById('doanhThuChartThang').getContext('2d');
    const labelsDoanhThuThang = @json(array_keys($doanhThuTheoThang->toArray()));
    const dataDoanhThuThang = @json(array_values($doanhThuTheoThang->toArray()));

    const doanhThuChartThang = new Chart(ctxDoanhThuThang, {
        type: 'bar',
        data: {
            labels: labelsDoanhThuThang,
            datasets: [{
                label: 'Doanh thu (VND)',
                data: dataDoanhThuThang,
                backgroundColor: function(context) {
                    const chart = context.chart;
                    const { ctx, chartArea } = chart;
                    if (!chartArea) {
                        return;
                    }
                    const gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                    gradient.addColorStop(0, 'rgba(118, 75, 162, 0.9)');
                    gradient.addColorStop(1, 'rgba(102, 126, 234, 0.9)');
                    return gradient;
                },
                borderColor: 'transparent',
                borderWidth: 1,
                borderRadius: 10,
                hoverBackgroundColor: 'rgba(75, 192, 192, 1)',
                hoverBorderColor: 'rgba(75, 192, 192, 1)',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 1500,
                easing: 'easeOutQuart'
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(44, 62, 80, 0.9)',
                    titleColor: '#ecf0f1',
                    bodyColor: '#ecf0f1',
                    borderColor: 'rgba(102, 126, 234, 1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: false,
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            let value = context.parsed.y;
                            return '💰 ' + new Intl.NumberFormat('vi-VN').format(value) + '₫';
                        }
                    }
                },
                datalabels: {
                    anchor: 'end',
                    align: 'top',
                    formatter: function(value) {
                        if (value >= 1000000) {
                            return (value / 1000000).toFixed(1) + 'M₫';
                        } else if (value >= 1000) {
                            return (value / 1000).toFixed(0) + 'K₫';
                        }
                        return new Intl.NumberFormat('vi-VN').format(value) + '₫';
                    },
                    font: {
                        weight: 'bold',
                        size: 11
                    },
                    color: '#34495e',
                    offset: 5
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.08)',
                        borderDash: [3, 3],
                        drawBorder: false
                    },
                    ticks: {
                        color: '#7f8c8d',
                        font: {
                            weight: '500'
                        },
                        callback: function(value) {
                            if (value >= 1000000) {
                                return (value / 1000000).toFixed(0) + 'M₫';
                            } else if (value >= 1000) {
                                return (value / 1000).toFixed(0) + 'K₫';
                            }
                            return new Intl.NumberFormat('vi-VN').format(value) + '₫';
                        }
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        color: '#7f8c8d',
                        font: {
                            weight: '600'
                        }
                    }
                }
            }
        }
    });

    // --- Biểu đồ doanh thu theo ngày ---
    const ctxDoanhThuNgay = document.getElementById('doanhThuChartNgay').getContext('2d');
    const labelsDoanhThuNgay = @json($labelsDoanhThuNgay);
    const dataDoanhThuNgay = @json($dataDoanhThuNgay);

    const doanhThuChartNgay = new Chart(ctxDoanhThuNgay, {
        type: 'line',
        data: {
            labels: labelsDoanhThuNgay,
            datasets: [{
                label: 'Doanh thu (VND)',
                data: dataDoanhThuNgay,
                borderColor: '#2ecc71',
                backgroundColor: 'rgba(46, 204, 113, 0.3)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 5,
                pointBackgroundColor: '#2ecc71',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointHoverRadius: 7,
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: '#2ecc71',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 2000,
                easing: 'easeOutBounce'
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(44, 62, 80, 0.9)',
                    titleColor: '#ecf0f1',
                    bodyColor: '#ecf0f1',
                    borderColor: '#2ecc71',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: false,
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            let value = context.parsed.y;
                            return '💰 ' + new Intl.NumberFormat('vi-VN').format(value) + '₫';
                        }
                    }
                },
                datalabels: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.08)',
                        borderDash: [3, 3],
                        drawBorder: false
                    },
                    ticks: {
                        color: '#7f8c8d',
                        font: {
                            weight: '500'
                        },
                        callback: function(value) {
                            if (value >= 1000000) {
                                return (value / 1000000).toFixed(0) + 'M₫';
                            } else if (value >= 1000) {
                                return (value / 1000).toFixed(0) + 'K₫';
                            }
                            return new Intl.NumberFormat('vi-VN').format(value) + '₫';
                        }
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        color: '#7f8c8d',
                        font: {
                            weight: '600'
                        }
                    }
                }
            }
        }
    });

    // --- Biểu đồ top sản phẩm bán chạy ---
    const ctxTopSanPham = document.getElementById('topSanPhamChart').getContext('2d');
    const labelsTopSp = @json($labelsTopSp);
    const dataTopSp = @json($dataTopSp).map(Number); // Chuyển đổi dữ liệu sang kiểu số
    console.log(labelsTopSp, dataTopSp); // Kiểm tra dữ liệu

    const topSanPhamChart = new Chart(ctxTopSanPham, {
        type: 'doughnut',
        data: {
            labels: labelsTopSp,
            datasets: [{
                data: dataTopSp,
                backgroundColor: [
                    '#ff6b6b',
                    '#4ecdc4',
                    '#feca57',
                    '#48dbfb',
                    '#9b59b6'
                ],
                borderColor: '#fff',
                borderWidth: 3,
                hoverOffset: 2,
                hoverBorderColor: '#34495e'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                animateRotate: true,
                animateScale: true,
                duration: 1800,
                easing: 'linear'
            },
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        font: {
                            size: 13,
                            weight: '600'
                        },
                        color: '#2c3e50',
                        padding: 15
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(44, 62, 80, 0.9)',
                    titleColor: '#ecf0f1',
                    bodyColor: '#ecf0f1',
                    borderColor: 'rgba(0, 0, 0, 0.3)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed !== null) {
                                label += new Intl.NumberFormat('vi-VN').format(context.parsed) + ' sản phẩm';
                            }
                            return label;
                        }
                    }
                },
                datalabels: {
                    color: '#fff',
                    formatter: (value, context) => {
                        const total = context.chart.data.datasets[0].data.reduce((acc, current) => acc + current, 0);
                        const percentage = ((value / total) * 100).toFixed(1) + '%';
                        // Optionally, return a custom string if you want to include name/value directly
                        // return `${context.chart.data.labels[context.dataIndex]}\n${percentage}`;
                        return percentage; // Just show percentage for clarity
                    },
                    font: {
                        weight: 'bold',
                        size: 13
                    },
                    anchor: 'end',
                    align: 'start',
                    offset: 10,
                    // Nếu bạn muốn hiển thị tên và số lượng bên ngoài, cần tinh chỉnh thêm phức tạp hoặc dùng plugin chuyên biệt
                    // Phần code listeners.afterDraw đã được loại bỏ để tránh phức tạp và đảm bảo tính ổn định
                    // vì nó có thể không hoạt động tốt với mọi bố cục.
                    // Vui lòng dựa vào tooltip và legend để hiển thị thông tin chi tiết.
                }
            }
        }
    });

    // Ripple effect cho các stat-card
    document.querySelectorAll('.clickable-card').forEach(card => {
        card.addEventListener('click', function(e) {
            // Tạo hiệu ứng ripple
            const ripple = document.createElement('span');
            ripple.classList.add('ripple');
            this.appendChild(ripple);

            const size = Math.max(this.offsetWidth, this.offsetHeight);
            const x = e.clientX - this.getBoundingClientRect().left - size / 2;
            const y = e.clientY - this.getBoundingClientRect().top - size / 2;

            ripple.style.width = ripple.style.height = `${size}px`;
            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;

            ripple.onanimationend = () => {
                ripple.remove();
            };

            // Chuyển hướng trang
            const url = this.dataset.url;
            if (url) {
                window.location.href = url;
            }
        });
    });

</script>
@endsection