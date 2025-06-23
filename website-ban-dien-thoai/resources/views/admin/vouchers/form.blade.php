

{{-- KHÔNG cần @extends trong form partial --}}
{{-- @extends('admin.layouts.admin') ← xoá dòng này nếu đây là _form.blade.php --}}

<div class="mb-3">
    <label for="code">Mã voucher</label>
    <input type="text" name="code" class="form-control" value="{{ old('code', $voucher->code ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="description">Mô tả</label>
    <input type="text" name="description" class="form-control" value="{{ old('description', $voucher->description ?? '') }}">
</div>

<div class="mb-3">
    <label for="discount">Giảm giá (%)</label>
    <input type="number" name="discount" class="form-control" min="1" max="100" value="{{ old('discount', $voucher->discount ?? '') }}" required>
</div>

@php
    $expiredDate = old('expired_at');
    if (!$expiredDate && isset($voucher) && $voucher->expired_at) {
        $expiredDate = $voucher->expired_at->format('Y-m-d');
    }
@endphp
<div class="mb-3">
    <label for="expired_at">Ngày hết hạn</label>
    <input type="date" name="expired_at" class="form-control" value="{{ $expiredDate }}">
</div>

<div class="mb-3">
    <label for="is_active">Trạng thái</label>
    <select name="is_active" class="form-control">
        <option value="1" {{ old('is_active', $voucher->is_active ?? 1) ? 'selected' : '' }}>Đang hoạt động</option>
        <option value="0" {{ old('is_active', $voucher->is_active ?? 1) == 0 ? 'selected' : '' }}>Tạm tắt</option>
    </select>
</div>

