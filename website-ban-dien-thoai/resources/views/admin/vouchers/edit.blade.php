@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Chỉnh Sửa Mã Giảm Giá: <span class="fw-bold">{{ $voucher->ma_code }}</span></h4>
                    <a href="{{ route('ma-giam-gia.show', $voucher->voucher_id) }}" class="btn btn-sm btn-outline-light d-inline-flex align-items-center">
                        <i class="bi bi-eye me-2"></i> Xem chi tiết
                    </a>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Lỗi!</strong> Vui lòng kiểm tra lại các thông tin bạn vừa nhập.<br>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <form action="{{ route('ma-giam-gia.update', $voucher->voucher_id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="ma_code" class="form-label">Mã giảm giá <span class="text-danger">*</span></label>
                                    <input type="text" name="ma_code" id="ma_code" class="form-control" value="{{ old('ma_code', $voucher->ma_code) }}" placeholder="VD: SALE2024" required>
                                    <div class="form-text">Mã duy nhất để áp dụng giảm giá.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="ten_voucher" class="form-label">Tên voucher <span class="text-danger">*</span></label>
                                    <input type="text" name="ten_voucher" id="ten_voucher" class="form-control" value="{{ old('ten_voucher', $voucher->ten_voucher) }}" placeholder="VD: Giảm giá mùa hè" required>
                                    <div class="form-text">Tên hiển thị của mã giảm giá.</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="mo_ta" class="form-label">Mô tả</label>
                            <textarea name="mo_ta" id="mo_ta" class="form-control" rows="3" placeholder="Mô tả chi tiết về mã giảm giá này">{{ old('mo_ta', $voucher->mo_ta) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="loai_giam_gia" class="form-label">Loại giảm giá <span class="text-danger">*</span></label>
                                    <select name="loai_giam_gia" id="loai_giam_gia" class="form-select" required>
                                        <option value="percentage" {{ old('loai_giam_gia', $voucher->loai_giam_gia) === 'percentage' ? 'selected' : '' }}>Phần trăm (%)</option>
                                        <option value="fixed_amount" {{ old('loai_giam_gia', $voucher->loai_giam_gia) === 'fixed_amount' ? 'selected' : '' }}>Giảm cố định (VNĐ)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="gia_tri_giam_gia" class="form-label">Giá trị giảm <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" name="gia_tri_giam_gia" id="gia_tri_giam_gia" class="form-control" value="{{ old('gia_tri_giam_gia', $voucher->gia_tri_giam_gia) }}" placeholder="VD: 10 (cho 10%) hoặc 50000 (cho 50.000 VNĐ)" required>
                                    <div class="form-text">Nhập giá trị giảm theo loại đã chọn.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="gia_tri_don_hang_toi_thieu" class="form-label">Giá trị đơn hàng tối thiểu</label>
                                    <input type="number" step="0.01" name="gia_tri_don_hang_toi_thieu" id="gia_tri_don_hang_toi_thieu" class="form-control" value="{{ old('gia_tri_don_hang_toi_thieu', $voucher->gia_tri_don_hang_toi_thieu ?? 0) }}" placeholder="VD: 100000 (để áp dụng từ 100.000 VNĐ)">
                                    <div class="form-text">Đơn hàng phải đạt giá trị này để áp dụng mã giảm giá.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="gia_tri_don_hang_toi_da" class="form-label">Giá trị đơn hàng tối đa</label>
                                    <input type="number" step="0.01" name="gia_tri_don_hang_toi_da" id="gia_tri_don_hang_toi_da" class="form-control" value="{{ old('gia_tri_don_hang_toi_da', $voucher->gia_tri_don_hang_toi_da) }}" placeholder="Không bắt buộc">
                                    <div class="form-text">Mã chỉ áp dụng cho đơn hàng có giá trị trong khoảng này.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="ngay_bat_dau" class="form-label">Ngày bắt đầu <span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="ngay_bat_dau" id="ngay_bat_dau" class="form-control" value="{{ old('ngay_bat_dau', \Carbon\Carbon::parse($voucher->ngay_bat_dau)->format('Y-m-d\TH:i')) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="ngay_ket_thuc" class="form-label">Ngày kết thúc <span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="ngay_ket_thuc" id="ngay_ket_thuc" class="form-control" value="{{ old('ngay_ket_thuc', \Carbon\Carbon::parse($voucher->ngay_ket_thuc)->format('Y-m-d\TH:i')) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="so_luong_gioi_han" class="form-label">Số lượng giới hạn <span class="text-danger">*</span></label>
                                    <input type="number" name="so_luong_gioi_han" id="so_luong_gioi_han" class="form-control" value="{{ old('so_luong_gioi_han', $voucher->so_luong_gioi_han) }}" min="1" required>
                                    <div class="form-text">Tổng số lần mã giảm giá này có thể được sử dụng.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="trang_thai" class="form-label">Trạng thái <span class="text-danger">*</span></label>
                                    <select name="trang_thai" id="trang_thai" class="form-select" required>
                                        <option value="active" {{ old('trang_thai', $voucher->trang_thai) === 'active' ? 'selected' : '' }}>Kích hoạt</option>
                                        <option value="inactive" {{ old('trang_thai', $voucher->trang_thai) === 'inactive' ? 'selected' : '' }}>Tạm ngưng</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-arrow-repeat me-2"></i>Cập nhật
                            </button>
                            <a href="{{ route('ma-giam-gia.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Quay lại
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection