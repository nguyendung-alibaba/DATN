@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
@section('styles')
<style>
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

    .stat-card.primary::before { background: var(--primary-gradient); }
    .stat-card.success::before { background: var(--success-gradient); }
    .stat-card.warning::before { background: var(--warning-gradient); }
    .stat-card.info::before { background: var(--info-gradient); }
    .stat-card.danger::before { background: var(--danger-gradient); }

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

    .chart-container {
        position: relative;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.5);
        border-radius: 15px;
        margin-top: 1rem;
    }

    canvas {
        max-height: 350px;
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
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

    .icon-wrapper.primary { background: linear-gradient(135deg, #667eea, #764ba2); }
    .icon-wrapper.success { background: linear-gradient(135deg, #4facfe, #00f2fe); }
    .icon-wrapper.warning { background: linear-gradient(135deg, #fa709a, #fee140); }
    .icon-wrapper.info { background: linear-gradient(135deg, #a8edea, #fed6e3); }

    .pulse-animation {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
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
    }
</style>
@endsection

<div class="container-fluid dashboard-container">
    <h1 class="dashboard-title">Dashboard Quản trị</h1>

    {{-- DANH SÁCH CẦN LÀM --}}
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

    {{-- PHÂN TÍCH BÁN HÀNG --}}
    <div class="modern-card">
        <div class="card-body">
            <h5 class="card-title-modern">
                📊 Phân tích bán hàng
                <span class="modern-badge">Thống kê</span>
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

    {{-- BIỂU ĐỒ DOANH THU --}}
    <div class="modern-card">
        <div class="card-body">
            <h5 class="card-title-modern">
                📈 Doanh thu theo tháng
                <span class="modern-badge">Biểu đồ</span>
            </h5>
            <div class="chart-container">
                <canvas id="doanhThuChart" height="120"></canvas>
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
                <canvas id="topSanPhamChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Biểu đồ doanh thu
    const ctx = document.getElementById('doanhThuChart').getContext('2d');

    const labels = @json(array_keys($doanhThuTheoThang->toArray()));
    const data = @json(array_values($doanhThuTheoThang->toArray()));

    const doanhThuChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Doanh thu (VND)',
                data: data,
                backgroundColor: 'rgba(102, 126, 234, 0.8)',
                borderColor: 'rgba(102, 126, 234, 1)',
                borderWidth: 2,
                borderRadius: 12,
                borderSkipped: false,
                barThickness: 40,
                shadowOffsetX: 0,
                shadowOffsetY: 4,
                shadowBlur: 8,
                shadowColor: 'rgba(0, 0, 0, 0.1)'
            }]
        },
        options: {
            responsive: true,
            animation: {
                duration: 2000,
                easing: 'easeInOutQuart'
            },
            plugins: {
                legend: { 
                    display: false 
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(102, 126, 234, 1)',
                    borderWidth: 1,
                    cornerRadius: 8,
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
                        return new Intl.NumberFormat('vi-VN').format(value) + '₫';
                    },
                    font: {
                        weight: 'bold',
                        size: 11
                    },
                    color: '#2c3e50'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        borderDash: [5, 5]
                    },
                    ticks: {
                        color: '#7f8c8d',
                        font: {
                            weight: '500'
                        },
                        callback: value => new Intl.NumberFormat('vi-VN').format(value) + '₫'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#7f8c8d',
                        font: {
                            weight: '500'
                        }
                    }
                }
            }
        },
        plugins: []
    });

    // Biểu đồ sản phẩm bán chạy
    const ctxTop = document.getElementById('topSanPhamChart').getContext('2d');
    new Chart(ctxTop, {
        type: 'doughnut',
        data: {
            labels: @json($labelsTopSp),
            datasets: [{
                label: 'Số lượng bán',
                data: @json($dataTopSp),
                backgroundColor: [
                    'rgba(102, 126, 234, 0.8)',
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(255, 206, 86, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(153, 102, 255, 0.8)'
                ],
                borderColor: [
                    'rgba(102, 126, 234, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 3,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            cutout: '60%',
            animation: {
                duration: 2000,
                easing: 'easeInOutQuart'
            },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            size: 12,
                            weight: '500'
                        },
                        color: '#2c3e50'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(102, 126, 234, 1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return '🏆 ' + context.label + ': ' + context.parsed + ' sản phẩm';
                        }
                    }
                }
            }
        }
    });

    // Thêm hiệu ứng hover cho các card
    document.querySelectorAll('.stat-card, .analysis-stat').forEach(card => {
        card.addEventListener('mouseenter', function() {
            if (!this.classList.contains('clickable-card')) {
                this.style.transform = 'translateY(-5px) scale(1.02)';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            if (!this.classList.contains('clickable-card')) {
                this.style.transform = 'translateY(0) scale(1)';
            }
        });
    });

    // Xử lý click cho các card có thể nhấn
    document.querySelectorAll('.clickable-card').forEach(card => {
        card.addEventListener('click', function() {
            const url = this.getAttribute('data-url');
            const status = this.getAttribute('data-status');
            
            if (url) {
                // Thêm hiệu ứng loading
                this.style.opacity = '0.7';
                this.style.pointerEvents = 'none';
                
                // Chuyển hướng đến trang đơn hàng với filter
                window.location.href = url;
            }
        });

        // Thêm hiệu ứng ripple khi click
        card.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });

    // Thêm animation cho số liệu
    function animateNumbers() {
        const numbers = document.querySelectorAll('.stat-number, .analysis-number');
        numbers.forEach(number => {
            const finalValue = parseInt(number.textContent.replace(/[^\d]/g, ''));
            if (finalValue > 0) {
                let currentValue = 0;
                const increment = finalValue / 50;
                const timer = setInterval(() => {
                    currentValue += increment;
                    if (currentValue >= finalValue) {
                        currentValue = finalValue;
                        clearInterval(timer);
                    }
                    const formattedValue = number.textContent.includes('₫') ? 
                        new Intl.NumberFormat('vi-VN').format(Math.floor(currentValue)) + '₫' :
                        number.textContent.includes('%') ?
                        currentValue.toFixed(2) + '%' :
                        Math.floor(currentValue).toString();
                    number.textContent = formattedValue;
                }, 20);
            }
        });
    }

    // Chạy animation khi trang load
    window.addEventListener('load', animateNumbers);
</script>
@endsection