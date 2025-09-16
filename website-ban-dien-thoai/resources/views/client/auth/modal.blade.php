<!-- Modal xác thực -->
<div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pt-0">
                <ul class="nav nav-pills nav-justified mb-4" id="authTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link auth-tab active" id="login-tab" data-bs-toggle="pill"
                            data-bs-target="#login" type="button" role="tab" aria-controls="login"
                            aria-selected="true">Đăng nhập</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link auth-tab" id="register-tab" data-bs-toggle="pill"
                            data-bs-target="#register" type="button" role="tab" aria-controls="register"
                            aria-selected="false">Đăng ký</button>
                    </li>
                </ul>
                <div class="tab-content" id="authTabContent">
                    <!-- Đăng nhập -->
                    <div class="tab-pane fade show active" id="login" role="tabpanel" aria-labelledby="login-tab">
                        <h5 class="text-center mb-4 fw-bold">Đăng nhập vào tài khoản của bạn</h5>
                        <form method="POST" action="{{ route('client.login') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="loginEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="loginEmail" name="email" required placeholder="name@example.com">
                            </div>
                            <div class="mb-3">
                                <label for="loginPassword" class="form-label">Mật khẩu</label>
                                <input type="password" class="form-control" id="loginPassword" name="password" required placeholder="Mật khẩu của bạn">
                            </div>
                            <div class="d-flex justify-content-between mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                                    <label class="form-check-label" for="rememberMe">Nhớ mật khẩu</label>
                                </div>
                                <a href="#" class="text-decoration-none text-primary">Quên mật khẩu?</a>
                            </div>
                            <button type="submit" class="btn btn-gradient w-100 mb-3">Đăng nhập</button>
                        </form>
                        <div class="text-center text-muted mb-3">Hoặc đăng nhập bằng</div>
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-danger" type="button"><i class="bi bi-google me-2"></i>Google</button>
                            <button class="btn btn-outline-primary" type="button"><i class="bi bi-facebook me-2"></i>Facebook</button>
                        </div>
                    </div>

                    <!-- Đăng ký -->
                    <div class="tab-pane fade" id="register" role="tabpanel" aria-labelledby="register-tab">
                        <h5 class="text-center mb-4 fw-bold">Tạo tài khoản mới</h5>
                        <form method="POST" action="{{ route('client.register') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="registerName" class="form-label">Họ và tên</label>
                                <input type="text" class="form-control" id="registerName" name="name" required placeholder="Nguyễn Văn A">
                            </div>
                            <div class="mb-3">
                                <label for="registerEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="registerEmail" name="email" required placeholder="name@example.com">
                            </div>
                            <div class="mb-3">
                                <label for="registerPassword" class="form-label">Mật khẩu</label>
                                <input type="password" class="form-control" id="registerPassword" name="password" required placeholder="Tối thiểu 6 ký tự">
                            </div>
                            <div class="mb-4">
                                <label for="confirmPassword" class="form-label">Xác nhận mật khẩu</label>
                                <input type="password" class="form-control" id="confirmPassword" name="password_confirmation" required placeholder="Nhập lại mật khẩu">
                            </div>
                            <button type="submit" class="btn btn-gradient w-100 mb-3">Đăng ký</button>
                        </form>
                        <div class="text-center text-muted mb-3">Hoặc đăng ký bằng</div>
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-danger" type="button"><i class="bi bi-google me-2"></i>Google</button>
                            <button class="btn btn-outline-primary" type="button"><i class="bi bi-facebook me-2"></i>Facebook</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 