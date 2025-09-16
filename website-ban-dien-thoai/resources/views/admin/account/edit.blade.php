@extends('admin.layouts.admin')

@section('content')
<h3>Chỉnh sửa thông tin cá nhân</h3>

<form action="{{ route('account.update') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name">Tên</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
    <div class="mb-3">
        <label for="email">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
    <button type="submit" class="btn btn-success">Lưu thay đổi</button>
    <a href="{{ route('account.index') }}" class="btn btn-secondary">Quay lại</a>
</form>
@endsection
