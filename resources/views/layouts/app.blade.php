<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Trang quản trị')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { min-height: 100vh; background: #f8f9fa; }
        .sidebar {
            min-width: 230px;
            max-width: 230px;
            background: #343a40;
            color: #fff;
            min-height: 100vh;
        }
        .sidebar a { color: #fff; text-decoration: none; }
        .sidebar a.active, .sidebar a:hover {
            background: #495057;
            color: #ffc107;
        }
        .content { padding: 2rem; }
        .navbar { margin-bottom: 0; }
    </style>
    @yield('css')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="/admin">Admin Panel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Thông báo</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Tài khoản</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3">
            <h4 class="mb-4">Quản trị</h4>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a class="nav-link @if(request()->is('admin')) active @endif" href="/admin">
                        <i class="bi bi-house"></i> Tổng quan
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link @if(request()->is('admin/taikhoan*')) active @endif" href="/admin/taikhoan">
                        <i class="bi bi-person-badge"></i> Quản lý Tài khoản
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link @if(request()->is('admin/sanpham*')) active @endif" href="/admin/sanpham">
                        <i class="bi bi-box-seam"></i> Quản lý Sản phẩm
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link @if(request()->is('admin/donhang*')) active @endif" href="/admin/donhang">
                        <i class="bi bi-cart"></i> Quản lý Đơn hàng
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link @if(request()->is('admin/danhmuc*')) active @endif" href="/admin/danhmuc">
                        <i class="bi bi-tags"></i> Quản lý Danh mục
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link @if(request()->is('admin/khachhang*')) active @endif" href="/admin/khachhang">
                        <i class="bi bi-people"></i> Quản lý Khách hàng
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link @if(request()->is('admin/voucher*')) active @endif" href="/admin/voucher">
                        <i class="bi bi-ticket"></i> Quản lý Voucher
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link @if(request()->is('admin/baocao*')) active @endif" href="/admin/baocao">
                        <i class="bi bi-bar-chart"></i> Thống kê & Báo cáo
                    </a>
                </li>
            </ul>
        </div>
        <!-- Main Content -->
        <div class="content flex-grow-1">
            @yield('content')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('js')
</body>
</html>
