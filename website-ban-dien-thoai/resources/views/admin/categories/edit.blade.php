@extends('admin.layouts.admin')

@section('title', 'Chỉnh sửa Danh mục')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4">Chỉnh sửa: {{ $danhMucSanPham->ten_danh_muc }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('categories.update', $danhMucSanPham) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="ten_danh_muc">Tên danh mục *</label>
            <input type="text" name="ten_danh_muc" class="form-control @error('ten_danh_muc') is-invalid @enderror" value="{{ old('ten_danh_muc', $danhMucSanPham->ten_danh_muc) }}" required>
            @error('ten_danh_muc') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="mo_ta">Mô tả</label>
            <textarea name="mo_ta" class="form-control">{{ old('mo_ta', $danhMucSanPham->mo_ta) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection
