@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Đăng nhập tài khoản khách hàng</h2>

    <form method="POST" action="{{ route('client.postLogin') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Địa chỉ email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Mật khẩu</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-success">Đăng nhập</button>
        <a href="{{ route('client.register') }}" class="btn btn-link">Chưa có tài khoản? Đăng ký</a>
    </form>
</div>
@endsection