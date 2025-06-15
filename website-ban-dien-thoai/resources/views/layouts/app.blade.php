<!DOCTYPE html>
<html lang="vi">
<<<<<<< HEAD
=======

>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Trang quản trị')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<<<<<<< HEAD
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
=======
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #f1f3f5;
        }

        .navbar {
            margin-bottom: 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar {
            min-width: 250px;
            max-width: 250px;
            background: linear-gradient(to bottom, #1e1f26, #2d2f36);
            color: #fff;
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .sidebar h4 {
            font-weight: 700;
            color: #ffc107;
            margin-bottom: 2rem;
        }

        .sidebar a {
            color: #cfd3dc;
            text-decoration: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            display: flex;
            align-items: center;
            transition: background 0.3s, color 0.3s;
        }

        .sidebar a i {
            margin-right: 0.75rem;
            font-size: 1.2rem;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #ffc107;
            color: #1e1f26;
        }

        .content {
            padding: 2rem;
            background: #fff;
            border-radius: 16px;
            margin: 2rem;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
        }

        .nav-link button {
            color: inherit;
        }
    </style>
    @yield('css')
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-warning" href="/admin">Admin Panel</a>
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Thông báo</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Tài khoản</a></li>
<<<<<<< HEAD
                </ul>
            </div>
        </div>
    </nav>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3">
            <h4 class="mb-4">Quản trị</h4>
=======

                    @auth
                    <li class="nav-item d-flex align-items-center">
                        <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                            @csrf
                            <button class="nav-link btn btn-link text-warning text-decoration-none" type="submit" style="padding: 0.5rem 1rem;" onclick="return confirm('Bạn có chắc chắn muốn đăng xuất?')">Đăng xuất</button>
                        </form>
                    </li>
                    @endauth

                    @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Đăng ký</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Đăng nhập</a></li>
                    @endguest

                    <li class="nav-item"><a class="nav-link" href="#">Liên hệ</a></li>
                </ul>

            </div>
        </div>
    </nav>

    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar">
            <h4>QUẢN TRỊ</h4>
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a class="nav-link @if(request()->is('admin')) active @endif" href="/admin">
                        <i class="bi bi-house"></i> Tổng quan
                    </a>
                </li>
                <li class="nav-item mb-2">
<<<<<<< HEAD
                    <a class="nav-link @if(request()->is('admin/taikhoan*')) active @endif" href="/admin/taikhoan">
=======
                    <a class="nav-link" href="#">
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
                        <i class="bi bi-person-badge"></i> Quản lý Tài khoản
                    </a>
                </li>
                <li class="nav-item mb-2">
<<<<<<< HEAD
                    <a class="nav-link href="{{ Route('sanpham.index') }}">
=======
                    <a class="nav-link @if(request()->is('sanpham*')) active @endif" href="{{ route('sanpham.index') }}">
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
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
<<<<<<< HEAD
=======

>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
        <!-- Main Content -->
        <div class="content flex-grow-1">
            @yield('content')
        </div>
    </div>
<<<<<<< HEAD
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('js')
</body>
</html>
=======

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('js')
</body>

</html>
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
