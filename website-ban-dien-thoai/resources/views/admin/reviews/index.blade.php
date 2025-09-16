@extends('admin.layouts.admin')

@section('content')
<h3 class="mb-4">Quản lý đánh giá</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Người dùng</th>
            <th>Sản phẩm</th>
            <th>Đánh giá</th>
            <th>Bình luận</th>
            <th>Trạng thái</th>
            <th>Ngày</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($reviews as $review)
        <tr>
            <td>{{ $review->review_id }}</td>
            <td>{{ $review->user->name ?? 'N/A' }}</td>
            <td>{{ $review->product->ten_san_pham ?? 'N/A' }}</td>
            <td>{{ $review->rating }} ⭐</td>
            <td>{{ $review->comment }}</td>
            <td>
                @if($review->status === 'approved')
                    <span class="badge bg-success">Đã duyệt</span>
                @elseif($review->status === 'hidden')
                    <span class="badge bg-secondary">Đã ẩn</span>
                @else
                    <span class="badge bg-warning">Chờ duyệt</span>
                @endif
            </td>
            <td>{{ $review->created_at->format('d/m/Y H:i') }}</td>
            <td class="d-flex gap-1">
                @if($review->status !== 'approved')
                    <form method="POST" action="{{ route('admin.reviews.approve', $review->review_id) }}">
                        @csrf
                        <button class="btn btn-success btn-sm">Duyệt</button>
                    </form>
                @endif
                @if($review->status !== 'hidden')
                    <form method="POST" action="{{ route('admin.reviews.hide', $review->review_id) }}">
                        @csrf
                        <button class="btn btn-secondary btn-sm">Ẩn</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('admin.reviews.destroy', $review->review_id) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Xoá đánh giá này?')">Xoá</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $reviews->links() }}
@endsection
