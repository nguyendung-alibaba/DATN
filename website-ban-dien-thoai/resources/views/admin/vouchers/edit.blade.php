@extends('admin.layouts.admin')

@section('content')
    <h3>Cập nhật voucher</h3>
    <form action="{{ route('vouchers.update', $voucher) }}" method="POST">
        @csrf @method('PUT')
        @include('admin.vouchers.form', ['voucher' => $voucher])
        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="{{ route('vouchers.index') }}" class="btn btn-secondary">Quay lại</a>

    </form>
@endsection
