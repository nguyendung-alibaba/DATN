<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập quản trị</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {background: #f8f9fa;}
        .login-box {max-width: 400px; margin: 60px auto;}
    </style>
</head>
<body>
    <div class="login-box bg-white p-4 rounded shadow">
        <h3 class="mb-3 text-center">Đăng nhập quản trị</h3>
        <form>
            <div class="mb-3">
                <label class="form-label">Tài khoản</label>
                <input type="text" class="form-control" placeholder="Nhập tài khoản...">
            </div>
            <div class="mb-3">
                <label class="form-label">Mật khẩu</label>
                <input type="password" class="form-control" placeholder="Nhập mật khẩu...">
            </div>
            <button class="btn btn-primary w-100" type="submit">Đăng nhập</button>
        </form>
    </div>
</body>
</html>
