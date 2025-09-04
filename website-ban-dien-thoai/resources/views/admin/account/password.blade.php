@extends('admin.layouts.admin')

@section('content')
<h3>Đổi mật khẩu</h3>

<form action="{{ route('account.password.update') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="current_password">Mật khẩu hiện tại</label>
        <input type="password" name="current_password" class="form-control">
        @error('current_password') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
    <div class="mb-3">
        <label for="new_password">Mật khẩu mới</label>
        <input type="password" name="new_password" class="form-control">
        @error('new_password') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
    <div class="mb-3">
        <label for="new_password_confirmation">Xác nhận mật khẩu mới</label>
        <input type="password" name="new_password_confirmation" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Cập nhật mật khẩu</button>
    <a href="{{ route('account.index') }}" class="btn btn-secondary">Quay lại</a>
</form>
@endsection
