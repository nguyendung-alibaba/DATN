@extends('admin.layouts.admin')

@section('content')
<h3>Cài đặt hệ thống</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Tên website</label>
        <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? '' }}">
    </div>

    <div class="mb-3">
        <label>Logo</label><br>
        @if(!empty($settings['logo']))
            <img src="{{ asset($settings['logo']) }}" alt="logo" height="50"><br>
        @endif
        <input type="file" name="logo" class="form-control">
    </div>

    <h5>SMTP</h5>
    <div class="row">
        <div class="col-md-6">
            <label>SMTP Host</label>
            <input type="text" name="smtp_host" class="form-control" value="{{ $settings['smtp_host'] ?? '' }}">
        </div>
        <div class="col-md-2">
            <label>Port</label>
            <input type="text" name="smtp_port" class="form-control" value="{{ $settings['smtp_port'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label>User</label>
            <input type="text" name="smtp_user" class="form-control" value="{{ $settings['smtp_user'] ?? '' }}">
        </div>
        <div class="col-md-6 mt-2">
            <label>Password</label>
            <input type="password" name="smtp_pass" class="form-control" value="{{ $settings['smtp_pass'] ?? '' }}">
        </div>
    </div>

    <h5 class="mt-3">Thanh toán VNPay</h5>
    <div class="row">
        <div class="col-md-6">
            <label>TMN Code</label>
            <input type="text" name="payment_vnpay_tmn" class="form-control" value="{{ $settings['payment_vnpay_tmn'] ?? '' }}">
        </div>
        <div class="col-md-6">
            <label>Hash Secret</label>
            <input type="text" name="payment_vnpay_hash" class="form-control" value="{{ $settings['payment_vnpay_hash'] ?? '' }}">
        </div>
    </div>

    <button type="submit" class="btn btn-primary mt-3">Lưu cài đặt</button>
</form>
@endsection
