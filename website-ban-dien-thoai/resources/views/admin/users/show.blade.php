@extends('admin.layouts.admin')

@section('content')
<h3>Chi tiết tài khoản</h3>

<div class="card p-3">
    <p><strong>ID:</strong> {{ $user->id }}</p>
    <p><strong>Tên:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Vai trò:</strong> 
        @if($user->role === 'admin')
            <span class="badge bg-danger">Quản trị viên</span>
        @else
            <span class="badge bg-success">Khách hàng</span>
        @endif
    </p>
    <p><strong>Ngày tạo:</strong> {{ $user->created_at->format('d/m/Y H:i') }}</p>
</div>

<a href="{{ route('users.index') }}" class="btn btn-secondary mt-3">Quay lại</a>
@endsection
