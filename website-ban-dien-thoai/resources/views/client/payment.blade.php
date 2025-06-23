@extends('client.layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="checkout-header mb-4">
                <div class="d-flex align-items-center">
                    <div class="checkout-icon me-3">
                        <i class="fas fa-money-check-alt"></i>
                    </div>
                    <div>
                        <h2 class="mb-0 text-white fw-bold">Xác nhận thanh toán</h2>
                        <p class="text-white-75 mb-0">Hoàn tất đơn hàng của bạn</p>
                    </div>
                </div>
            </div>

            {{-- Hiển thị lỗi --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show custom-alert" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-7 mb-4">
                    <div class="card order-summary-card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0 d-flex align-items-center">
                                <i class="fas fa-receipt me-2"></i>
                                Thông tin đơn hàng của bạn
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            @if ($gioHang && $gioHang->chiTiet->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0 modern-table">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="border-0 ps-4">Sản phẩm</th>
                                                <th class="border-0 text-center">Giá</th>
                                                <th class="border-0 text-center">Số lượng</th>
                                                <th class="border-0 text-end pe-4">Thành tiền</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($gioHang->chiTiet as $ct)
                                                <tr class="product-row">
                                                    <td class="ps-4 py-3">
                                                        <div class="product-info">
                                                            <h6 class="mb-0 fw-semibold">{{ $ct->sanPham->ten_san_pham ?? 'Không xác định' }}</h6>
                                                        </div>
                                                    </td>
                                                    <td class="text-center py-3">
                                                        <span class="price-text">{{ number_format($ct->don_gia) }}₫</span>
                                                    </td>
                                                    <td class="text-center py-3">
                                                        <span class="quantity-badge">{{ $ct->so_luong }}</span>
                                                    </td>
                                                    <td class="text-end pe-4 py-3">
                                                        <span class="total-price fw-bold">{{ number_format($ct->don_gia * $ct->so_luong) }}₫</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="empty-cart text-center py-5">
                                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Không có sản phẩm nào trong giỏ hàng</h5>
                                    <a href="{{ route('home') }}" class="btn btn-primary mt-2">
                                        <i class="fas fa-arrow-left me-2"></i>Tiếp tục mua sắm
                                    </a>
                                </div>
                            @endif
                        </div>
                        <div class="card-footer bg-light">
                            <div class="d-flex justify-content-between align-items-center py-2">
                                <span class="text-muted">Tạm tính:</span>
                                <span class="fw-semibold text-dark">{{ number_format($tongTien) }}₫</span>
                            </div>
                            @if ($giamGia > 0)
                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <span class="text-muted">Giảm giá:</span>
                                    <span class="fw-semibold text-danger">-{{ number_format($giamGia) }}₫</span>
                                </div>
                            @endif
                            <hr class="my-2">
                            <div class="d-flex justify-content-between align-items-center py-2">
                                <span class="fs-5 fw-bold text-primary">Tổng cộng:</span>
                                <span class="fs-4 fw-bold text-danger">{{ number_format($thanhToan) }}₫</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 mb-4">
                    <div class="card shipping-payment-card shadow">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0 d-flex align-items-center">
                                <i class="fas fa-truck me-2"></i>
                                Thông tin giao hàng & Thanh toán
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('checkout.process') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="ten_nguoi_nhan" class="form-label fw-semibold">Tên người nhận <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" name="ten_nguoi_nhan" id="ten_nguoi_nhan" class="form-control" required value="{{ old('ten_nguoi_nhan', Auth::user()->name) }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="so_dien_thoai" class="form-label fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="tel" name="so_dien_thoai" id="so_dien_thoai" class="form-control" required value="{{ old('so_dien_thoai') }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="dia_chi" class="form-label fw-semibold">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                        <textarea name="dia_chi" id="dia_chi" rows="3" class="form-control" required placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố">{{ old('dia_chi') }}</textarea>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Phương thức thanh toán <span class="text-danger">*</span></label>
                                    <div class="form-check payment-option p-3 mb-2 rounded border">
                                        <input class="form-check-input mt-2" type="radio" name="phuong_thuc" id="cod" value="cod" checked>
                                        <label class="form-check-label d-flex align-items-center" for="cod">
                                            <i class="fas fa-truck-loading me-2 fs-5 text-success"></i>
                                            <div>
                                                <strong class="d-block">Thanh toán khi nhận hàng (COD)</strong>
                                                <small class="text-muted">An toàn và tiện lợi.</small>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="form-check payment-option p-3 rounded border">
                                        <input class="form-check-input mt-2" type="radio" name="phuong_thuc" id="bank" value="bank">
                                        <label class="form-check-label d-flex align-items-center" for="bank">
                                            <i class="fas fa-university me-2 fs-5 text-info"></i>
                                            <div>
                                                <strong class="d-block">Chuyển khoản ngân hàng</strong>
                                                <small class="text-muted">Chuyển khoản trực tiếp qua ngân hàng.</small>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success btn-lg confirm-order-btn">
                                        <i class="fas fa-check-circle me-2"></i> Xác nhận đặt hàng
                                    </button>
                                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary btn-lg back-to-cart-btn">
                                        <i class="fas fa-arrow-left me-2"></i> Quay lại giỏ hàng
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f4f7f6; /* Light background for the page */
    }

    .checkout-header {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); /* Blue gradient */
        padding: 2.5rem;
        border-radius: 20px; /* More rounded corners */
        color: white;
        margin-bottom: 2.5rem;
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2); /* Stronger shadow */
    }

    .checkout-icon {
        width: 70px; /* Slightly larger icon */
        height: 70px;
        background: rgba(255, 255, 255, 0.25); /* More visible background for icon */
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem; /* Larger icon font size */
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .custom-alert {
        border: none;
        border-radius: 12px; /* Rounded alert corners */
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
    }

    .order-summary-card,
    .shipping-payment-card {
        border: none;
        border-radius: 18px; /* Consistent rounded corners for cards */
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); /* Subtle shadow for cards */
    }

    .order-summary-card:hover,
    .shipping-payment-card:hover {
        transform: translateY(-3px); /* Lift cards on hover */
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15); /* Enhanced shadow on hover */
    }

    .card-header {
        border-bottom: none; /* Remove default border */
        padding: 1.5rem;
        font-size: 1.1rem;
        font-weight: 600;
        border-top-left-radius: 18px; /* Match card border-radius */
        border-top-right-radius: 18px;
    }

    .order-summary-card .card-header {
        background: linear-gradient(135deg, #0d6efd 0%, #004085 100%); /* Primary blue gradient */
    }

    .shipping-payment-card .card-header {
        background: linear-gradient(135deg, #198754 0%, #0f5132 100%); /* Success green gradient */
    }

    .modern-table {
        font-size: 0.9rem; /* Slightly smaller font for table */
    }

    .product-row {
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .product-row:hover {
        background-color: #e9f7ff; /* Light blue on hover */
        transform: scale(1.01); /* Slight zoom effect */
    }

    .price-text {
        color: #495057; /* Darker gray for price */
        font-weight: 500;
    }

    .quantity-badge {
        background: #6c757d; /* Darker gray for quantity */
        color: white;
        padding: 5px 14px; /* Slightly larger padding */
        border-radius: 25px; /* More pill-shaped */
        font-size: 0.8rem;
        font-weight: 700; /* Bolder quantity */
    }

    .total-price {
        color: #dc3545; /* Bootstrap danger color for total price */
        font-size: 1.15rem; /* Slightly larger */
    }

    .card-footer {
        background-color: #f8f9fa; /* Lighter footer background */
        border-top: 1px solid #e9ecef;
        border-bottom-left-radius: 18px;
        border-bottom-right-radius: 18px;
        padding: 1.5rem;
    }

    .form-label {
        font-size: 0.95rem;
        color: #343a40; /* Darker label color */
    }

    .input-group-text {
        background-color: #e9ecef; /* Light gray for input group icon background */
        border-right: none;
        color: #495057;
        border-radius: 0.375rem 0 0 0.375rem; /* Match form control border radius */
    }

    .form-control {
        border-left: none;
        border-radius: 0 0.375rem 0.375rem 0; /* Match input group */
    }

    .form-control:focus {
        border-color: #86b7fe; /* Bootstrap primary focus color */
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    .payment-option {
        cursor: pointer;
        transition: all 0.2s ease;
        border-color: #dee2e6 !important; /* Default border color */
    }

    .payment-option:hover {
        background-color: #f0f3f5; /* Light hover effect */
    }

    .payment-option .form-check-input:checked + .form-check-label .text-success {
        color: #198754 !important; /* Ensure green color for checked COD */
    }
    .payment-option .form-check-input:checked + .form-check-label .text-info {
        color: #0dcaf0 !important; /* Ensure info color for checked Bank */
    }

    .payment-option .form-check-input:checked {
        border-color: #0d6efd; /* Primary border for checked radio */
        background-color: #0d6efd; /* Primary background for checked radio */
    }

    .confirm-order-btn {
        background: linear-gradient(135deg, #28a745 0%, #17a2b8 100%); /* Green to teal gradient */
        border: none;
        padding: 0.8rem 1.8rem;
        font-size: 1.1rem;
        font-weight: 700;
        border-radius: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }

    .confirm-order-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
        background: linear-gradient(135deg, #17a2b8 0%, #28a745 100%);
    }

    .back-to-cart-btn {
        border: 2px solid #6c757d;
        color: #6c757d;
        font-weight: 600;
        border-radius: 10px;
        padding: 0.8rem 1.8rem;
        transition: all 0.3s ease;
    }

    .back-to-cart-btn:hover {
        background: #6c757d;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(108, 117, 125, 0.2);
    }

    @media (max-width: 991.98px) {
        .checkout-header {
            text-align: center;
            padding: 1.8rem;
        }
        .checkout-icon {
            margin: 0 auto 1rem;
        }
    }

    @media (max-width: 767.98px) {
        .container-fluid {
            padding: 0 1rem;
        }
        .modern-table {
            font-size: 0.8rem;
        }
        .modern-table th,
        .modern-table td {
            padding: 0.6rem !important;
        }
        .quantity-badge {
            padding: 3px 10px;
            font-size: 0.7rem;
        }
        .card-header {
            padding: 1rem;
            font-size: 1rem;
        }
        .confirm-order-btn,
        .back-to-cart-btn {
            font-size: 0.95rem;
            padding: 0.6rem 1.2rem;
        }
    }
</style>
@endsection