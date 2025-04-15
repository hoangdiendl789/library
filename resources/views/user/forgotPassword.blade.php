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
                    <h3 class="fw-bold text-danger">Vui lòng cung cấp email</h3>
                    <p class="text-muted">Hãy nhập email đã liên kết với tài khoản</p>
                </div>

                <!-- Form -->
                <form action="{{ route('user-store') }}" method="POST" id="loginForm">
                    @csrf
                    <div class="mb-4">
                        <label for="confirm-code" class="form-label fw-bold">Nhập email</label>
                        <input type="email" id="confirm-code" name="confirm_code" class="form-control" placeholder="Nhập email" required style="border-radius: 8px;">
                    </div>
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

