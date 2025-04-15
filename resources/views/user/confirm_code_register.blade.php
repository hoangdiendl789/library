@extends('clients/layout/app')
@section('title')
Xác thực
@endsection
@section('confirm')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-6">
            <div class="shadow-lg p-4 rounded" style="background: #f8f9fa;">
                <!-- Header -->
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-danger">XÁC NHẬN EMAIL</h3>
                    <p class="text-muted">Vui lòng nhập mã xác nhận đã được gửi đến email của bạn.</p>
                </div>

                <!-- Form -->
                <form action="{{ route('user-store') }}" method="POST" id="loginForm">
                    @csrf
                    <div class="mb-4">
                        <label for="confirm-code" class="form-label fw-bold">Mã xác nhận</label>
                        <input type="text" id="confirm-code" name="confirm_code" class="form-control" placeholder="Nhập mã xác nhận" required style="border-radius: 8px;">
                    </div>
                    @if(Session::has('message'))
                    <p class="text-danger">{{ Session::get('message') }}</p>
                    @endif
                    @if($errors->has('confirm_code'))
                    <p class="text-danger">{{ $errors->first('confirm_code') }}</p>
                    @endif
                    <button type="submit" class="btn btn-danger w-100 py-2" style="border-radius: 25px;">
                        Xác nhận
                    </button>
                </form>

                <!-- Footer -->
                <div class="text-center mt-4">
                    <a href="{{ route('home') }}" class="text-decoration-none text-secondary fw-bold">
                        <i class="bi bi-arrow-left"></i> Quay lại
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

