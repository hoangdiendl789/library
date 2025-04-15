@extends('layout.master')

@section('title')
Đặt hàng thành công
@endsection


@section('head')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/result_order.css') }}">
@endsection

@section('content')
<div class="success-box">
    <div class="success-icon">✅</div>
    <div class="success-title">Đặt hàng thành công!</div>
    <div class="success-message">
        Cảm ơn bạn đã mua hàng. Chúng tôi đã gửi hoá đơn đến địa chỉ email của bạn.
    </div>
    <div class="button-group">
        <a href="{{ route('history.order', Auth::id()) }}"class="btn btn-primary">Xem đơn hàng</a>
        <a href="{{ route('home') }}" class="btn btn-outline text-decoration-none">Về trang chủ</a>
    </div>
</div>
@endsection


