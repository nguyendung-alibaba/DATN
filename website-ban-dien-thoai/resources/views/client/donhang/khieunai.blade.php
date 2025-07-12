@extends('client.layouts.app')
@section('title', 'Khiếu nại / Trả hàng')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            {{-- Header với gradient --}}
            <div class="text-center mb-5">
                <div class="d-inline-block p-3 rounded-circle bg-gradient-primary shadow-sm mb-3">
                    <i class="bi bi-arrow-clockwise text-white fs-2"></i>
                </div>
                <h2 class="fw-bold text-dark mb-2">Yêu cầu hoàn trả</h2>
                <p class="text-muted fs-5">Đơn hàng <span class="badge bg-primary px-3 py-2">#{{ $donHang->ma_don_hang }}</span></p>
            </div>

            {{-- Thông báo --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Đã xảy ra lỗi:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Main Form Card --}}
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-gradient-light border-0 py-4">
                    <h5 class="mb-0 text-center fw-semibold">
                        <i class="bi bi-clipboard-data me-2 text-primary"></i>
                        Thông tin hoàn trả
                    </h5>
                </div>
                
                <div class="card-body p-5">
                    <form method="POST" action="{{ route('hoantra.yeuCau', $donHang->id) }}" id="refundForm">
                        @csrf
                        
                        {{-- Lý do hoàn trả --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark mb-3">
                                <i class="bi bi-chat-left-dots text-primary me-2"></i>
                                Lý do hoàn trả <span class="text-danger">*</span>
                            </label>
                            <textarea name="ly_do" 
                                      id="ly_do" 
                                      class="form-control form-control-lg border-2 rounded-3" 
                                      placeholder="Vui lòng mô tả chi tiết lý do hoàn trả..." 
                                      style="height: 120px;" 
                                      required>{{ old('ly_do') }}</textarea>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Lý do càng chi tiết sẽ giúp chúng tôi xử lý nhanh hơn
                            </div>
                        </div>

                        {{-- Phương thức hoàn tiền --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark mb-3">
                                <i class="bi bi-credit-card text-primary me-2"></i>
                                Phương thức hoàn tiền <span class="text-danger">*</span>
                            </label>
                            
                            <div class="row g-3">
                                {{-- Ví điện tử --}}
                                <div class="col-md-6">
                                    <input type="radio" class="btn-check" name="loai_hoan_tien" id="wallet" value="wallet" checked>
                                    <label class="btn btn-outline-primary w-100 py-3 border-2 rounded-3" for="wallet">
                                        <i class="bi bi-wallet2 fs-4 d-block mb-2"></i>
                                        <span class="fw-semibold">Ví điện tử</span>
                                    </label>
                                </div>
                                
                                {{-- Chuyển khoản --}}
                                <div class="col-md-6">
                                    <input type="radio" class="btn-check" name="loai_hoan_tien" id="bank" value="bank">
                                    <label class="btn btn-outline-primary w-100 py-3 border-2 rounded-3" for="bank">
                                        <i class="bi bi-bank fs-4 d-block mb-2"></i>
                                        <span class="fw-semibold">Chuyển khoản</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Ví điện tử options --}}
                        <div id="walletOptions" class="mb-4">
                            <label class="form-label fw-semibold text-dark mb-3">
                                <i class="bi bi-phone text-primary me-2"></i>
                                Chọn ví điện tử
                            </label>
                            
                            <div class="row g-3">
                                <div class="col-6 col-md-3">
                                    <input type="radio" class="btn-check" name="phuong_thuc_hoan" id="momo" value="MoMo">
                                    <label class="btn btn-outline-secondary w-100 py-3 rounded-3" for="momo">
                                        <div class="bg-pink rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: linear-gradient(45deg, #A50064, #FF0080);">
                                            <span class="text-white fw-bold">M</span>
                                        </div>
                                        <div class="mt-2 small fw-semibold">MoMo</div>
                                    </label>
                                </div>
                                
                                <div class="col-6 col-md-3">
                                    <input type="radio" class="btn-check" name="phuong_thuc_hoan" id="zalopay" value="ZaloPay">
                                    <label class="btn btn-outline-secondary w-100 py-3 rounded-3" for="zalopay">
                                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: linear-gradient(45deg, #0068FF, #0080FF);">
                                            <span class="text-white fw-bold">Z</span>
                                        </div>
                                        <div class="mt-2 small fw-semibold">ZaloPay</div>
                                    </label>
                                </div>
                                
                                <div class="col-6 col-md-3">
                                    <input type="radio" class="btn-check" name="phuong_thuc_hoan" id="shoppeepay" value="ShopeePay">
                                    <label class="btn btn-outline-secondary w-100 py-3 rounded-3" for="shoppeepay">
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: linear-gradient(45deg, #FF5722, #FF6D00);">
                                            <span class="text-white fw-bold">S</span>
                                        </div>
                                        <div class="mt-2 small fw-semibold">ShopeePay</div>
                                    </label>
                                </div>
                                
                                <div class="col-6 col-md-3">
                                    <input type="radio" class="btn-check" name="phuong_thuc_hoan" id="viettelpay" value="ViettelPay">
                                    <label class="btn btn-outline-secondary w-100 py-3 rounded-3" for="viettelpay">
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: linear-gradient(45deg, #D32F2F, #F44336);">
                                            <span class="text-white fw-bold">V</span>
                                        </div>
                                        <div class="mt-2 small fw-semibold">ViettelPay</div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Ngân hàng options --}}
                        <div id="bankOptions" class="mb-4 d-none">
                            <label class="form-label fw-semibold text-dark mb-3">
                                <i class="bi bi-building text-primary me-2"></i>
                                Chọn ngân hàng
                            </label>
                            
                            <div class="row g-3">
                                <div class="col-6 col-md-4">
                                    <input type="radio" class="btn-check" name="phuong_thuc_hoan" id="vietcombank" value="Vietcombank">
                                    <label class="btn btn-outline-secondary w-100 py-3 rounded-3" for="vietcombank">
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: linear-gradient(45deg, #007B5F, #00A86B);">
                                            <span class="text-white fw-bold">VCB</span>
                                        </div>
                                        <div class="mt-2 small fw-semibold">Vietcombank</div>
                                    </label>
                                </div>
                                
                                <div class="col-6 col-md-4">
                                    <input type="radio" class="btn-check" name="phuong_thuc_hoan" id="vietinbank" value="VietinBank">
                                    <label class="btn btn-outline-secondary w-100 py-3 rounded-3" for="vietinbank">
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: linear-gradient(45deg, #1E3A8A, #3B82F6);">
                                            <span class="text-white fw-bold">VTB</span>
                                        </div>
                                        <div class="mt-2 small fw-semibold">VietinBank</div>
                                    </label>
                                </div>
                                
                                <div class="col-6 col-md-4">
                                    <input type="radio" class="btn-check" name="phuong_thuc_hoan" id="bidv" value="BIDV">
                                    <label class="btn btn-outline-secondary w-100 py-3 rounded-3" for="bidv">
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: linear-gradient(45deg, #B91C1C, #DC2626);">
                                            <span class="text-white fw-bold">BIDV</span>
                                        </div>
                                        <div class="mt-2 small fw-semibold">BIDV</div>
                                    </label>
                                </div>
                                
                                <div class="col-6 col-md-4">
                                    <input type="radio" class="btn-check" name="phuong_thuc_hoan" id="agribank" value="Agribank">
                                    <label class="btn btn-outline-secondary w-100 py-3 rounded-3" for="agribank">
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: linear-gradient(45deg, #059669, #10B981);">
                                            <span class="text-white fw-bold">AGB</span>
                                        </div>
                                        <div class="mt-2 small fw-semibold">Agribank</div>
                                    </label>
                                </div>
                                
                                <div class="col-6 col-md-4">
                                    <input type="radio" class="btn-check" name="phuong_thuc_hoan" id="techcombank" value="Techcombank">
                                    <label class="btn btn-outline-secondary w-100 py-3 rounded-3" for="techcombank">
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: linear-gradient(45deg, #7C3AED, #8B5CF6);">
                                            <span class="text-white fw-bold">TCB</span>
                                        </div>
                                        <div class="mt-2 small fw-semibold">Techcombank</div>
                                    </label>
                                </div>
                                
                                <div class="col-6 col-md-4">
                                    <input type="radio" class="btn-check" name="phuong_thuc_hoan" id="acb" value="ACB">
                                    <label class="btn btn-outline-secondary w-100 py-3 rounded-3" for="acb">
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: linear-gradient(45deg, #F59E0B, #F97316);">
                                            <span class="text-white fw-bold">ACB</span>
                                        </div>
                                        <div class="mt-2 small fw-semibold">ACB</div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Thông tin tài khoản --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark mb-3" id="accountLabel">
                                <i class="bi bi-person-badge text-primary me-2"></i>
                                Số điện thoại ví <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="stk_nguoi_nhan" 
                                   id="stk_nguoi_nhan" 
                                   class="form-control form-control-lg border-2 rounded-3" 
                                   value="{{ old('stk_nguoi_nhan') }}" 
                                   placeholder="Nhập số điện thoại ví..."
                                   required>
                            <div class="form-text" id="accountHelp">
                                <i class="bi bi-shield-check me-1"></i>
                                Thông tin tài khoản được bảo mật tuyệt đối
                            </div>
                        </div>

                        {{-- Thông tin chủ tài khoản cho ngân hàng --}}
                        <div id="bankAccountName" class="mb-4 d-none">
                            <label class="form-label fw-semibold text-dark mb-3">
                                <i class="bi bi-person-check text-primary me-2"></i>
                                Tên chủ tài khoản <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="ten_chu_tai_khoan" 
                                   id="ten_chu_tai_khoan" 
                                   class="form-control form-control-lg border-2 rounded-3" 
                                   value="{{ old('ten_chu_tai_khoan') }}" 
                                   placeholder="Nhập tên chủ tài khoản...">
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Tên phải trùng khớp với tên trên tài khoản ngân hàng
                            </div>
                        </div>

                        {{-- Xác nhận và Submit --}}
                        <div class="border-top pt-4">
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="confirmInfo" required>
                                <label class="form-check-label text-muted" for="confirmInfo">
                                    Tôi xác nhận rằng tất cả thông tin trên là chính xác và đồng ý với 
                                    <a href="#" class="text-primary">chính sách hoàn trả</a> của cửa hàng.
                                </label>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg py-3 rounded-3 fw-semibold">
                                    <i class="bi bi-send-check me-2"></i>
                                    Gửi yêu cầu hoàn trả
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Thông tin hỗ trợ --}}
            <div class="row g-4 mt-4">
                <div class="col-md-4">
                    <div class="card border-0 bg-light rounded-3 h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-clock text-primary fs-2 mb-3"></i>
                            <h6 class="fw-semibold">Thời gian xử lý</h6>
                            <p class="text-muted small mb-0">1-3 ngày làm việc</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card border-0 bg-light rounded-3 h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-headset text-primary fs-2 mb-3"></i>
                            <h6 class="fw-semibold">Hỗ trợ 24/7</h6>
                            <p class="text-muted small mb-0">Liên hệ: 1900-xxxx</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card border-0 bg-light rounded-3 h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-shield-check text-primary fs-2 mb-3"></i>
                            <h6 class="fw-semibold">Bảo mật</h6>
                            <p class="text-muted small mb-0">Thông tin được mã hóa</p>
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

.bg-gradient-light {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.btn-check:checked + .btn-outline-primary {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: white;
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
    transform: translateY(-2px);
}

.btn-check:checked + .btn-outline-secondary {
    background-color: #f8f9fa;
    border-color: #0d6efd;
    color: #0d6efd;
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
    transform: translateY(-2px);
}

.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
}

.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .container {
        padding: 20px 15px;
    }
    
    .card-body {
        padding: 2rem !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const walletRadio = document.getElementById('wallet');
    const bankRadio = document.getElementById('bank');
    const walletOptions = document.getElementById('walletOptions');
    const bankOptions = document.getElementById('bankOptions');
    const bankAccountName = document.getElementById('bankAccountName');
    const accountLabel = document.getElementById('accountLabel');
    const accountInput = document.getElementById('stk_nguoi_nhan');
    const accountHelp = document.getElementById('accountHelp');
    const tenChuTaiKhoan = document.getElementById('ten_chu_tai_khoan');

    function updatePaymentMethod() {
        if (walletRadio.checked) {
            walletOptions.classList.remove('d-none');
            bankOptions.classList.add('d-none');
            bankAccountName.classList.add('d-none');
            
            accountLabel.innerHTML = '<i class="bi bi-person-badge text-primary me-2"></i>Số điện thoại ví <span class="text-danger">*</span>';
            accountInput.placeholder = 'Nhập số điện thoại ví...';
            accountHelp.innerHTML = '<i class="bi bi-shield-check me-1"></i>Thông tin tài khoản được bảo mật tuyệt đối';
            
            // Remove required from bank account name
            tenChuTaiKhoan.removeAttribute('required');
        } else if (bankRadio.checked) {
            walletOptions.classList.add('d-none');
            bankOptions.classList.remove('d-none');
            bankAccountName.classList.remove('d-none');
            
            accountLabel.innerHTML = '<i class="bi bi-credit-card text-primary me-2"></i>Số tài khoản ngân hàng <span class="text-danger">*</span>';
            accountInput.placeholder = 'Nhập số tài khoản ngân hàng...';
            accountHelp.innerHTML = '<i class="bi bi-info-circle me-1"></i>Vui lòng kiểm tra kỹ số tài khoản trước khi gửi';
            
            // Add required to bank account name
            tenChuTaiKhoan.setAttribute('required', '');
        }
        
        // Clear previous selections
        document.querySelectorAll('input[name="phuong_thuc_hoan"]').forEach(radio => {
            radio.checked = false;
        });
    }

    walletRadio.addEventListener('change', updatePaymentMethod);
    bankRadio.addEventListener('change', updatePaymentMethod);
    
    // Initialize
    updatePaymentMethod();

    // Form validation
    const form = document.getElementById('refundForm');
    form.addEventListener('submit', function(e) {
        const paymentMethod = document.querySelector('input[name="phuong_thuc_hoan"]:checked');
        if (!paymentMethod) {
            e.preventDefault();
            alert('Vui lòng chọn phương thức hoàn tiền');
            return;
        }
    });
});
</script>
@endsection