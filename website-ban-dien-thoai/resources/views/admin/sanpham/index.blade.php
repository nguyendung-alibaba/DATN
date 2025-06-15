@extends('admin.layouts.admin')

@section('title', 'Danh sách sản phẩm')

@section('content')
<a href="{{ route('sanpham.create') }}" class="btn btn-primary mb-3">Thêm sản phẩm</a>

<div class="content-card">
    <div class="content-card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Thương hiệu</th>
                    <th>Image</th>
                    <th>Giá gốc</th>
                    <th>Giá bán</th>
                    <th>Tồn kho</th>
                    <th>Biến thể</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sanphams as $sp)
                <tr>
                    <td>{{ $sp->product_id }}</td>
                    <td>{{ $sp->ten_san_pham }}</td>
                    <td>{{ $sp->danhMuc->ten_danh_muc ?? '-' }}</td>
                    <td>{{ $sp->thuongHieu->ten_thuong_hieu ?? '-' }}</td>
                    <td>
                        @if($sp->image)
                        <img src="{{ asset('storage/' . $sp->image) }}" alt="Ảnh sản phẩm" style="max-width: 100px;">
                        @else
                        Không có ảnh
                        @endif
                    </td>
                    <td>{{ number_format($sp->gia_goc) }}</td>
                    <td>{{ number_format($sp->gia_ban) }}</td>
                    <td>{{ $sp->so_luong_ton }}</td>
                    <td>
                        <table>
                            <tr>
                                <th>Màu</th>
                                <th>Kích cỡ</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                            </tr>
                            @foreach($sp->variants as $v)
                            <tr>
                                <td>{{ $v->color->name ?? '' }}</td>
                                <td>{{ $v->size->name ?? '' }}</td>
                                <td>{{ number_format($v->price) }}</td>
                                <td>{{ $v->quantity }}</td>
                            </tr>
                            @endforeach
                        </table>
                    </td>
                    <td>
                        <a href="{{ route('sanpham.show', $sp->product_id) }}" class="btn btn-info btn-sm">Xem</a>
                        <a href="{{ route('sanpham.edit', $sp->product_id) }}" class="btn btn-warning btn-sm">Sửa</a>
                        <form action="{{ route('sanpham.destroy', $sp->product_id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Xác nhận xóa?')">Xóa</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection