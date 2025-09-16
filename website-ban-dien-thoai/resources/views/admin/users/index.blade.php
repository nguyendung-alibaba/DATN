@extends('admin.layouts.admin')

@section('content')
<h3>Danh sách tài khoản</h3>

{{-- Bộ lọc --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary">
        <span class="fw-bold text-white">
            <i class="bi bi-funnel"></i> Bộ lọc tài khoản
        </span>
    </div>

    <div class="card-body bg-light">
        <form method="GET" action="{{ route('users.index') }}" class="row g-3 align-items-end">

            {{-- Vai trò --}}
            <div class="col-md-4">
                <label class="form-label fw-semibold">Vai trò</label>
                <select name="role" class="form-select shadow-sm">
                    <option value="">-- Tất cả --</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Quản trị viên</option>
                    <option value="client" {{ request('role') == 'client' ? 'selected' : '' }}>Khách hàng</option>
                </select>
            </div>

            {{-- Sắp xếp ID --}}
            <div class="col-md-4">
                <label class="form-label fw-semibold">Sắp xếp theo ID</label>
                <select name="sort_id" class="form-select shadow-sm">
                    <option value="">-- Mặc định --</option>
                    <option value="asc" {{ request('sort_id') == 'asc' ? 'selected' : '' }}>Tăng dần</option>
                    <option value="desc" {{ request('sort_id') == 'desc' ? 'selected' : '' }}>Giảm dần</option>
                </select>
            </div>

            {{-- Nút lọc + Đặt lại --}}
<div class="col-md-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary flex-fill shadow-sm">
        <i class="bi bi-search"></i> Lọc
    </button>
    <a href="{{ route('users.index') }}" class="btn btn-success flex-fill shadow-sm">
        <i class="bi bi-arrow-repeat"></i> Đặt lại
    </a>
</div>
        </form>
    </div>
</div>




<table class="table mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Email</th>
            <th>Vai trò</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $u)
        <tr>
            <td>{{ $u->id }}</td>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>
                @if($u->role === 'admin')
                <span class="badge bg-danger">Quản trị viên</span>
                @else
                <span class="badge bg-success">Khách hàng</span>
                @endif
            </td>
            <td>
                <a href="{{ route('users.show', $u->id) }}" class="btn btn-info btn-sm">Xem</a>

                @if($u->role !== 'admin')
                <form action="{{ route('users.destroy', $u->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Xóa tài khoản này?')" class="btn btn-danger btn-sm">Xóa</button>
                </form>
                @endif
            </td>

        </tr>
        @endforeach
    </tbody>
</table>

@if ($users->isNotEmpty())
    <div class="mt-4 d-flex justify-content-center">
        {{ $users->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection