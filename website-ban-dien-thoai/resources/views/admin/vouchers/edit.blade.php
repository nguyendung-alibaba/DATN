@extends('admin.layouts.admin')

@section('content')
    <h2>Chỉnh sửa mã giảm giá: {{ $voucher->ma_code }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Lỗi!</strong> Vui lòng kiểm tra lại dữ liệu.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ma-giam-gia.update', $voucher->voucher_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Mã giảm giá *</label>
            <input type="text" name="ma_code" class="form-control" value="{{ old('ma_code', $voucher->ma_code) }}" required>
        </div>

        <div class="mb-3">
            <label>Tên voucher *</label>
            <input type="text" name="ten_voucher" class="form-control" value="{{ old('ten_voucher', $voucher->ten_voucher) }}" required>
        </div>

        <div class="mb-3">
            <label>Mô tả</label>
            <textarea name="mo_ta" class="form-control">{{ old('mo_ta', $voucher->mo_ta) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Loại giảm giá *</label>
            <select name="loai_giam_gia" class="form-control" required>
                <option value="percentage" {{ old('loai_giam_gia', $voucher->loai_giam_gia) === 'percentage' ? 'selected' : '' }}>Phần trăm (%)</option>
                <option value="fixed_amount" {{ old('loai_giam_gia', $voucher->loai_giam_gia) === 'fixed_amount' ? 'selected' : '' }}>Giảm cố định (VNĐ)</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Giá trị giảm *</label>
            <input type="number" step="0.01" name="gia_tri_giam_gia" class="form-control" value="{{ old('gia_tri_giam_gia', $voucher->gia_tri_giam_gia) }}" required>
        </div>

        <div class="mb-3">
            <label>Đơn hàng tối thiểu (nếu có)</label>
            <input type="number" step="0.01" name="gia_tri_don_hang_toi_thieu" class="form-control" value="{{ old('gia_tri_don_hang_toi_thieu', $voucher->gia_tri_don_hang_toi_thieu) }}">
        </div>

        <div class="mb-3">
            <label>Ngày bắt đầu *</label>
            <input type="datetime-local" name="ngay_bat_dau" class="form-control" value="{{ old('ngay_bat_dau', \Carbon\Carbon::parse($voucher->ngay_bat_dau)->format('Y-m-d\TH:i')) }}" required>
        </div>

        <div class="mb-3">
            <label>Ngày kết thúc *</label>
            <input type="datetime-local" name="ngay_ket_thuc" class="form-control" value="{{ old('ngay_ket_thuc', \Carbon\Carbon::parse($voucher->ngay_ket_thuc)->format('Y-m-d\TH:i')) }}" required>
        </div>

        <div class="mb-3">
            <label>Số lượng giới hạn *</label>
            <input type="number" name="so_luong_gioi_han" class="form-control" value="{{ old('so_luong_gioi_han', $voucher->so_luong_gioi_han) }}" required>
        </div>

        <div class="mb-3">
            <label>Trạng thái *</label>
            <select name="trang_thai" class="form-control" required>
                <option value="active" {{ old('trang_thai', $voucher->trang_thai) === 'active' ? 'selected' : '' }}>Kích hoạt</option>
                <option value="inactive" {{ old('trang_thai', $voucher->trang_thai) === 'inactive' ? 'selected' : '' }}>Tạm ngưng</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="{{ route('ma-giam-gia.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
@endsection
