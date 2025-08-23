@extends('admin.layouts.admin')

@section('title', 'Quản lý Danh mục')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4">Danh sách Danh mục</h1>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">+ Thêm Danh mục</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên danh mục</th>
                <th>Mô tả</th>
                <th>Ngày tạo</th>
                <th>Ngày cập nhật</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($danhMucSanPhams as $danhMuc)
            <tr>
                <td>{{ $danhMuc->category_id }}</td>
                <td>{{ $danhMuc->ten_danh_muc }}</td>
                <td>{{ Str::limit($danhMuc->mo_ta, 50) }}</td>
                <td>{{ $danhMuc->created_at ? $danhMuc->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                <td>{{ $danhMuc->updated_at ? $danhMuc->updated_at->format('d/m/Y H:i') : 'N/A' }}</td>

                <td>
                    <a href="{{ route('categories.edit', $danhMuc) }}" class="btn btn-warning btn-sm">Sửa</a>
                    <form action="{{ route('categories.destroy', $danhMuc) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Xác nhận xóa?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Không có dữ liệu</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $danhMucSanPhams->links() }}
</div>
@endsection