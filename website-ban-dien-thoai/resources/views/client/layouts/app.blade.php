<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SmartPhone Pro - Latest iPhones & Samsung')</title>

    <!-- SEO -->
    <meta name="description" content="SmartPhone Pro - Cửa hàng điện thoại iPhone, Samsung và phụ kiện chính hãng.">
    <meta name="keywords" content="SmartPhone, iPhone, Samsung, Điện thoại, Phụ kiện">
    <meta name="author" content="SmartPhone Pro">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">

    @stack('styles')
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <div class="navbar-brand-icon">SP</div>
                <span class="fw-bold fs-4">SmartPhone Pro</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">iPhone</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Samsung</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Accessories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Support</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center">
                    <!-- Search (Desktop) -->
                    <form class="d-flex me-3 d-none d-md-flex" action="{{ route('search') }}" method="GET">
                        <div class="input-group">
                            <input class="form-control" type="search" name="query" placeholder="Search phones..." style="width: 250px;">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>

                    <!-- Wishlist -->
                    <a href="#" class="btn btn-outline-secondary me-2">
                        <i class="bi bi-heart"></i>
                    </a>

                    <!-- Cart -->
                    <a href="#" class="btn btn-outline-secondary position-relative">
                        <i class="bi bi-cart3"></i>
                        <span class="cart-badge">{{ $cartCount ?? 0 }}</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    @if(session('success'))
    <div class="container mt-4" >
        <div class="alert alert-success" >
            {{ session('success') }}
        </div>
    </div>
    @endif
    @if(session('success'))
    <div class="alert alert-success mt-3 container">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger mt-3 container">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <main>
        @yield('content')
    </main>



    <!-- Footer -->
    <footer class="bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row">
                <!-- Logo & Intro -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="navbar-brand-icon">SP</div>
                        <span class="fw-bold fs-5">SmartPhone Pro</span>
                    </div>
                    <p class="text-muted">Your trusted destination for the latest smartphones and mobile technology.</p>
                </div>

                <!-- Products -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-3">Products</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-muted text-decoration-none">iPhone</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Samsung Galaxy</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Accessories</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Refurbished</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-3">Support</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-muted text-decoration-none">Contact Us</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Shipping Info</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Returns</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Warranty</a></li>
                    </ul>
                </div>

                <!-- Company -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-3">Company</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-muted text-decoration-none">About Us</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Careers</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Privacy Policy</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Terms of Service</a></li>
                    </ul>
                </div>
            </div>

            <hr class="my-4">
            <div class="text-center">
                <p class="text-muted mb-0">&copy; {{ date('Y') }} SmartPhone Pro. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
@if (session('success'))
    <div id="toast-success" style="
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 250px;
    ">
        <div class="alert alert-success mb-0">
            {{ session('success') }}
        </div>
    </div>
    <script>
        setTimeout(function() {
            let toast = document.getElementById('toast-success');
            if(toast) toast.style.display = 'none';
        }, 3000); // 3 giây
    </script>
@endif





</html>