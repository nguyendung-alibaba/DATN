@extends('client.layouts.app')

@section('title', 'Tài khoản của tôi')

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item active">Tài khoản của tôi</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Sidebar Menu -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="user-profile-header text-center p-4 bg-primary text-white">
                        <div class="avatar mb-3">
                            <img src="https://via.placeholder.com/80x80" alt="Avatar" class="rounded-circle border border-white" width="80" height="80">
                        </div>
                        <h5 class="mb-1">Nguyễn Văn A</h5>
                        <small class="opacity-75">Khách hàng thân thiết</small>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="#profile" class="list-group-item list-group-item-action active" data-tab="profile">
                            <i class="fas fa-user me-2"></i>
                            Thông tin cá nhân
                        </a>
                        <a href="#orders" class="list-group-item list-group-item-action" data-tab="orders">
                            <i class="fas fa-shopping-bag me-2"></i>
                            Đơn hàng của tôi
                        </a>
                        <a href="#addresses" class="list-group-item list-group-item-action" data-tab="addresses">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Sổ địa chỉ
                        </a>
                        <a href="#wishlist" class="list-group-item list-group-item-action" data-tab="wishlist">
                            <i class="fas fa-heart me-2"></i>
                            Sản phẩm yêu thích
                        </a>
                        <a href="#loyalty" class="list-group-item list-group-item-action" data-tab="loyalty">
                            <i class="fas fa-star me-2"></i>
                            Điểm tích lũy
                        </a>
                        <a href="#settings" class="list-group-item list-group-item-action" data-tab="settings">
                            <i class="fas fa-cog me-2"></i>
                            Cài đặt
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Profile Tab -->
            <div class="tab-content" id="profile">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user me-2"></i>
                            Thông tin cá nhân
                        </h5>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Họ và tên *</label>
                                    <input type="text" class="form-control" value="Nguyễn Văn A">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" class="form-control" value="nguyenvana@email.com">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Số điện thoại *</label>
                                    <input type="tel" class="form-control" value="0987654321">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Ngày sinh</label>
                                    <input type="date" class="form-control" value="1990-01-01">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Giới tính</label>
                                    <select class="form-select">
                                        <option value="male" selected>Nam</option>
                                        <option value="female">Nữ</option>
                                        <option value="other">Khác</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nghề nghiệp</label>
                                    <input type="text" class="form-control" value="Kỹ sư phần mềm">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Cập nhật thông tin
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Orders Tab -->
            <div class="tab-content d-none" id="orders">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-shopping-bag me-2"></i>
                            Đơn hàng của tôi
                        </h5>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-primary btn-sm active">Tất cả</button>
                            <button type="button" class="btn btn-outline-primary btn-sm">Chờ xác nhận</button>
                            <button type="button" class="btn btn-outline-primary btn-sm">Đang giao</button>
                            <button type="button" class="btn btn-outline-primary btn-sm">Hoàn thành</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Sample Order -->
                        <div class="order-item border rounded p-3 mb-3">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="https://via.placeholder.com/80x80" alt="Product" class="img-fluid rounded">
                                </div>
                                <div class="col-md-6">
                                    <h6 class="mb-1">iPhone 15 Pro Max 256GB</h6>
                                    <small class="text-muted">Đơn hàng: #DH001234</small><br>
                                    <small class="text-muted">Ngày đặt: 15/07/2024</small>
                                </div>
                                <div class="col-md-2 text-center">
                                    <span class="badge bg-success">Hoàn thành</span>
                                </div>
                                <div class="col-md-2 text-end">
                                    <div class="fw-bold text-primary">29.990.000₫</div>
                                    <button class="btn btn-outline-primary btn-sm mt-1">Chi tiết</button>
                                </div>
                            </div>
                        </div>

                        <div class="order-item border rounded p-3 mb-3">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="https://via.placeholder.com/80x80" alt="Product" class="img-fluid rounded">
                                </div>
                                <div class="col-md-6">
                                    <h6 class="mb-1">Samsung Galaxy S24 Ultra</h6>
                                    <small class="text-muted">Đơn hàng: #DH001235</small><br>
                                    <small class="text-muted">Ngày đặt: 20/07/2024</small>
                                </div>
                                <div class="col-md-2 text-center">
                                    <span class="badge bg-warning">Đang giao</span>
                                </div>
                                <div class="col-md-2 text-end">
                                    <div class="fw-bold text-primary">24.990.000₫</div>
                                    <button class="btn btn-outline-primary btn-sm mt-1">Theo dõi</button>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button class="btn btn-outline-primary">Xem thêm đơn hàng</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Addresses Tab -->
            <div class="tab-content d-none" id="addresses">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Sổ địa chỉ
                        </h5>
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i>
                            Thêm địa chỉ mới
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card border">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="mb-0">Địa chỉ nhà riêng</h6>
                                            <span class="badge bg-primary">Mặc định</span>
                                        </div>
                                        <p class="text-muted mb-2">
                                            <strong>Nguyễn Văn A</strong><br>
                                            123 Đường ABC, Phường XYZ<br>
                                            Quận 1, TP. Hồ Chí Minh<br>
                                            <i class="fas fa-phone me-1"></i> 0987654321
                                        </p>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary">Sửa</button>
                                            <button class="btn btn-outline-danger">Xóa</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card border">
                                    <div class="card-body">
                                        <h6 class="mb-2">Địa chỉ công ty</h6>
                                        <p class="text-muted mb-2">
                                            <strong>Nguyễn Văn A</strong><br>
                                            456 Đường DEF, Phường GHI<br>
                                            Quận 3, TP. Hồ Chí Minh<br>
                                            <i class="fas fa-phone me-1"></i> 0123456789
                                        </p>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary">Sửa</button>
                                            <button class="btn btn-outline-danger">Xóa</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Wishlist Tab -->
            <div class="tab-content d-none" id="wishlist">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-heart me-2"></i>
                            Sản phẩm yêu thích (3)
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="card border">
                                    <img src="https://via.placeholder.com/200x150" class="card-img-top" alt="Product">
                                    <div class="card-body p-3">
                                        <h6 class="card-title">iPhone 15 Pro</h6>
                                        <p class="text-primary fw-bold">25.990.000₫</p>
                                        <div class="btn-group w-100">
                                            <button class="btn btn-primary btn-sm">Mua ngay</button>
                                            <button class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card border">
                                    <img src="https://via.placeholder.com/200x150" class="card-img-top" alt="Product">
                                    <div class="card-body p-3">
                                        <h6 class="card-title">Samsung Galaxy S24</h6>
                                        <p class="text-primary fw-bold">19.990.000₫</p>
                                        <div class="btn-group w-100">
                                            <button class="btn btn-primary btn-sm">Mua ngay</button>
                                            <button class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card border">
                                    <img src="https://via.placeholder.com/200x150" class="card-img-top" alt="Product">
                                    <div class="card-body p-3">
                                        <h6 class="card-title">Xiaomi 14 Ultra</h6>
                                        <p class="text-primary fw-bold">22.990.000₫</p>
                                        <div class="btn-group w-100">
                                            <button class="btn btn-primary btn-sm">Mua ngay</button>
                                            <button class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loyalty Tab -->
            <div class="tab-content d-none" id="loyalty">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-star me-2"></i>
                            Điểm tích lũy & Ưu đãi
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-primary text-white rounded">
                                    <i class="fas fa-coins fa-2x mb-2"></i>
                                    <h4>12,450</h4>
                                    <small>Điểm tích lũy</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-success text-white rounded">
                                    <i class="fas fa-trophy fa-2x mb-2"></i>
                                    <h4>Vàng</h4>
                                    <small>Hạng thành viên</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-warning text-white rounded">
                                    <i class="fas fa-gift fa-2x mb-2"></i>
                                    <h4>3</h4>
                                    <small>Voucher khả dụng</small>
                                </div>
                            </div>
                        </div>

                        <h6>Voucher của tôi</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h6 class="text-primary">Giảm 500.000₫</h6>
                                        <p class="small mb-2">Cho đơn hàng từ 10.000.000₫</p>
                                        <small class="text-muted">HSD: 31/12/2024</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card border-success">
                                    <div class="card-body">
                                        <h6 class="text-success">Freeship toàn quốc</h6>
                                        <p class="small mb-2">Cho tất cả đơn hàng</p>
                                        <small class="text-muted">HSD: 15/08/2024</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Settings Tab -->
            <div class="tab-content d-none" id="settings">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-cog me-2"></i>
                            Cài đặt tài khoản
                        </h5>
                    </div>
                    <div class="card-body">
                        <h6>Đổi mật khẩu</h6>
                        <form class="mb-4">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Mật khẩu hiện tại</label>
                                    <input type="password" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mật khẩu mới</label>
                                    <input type="password" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Xác nhận mật khẩu mới</label>
                                    <input type="password" class="form-control">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Đổi mật khẩu</button>
                        </form>

                        <hr>

                        <h6>Cài đặt thông báo</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" checked>
                            <label class="form-check-label">
                                Nhận thông báo qua email về đơn hàng
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" checked>
                            <label class="form-check-label">
                                Nhận thông báo về khuyến mãi
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox">
                            <label class="form-check-label">
                                Nhận tin tức sản phẩm mới
                            </label>
                        </div>
                        <button class="btn btn-primary">Lưu cài đặt</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.user-profile-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.list-group-item-action.active {
    background-color: #007bff;
    border-color: #007bff;
    color: white;
}

.order-item {
    transition: all 0.3s ease;
}

.order-item:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transform: translateY(-1px);
}

.card {
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.tab-content {
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching functionality
    const tabLinks = document.querySelectorAll('[data-tab]');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all links
            tabLinks.forEach(l => l.classList.remove('active'));
            
            // Add active class to clicked link
            this.classList.add('active');
            
            // Hide all tab contents
            tabContents.forEach(content => content.classList.add('d-none'));
            
            // Show selected tab content
            const targetTab = this.getAttribute('data-tab');
            document.getElementById(targetTab).classList.remove('d-none');
        });
    });
});
</script>
@endsection