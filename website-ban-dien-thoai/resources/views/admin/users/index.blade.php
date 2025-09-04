@extends('admin.layouts.admin')

@section('content')
<h3>Danh sách tài khoản</h3>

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