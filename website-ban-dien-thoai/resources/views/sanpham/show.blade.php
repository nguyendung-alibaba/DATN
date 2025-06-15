@extends('layouts.app')

@section('content')
<<<<<<< HEAD
    <div class="container">
        <h1>Chi tiết sản phẩm</h1>

        <div class="mb-3">
            <strong>ID:</strong> {{ $sanpham->product_id }}
        </div>
        <div class="mb-3">
            <strong>Tên sản phẩm:</strong> {{ $sanpham->ten_san_pham }}
        </div>
        <div class="mb-3">
            <strong>Danh mục:</strong> {{ $sanpham->danhMuc->ten_danh_muc ?? '-' }}
        </div>
        <div class="mb-3">
            <strong>Thương hiệu:</strong> {{ $sanpham->thuongHieu->ten_thuong_hieu ?? '-' }}
        </div>
        <div class="mb-3">
            <strong>Giá gốc:</strong> {{ number_format($sanpham->gia_goc) }}
        </div>
        <div class="mb-3">
            <strong>Giá bán:</strong> {{ number_format($sanpham->gia_ban) }}
        </div>
        @if($sanpham->image)
            <div class="mb-3">
                <strong>Ảnh sản phẩm:</strong><br>
                <img src="{{ asset('storage/' . $sanpham->image) }}" style="max-width: 300px;">
            </div>
        @endif
        <div class="mb-3">
            <strong>Tồn kho:</strong> {{ $sanpham->so_luong_ton }}
        </div>
        <div class="mb-3">
            <strong>Mô tả ngắn:</strong> {{ $sanpham->mo_ta_ngan }}
        </div>
        <div class="mb-3">
            <strong>Mô tả chi tiết:</strong> {{ $sanpham->mo_ta_chi_tiet }}
        </div>
        <div class="mb-3">
            <strong>Nổi bật:</strong> {{ $sanpham->is_featured ? 'Có' : 'Không' }}
        </div>
        <div class="mb-3">
            <strong>Bán chạy:</strong> {{ $sanpham->is_bestseller ? 'Có' : 'Không' }}
        </div>
        <div class="mb-3">
            <strong>Trạng thái:</strong> {{ $sanpham->trang_thai ? 'Hiển thị' : 'Ẩn' }}
        </div>

        <h4 class="mt-4">Các biến thể</h4>
        @if($sanpham->variants && count($sanpham->variants))
            <table class="table table-bordered">
                <tr>
                    <th>Hình ảnh</th>
                    <th>Màu</th>
                    <th>Kích cỡ</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                </tr>
                @foreach($sanpham->variants as $v)
                    <tr>
                        <td>
                            @if($v->thumbnail)
                                <img src="{{ asset('storage/' . $v->thumbnail) }}" alt="Ảnh sản phẩm" style="max-width: 70px;">
                            @else
                                Không có ảnh
                            @endif
                        </td>
                        <td>{{ $v->color->name ?? '' }}</td>
                        <td>{{ $v->size->name ?? '' }}</td>
                        <td>{{ number_format($v->price) }}</td>
                        <td>{{ $v->quantity }}</td>
                    </tr>
                @endforeach
            </table>
        @else
            <p>Chưa có biến thể nào cho sản phẩm này.</p>
        @endif

        <a href="{{ route('sanpham.index') }}" class="btn btn-secondary mt-3">← Quay lại danh sách sản phẩm</a>
    </div>
@endsection
=======
<div class="container">
    <h1>Chi tiết sản phẩm</h1>

    <div class="mb-3">
        <strong>ID:</strong> {{ $sanpham->product_id }}
    </div>
    <div class="mb-3">
        <strong>Tên sản phẩm:</strong> {{ $sanpham->ten_san_pham }}
    </div>
    <div class="mb-3">
        <strong>Danh mục:</strong> {{ $sanpham->danhMuc->ten_danh_muc ?? '-' }}
    </div>
    <div class="mb-3">
        <strong>Thương hiệu:</strong> {{ $sanpham->thuongHieu->ten_thuong_hieu ?? '-' }}
    </div>
    <div class="mb-3">
        <strong>Giá gốc:</strong> {{ number_format($sanpham->gia_goc) }}
    </div>
    <div class="mb-3">
        <strong>Giá bán:</strong> {{ number_format($sanpham->gia_ban) }}
    </div>
    @if($sanpham->image)
    <div class="mb-3">
        <strong>Ảnh sản phẩm:</strong><br>
        <img src="{{ asset('storage/' . $sanpham->image) }}" style="max-width: 300px;">
    </div>
    @endif
    <div class="mb-3">
        <strong>Tồn kho:</strong> {{ $sanpham->so_luong_ton }}
    </div>
    <div class="mb-3">
        <strong>Mô tả ngắn:</strong> {{ $sanpham->mo_ta_ngan }}
    </div>
    <div class="mb-3">
        <strong>Mô tả chi tiết:</strong> {{ $sanpham->mo_ta_chi_tiet }}
    </div>
    <div class="mb-3">
        <strong>Nổi bật:</strong> {{ $sanpham->is_featured ? 'Có' : 'Không' }}
    </div>
    <div class="mb-3">
        <strong>Bán chạy:</strong> {{ $sanpham->is_bestseller ? 'Có' : 'Không' }}
    </div>
    <div class="mb-3">
        <strong>Trạng thái:</strong> {{ $sanpham->trang_thai ? 'Hiển thị' : 'Ẩn' }}
    </div>

    <h4 class="mt-4">Các biến thể</h4>
    @if($sanpham->variants && count($sanpham->variants))
    <table class="table table-bordered">
        <tr>
            <th>Màu</th>
            <th>Kích cỡ</th>
            <th>Giá</th>
            <th>Số lượng</th>
        </tr>
        @foreach($sanpham->variants as $v)
        <tr>
            <td>{{ $v->color->name ?? '' }}</td>
            <td>{{ $v->size->name ?? '' }}</td>
            <td>{{ number_format($v->price) }}</td>
            <td>{{ $v->quantity }}</td>
        </tr>
        @endforeach
    </table>
    @else
    <p>Chưa có biến thể nào cho sản phẩm này.</p>
    @endif

    <a href="{{ route('sanpham.index') }}" class="btn btn-secondary mt-3">← Quay lại danh sách sản phẩm</a>
</div>
@endsection
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
