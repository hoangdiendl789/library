@extends('layout.master')

@section('title')
Cập nhật đơn hàng
@endsection

@section('head')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/checkout.css') }}">
@endsection

@section('content')
<div class="update-order container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-primary text-white text-center">
            <h4 class="mb-0">Cập nhật thông tin đơn hàng</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('update.order', $order->id) }}" method="POST">
                @csrf
                @method('put')
                <div class="mb-3">
                    <label for="guest_name" class="form-label">Họ và Tên</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="guest_name" 
                        name="guest_name" 
                        value="{{ old('guest_name', $order->guest_name) }}" 
                        required>
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Địa chỉ</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="address" 
                        name="address" 
                        value="{{ old('address', $order->address) }}" 
                        required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Số điện thoại</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="phone" 
                        name="phone" 
                        value="{{ old('phone', $order->phone) }}" 
                        required>
                </div>
                <div class="mb-3">
                    <label for="note" class="form-label">Ghi chú</label>
                    <textarea 
                        class="form-control" 
                        id="note" 
                        name="note" 
                        rows="4" 
                        placeholder="Nhập ghi chú nếu cần">{{ old('note', $order->note) }}</textarea>
                </div>
                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-success w-100">Cập nhật</button>
                    <a href="{{ route('home') }}" class="btn btn-danger w-100">Huỷ bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
