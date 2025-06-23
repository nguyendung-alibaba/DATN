@extends('admin.layouts.admin')

@section('content')
    <h2>Chi tiết mã giảm giá: {{ $voucher->ma_code }}</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Tên voucher:</strong> {{ $voucher->ten_voucher }}</p>
            <p><strong>Mô tả:</strong> {{ $voucher->mo_ta ?? '(Không có)' }}</p>
            <p><strong>Loại giảm giá:</strong> 
                {{ $voucher->loai_giam_gia === 'percentage' ? 'Phần trăm (%)' : 'Giảm cố định (VNĐ)' }}
            </p>
            <p><strong>Giá trị giảm:</strong> 
                {{ $voucher->loai_giam_gia === 'percentage' ? $voucher->gia_tri_giam_gia . '%' : number_format($voucher->gia_tri_giam_gia) . 'đ' }}
            </p>
            <p><strong>Giá trị đơn hàng tối thiểu:</strong> {{ number_format($voucher->gia_tri_don_hang_toi_thieu) }}đ</p>
            <p><strong>Thời gian áp dụng:</strong> 
                Từ {{ \Carbon\Carbon::parse($voucher->ngay_bat_dau)->format('d/m/Y H:i') }} 
                đến {{ \Carbon\Carbon::parse($voucher->ngay_ket_thuc)->format('d/m/Y H:i') }}
            </p>
            <p><strong>Số lượng giới hạn:</strong> {{ $voucher->so_luong_gioi_han }}</p>
            <p><strong>Đã dùng:</strong> {{ $voucher->so_luong_da_dung }}</p>
            <p><strong>Trạng thái:</strong> 
                <span class="badge bg-{{ $voucher->trang_thai === 'active' ? 'success' : 'secondary' }}">
                    {{ $voucher->trang_thai === 'active' ? 'Kích hoạt' : 'Tạm ngưng' }}
                </span>
            </p>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('ma-giam-gia.edit', $voucher->voucher_id) }}" class="btn btn-warning">Chỉnh sửa</a>
        <a href="{{ route('ma-giam-gia.index') }}" class="btn btn-secondary">Quay lại</a>
    </div>
@endsection