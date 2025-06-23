@extends('admin.layouts.admin')

@section('content')
    <h3>Thêm voucher</h3>
    <form action="{{ route('vouchers.store') }}" method="POST">
        @csrf
        @include('admin.vouchers.form')
        <button type="submit" class="btn btn-success">Lưu</button>
        <a href="{{ route('vouchers.index') }}" class="btn btn-secondary">Quay lại</a>
            </form>
@endsection
