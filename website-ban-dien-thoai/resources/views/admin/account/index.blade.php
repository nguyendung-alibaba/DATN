@extends('admin.layouts.admin')

@section('content')
<h3>Tài khoản của tôi</h3>

<div class="card p-3">
    <p><strong>Tên:</strong> {{ auth()->user()->name }}</p>
    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
    <p><strong>Vai trò:</strong> 
        @if(auth()->user()->role === 'admin')
            <span class="badge bg-danger">Quản trị viên</span>
        @else
            <span class="badge bg-success">Khách hàng</span>
        @endif
    </p>
    <a href="{{ route('account.edit') }}" class="btn btn-primary">Chỉnh sửa thông tin</a>
    <a href="{{ route('account.password') }}" class="btn btn-warning">Đổi mật khẩu</a>
</div>
@endsection
