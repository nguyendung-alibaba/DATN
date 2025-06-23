@extends('admin.layouts.admin')


@section('content')
    <h2>Danh sách voucher</h2>
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('vouchers.create') }}" class="btn btn-primary">Thêm mới</a>
    </div>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>STT</th>
                <th>Mã voucher</th>
                <th>Mô tả</th>
                <th>Giá trị (%)</th>
                <th>Ngày hết hạn</th>
                <th>Trạng thái</th>
                <th>Hành Động </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($vouchers as $voucher)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $voucher->code }}</td>
                <td>{{ $voucher->description }}</td>
                <td>{{ $voucher->discount }}%</td>
                <td>{{ $voucher->expired_at ? $voucher->expired_at->format('d/m/Y') : 'Không' }}</td>
                <td>{{ $voucher->is_active ? 'Đang dùng' : 'Ngưng' }}</td>
                <td>
                    <a href="{{ route('vouchers.edit', $voucher) }}"
                       class="btn btn-sm btn-warning"
                       data-bs-toggle="tooltip"
                       data-bs-placement="top"
                       title="Chỉnh sửa">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                
                    <form method="POST"
                          action="{{ route('vouchers.destroy', $voucher) }}"
                          style="display:inline-block"
                          onsubmit="return confirm('Bạn có chắc chắn muốn xoá?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="btn btn-sm btn-danger"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Xoá">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
                
            </tr>
            
            @endforeach
        </tbody>
    </table>
@endsection
