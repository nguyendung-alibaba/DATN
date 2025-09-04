@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="fw-bold text-dark mb-1">
                        <i class="fas fa-user-circle text-primary me-2"></i>
                        Tài khoản của tôi
                    </h2>
                    <p class="text-muted mb-0">Quản lý thông tin cá nhân và bảo mật tài khoản</p>
                </div>
                <div class="text-end">
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>
                        Cập nhật lần cuối: {{ auth()->user()->updated_at->format('d/m/Y H:i') }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Profile Card -->
        <div class="col-lg-8 col-md-7 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-gradient-primary text-white border-0 py-3">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-id-card me-2"></i>
                        Thông tin cá nhân
                    </h5>
                </div>
                <div class="card-body p-4">
                    <!-- User Avatar Section -->
                    <div class="text-center mb-4">
                        <div class="avatar-wrapper position-relative d-inline-block">
                            <div class="avatar bg-gradient-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                 style="width: 80px; height: 80px; font-size: 2rem;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="position-absolute bottom-0 end-0 bg-success rounded-circle border border-white" 
                                 style="width: 20px; height: 20px;" title="Trực tuyến">
                            </div>
                        </div>
                        <h4 class="mt-3 mb-1 fw-bold text-dark">{{ auth()->user()->name }}</h4>
                        <p class="text-muted mb-0">
                            @if(auth()->user()->role === 'admin')
                                <i class="fas fa-crown text-warning me-1"></i>
                                Quản trị viên hệ thống
                            @else
                                <i class="fas fa-user text-info me-1"></i>
                                Thành viên
                            @endif
                        </p>
                    </div>

                    <!-- User Details -->
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="info-item p-3 bg-light rounded-3 border-start border-4 border-primary">
                                <div class="d-flex align-items-center">
                                    <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="fas fa-user text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <label class="form-label text-muted mb-1 small fw-semibold">TÊN HIỂN THỊ</label>
                                        <p class="mb-0 fw-bold text-dark">{{ auth()->user()->name }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="info-item p-3 bg-light rounded-3 border-start border-4 border-success">
                                <div class="d-flex align-items-center">
                                    <div class="icon-wrapper bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="fas fa-envelope text-success"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <label class="form-label text-muted mb-1 small fw-semibold">ĐỊA CHỈ EMAIL</label>
                                        <p class="mb-0 fw-bold text-dark">{{ auth()->user()->email }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="info-item p-3 bg-light rounded-3 border-start border-4 border-warning">
                                <div class="d-flex align-items-center">
                                    <div class="icon-wrapper bg-warning bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="fas fa-shield-alt text-warning"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <label class="form-label text-muted mb-1 small fw-semibold">VAI TRÒ HỆ THỐNG</label>
                                        <div>
                                            @if(auth()->user()->role === 'admin')
                                                <span class="badge bg-gradient-danger px-3 py-2 fw-semibold">
                                                    <i class="fas fa-crown me-1"></i>
                                                    Quản trị viên
                                                </span>
                                            @else
                                                <span class="badge bg-gradient-success px-3 py-2 fw-semibold">
                                                    <i class="fas fa-user me-1"></i>
                                                    Khách hàng
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Card -->
        <div class="col-lg-4 col-md-5 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-gradient-secondary text-white border-0 py-3">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-cogs me-2"></i>
                        Thao tác
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-grid gap-3">
                        <a href="{{ route('account.edit') }}" class="btn btn-outline-primary btn-lg rounded-3 position-relative">
                            <i class="fas fa-edit me-2"></i>
                            <span class="fw-semibold">Chỉnh sửa thông tin</span>
                            <div class="position-absolute top-50 end-0 translate-middle-y me-3">
                                <i class="fas fa-chevron-right text-muted"></i>
                            </div>
                        </a>
                        
                        <a href="{{ route('account.password') }}" class="btn btn-outline-warning btn-lg rounded-3 position-relative">
                            <i class="fas fa-key me-2"></i>
                            <span class="fw-semibold">Đổi mật khẩu</span>
                            <div class="position-absolute top-50 end-0 translate-middle-y me-3">
                                <i class="fas fa-chevron-right text-muted"></i>
                            </div>
                        </a>
                    </div>

                    <hr class="my-4">

                    <!-- Quick Stats -->
                    <div class="text-center">
                        <h6 class="text-muted fw-semibold mb-3">Tình trạng</h6>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="bg-success bg-opacity-10 rounded-3 p-3">
                                    <div class="text-success fw-bold fs-5">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <small class="text-muted fw-semibold">Đã xác thực</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Info -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="fw-bold mb-2">
                                <i class="fas fa-info-circle text-info me-2"></i>
                                Thông tin bổ sung
                            </h6>
                            <p class="text-muted mb-0">
                                Tài khoản được tạo vào {{ auth()->user()->created_at->format('d/m/Y') }} 
                                và đã được cập nhật {{ auth()->user()->updated_at->diffForHumans() }}.
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <small class="text-muted">
                                <i class="fas fa-calendar-alt me-1"></i>
                                ID: #{{ auth()->user()->id }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-secondary {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
}

.bg-gradient-danger {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
}

.bg-gradient-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
}

.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

.info-item {
    transition: all 0.3s ease;
}

.info-item:hover {
    transform: translateX(5px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.avatar {
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}

.avatar:hover {
    transform: scale(1.05);
}

@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem !important;
    }
    
    .info-item {
        margin-bottom: 1rem;
    }
}
</style>
@endsection