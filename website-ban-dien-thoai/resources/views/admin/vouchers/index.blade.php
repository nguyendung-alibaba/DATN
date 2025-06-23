@extends('admin.layouts.admin')

@section('content')
    <h1>Danh sách mã giảm giá</h1>
    <a href="{{ route('ma-giam-gia.create') }}" class="btn btn-success mb-3">Thêm mã mới</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Mã</th>
                <th>Loại</th>
                <th>Giá trị</th>
                <th>Thời gian</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach($vouchers as $v)
                <tr>
                    <td>{{ $v->ma_code }}</td>
                    <td>{{ $v->loai_giam_gia }}</td>
                    <td>{{ $v->gia_tri_giam_gia }}</td>
                    <td>{{ $v->ngay_bat_dau }} - {{ $v->ngay_ket_thuc }}</td>
                    <td>{{ $v->trang_thai }}</td>
                    <td>
                        <a href="{{ route('ma-giam-gia.show', $v->voucher_id) }}" class="btn btn-info btn-sm">Xem</a>
                        <a href="{{ route('ma-giam-gia.edit', $v->voucher_id) }}" class="btn btn-warning btn-sm">Sửa</a>
                        <form method="POST" action="{{ route('ma-giam-gia.destroy', $v->voucher_id) }}" style="display:inline-block">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Xóa?')">Xóa</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $vouchers->links() }}
@endsection
