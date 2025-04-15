@extends('layout.master')
@section('title')
Đăng kí
@endsection
@section('register')
    <div>
        <div class="container my-5" >
            <div class="row shadow-lg rounded overflow-hidden">
                <!-- Image Section -->
                <div class="col-md-6 d-flex justify-content-center align-items-center p-0">
                    <img src="{{ asset('images/create.jpg') }}" alt="Login Image" class="img-fluid" style="max-height: 500px; object-fit: cover;">
                </div>
                <!-- Form Section -->
                <div class="col-md-6 bg-white p-5">
                    <h2 class="fw-bold mb-4 text-danger text-center">ĐĂNG KÍ THÀNH VIÊN</h2>
                    @if(Session::get('message'))
                       <div class="d-flex gap-3 fw-bold">
                            <p class="text-success">{{ session('message')[0] }}</p>
                            <p class="text-danger">{{ session('message')[1] }}</p>
                       </div>
                    @endif
                    <form action="{{ route('store-user') }}" method="POST" id="registerForm" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control" placeholder="Nhập họ và tên" required>
                        </div>
                        @if($errors->has('name'))
                        <p class="text-danger">{{ $errors->first('name') }}</p>
                        @endif
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control" placeholder="Nhập email" required>
                        </div>
                        @if($errors->has('email'))
                        <p class="text-danger">{{ $errors->first('email') }}</p>
                        @endif
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="form-control" placeholder="Nhập số điện thoại" required>
                        </div>
                        @if($errors->has('phone'))
                        <p class="text-danger">{{ $errors->first('phone') }}</p>
                        @endif
                        <div class="mb-3">
                            <label for="user_name" class="form-label">Username</label>
                            <input type="text" name="user_name" id="user_name" value="{{ old('user_name') }}" class="form-control" placeholder="Nhập tên đăng nhập" required>
                        </div>
                        @if($errors->has('user_name'))
                        <p class="text-danger">{{ $errors->first('user_name') }}</p>
                        @endif
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" name="address" id="address" value="{{ old('address') }}" class="form-control" placeholder="Nhập địa chỉ" required>
                        </div>
                        @if($errors->has('address'))
                        <p class="text-danger">{{ $errors->first('address') }}</p>
                        @endif
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="text" name="password" id="password" value="{{ old('password') }}" class="form-control" placeholder="Nhập mật khẩu" required>
                        </div>
                        @if($errors->has('password'))
                        <p class="text-danger">{{ $errors->first('password') }}</p>
                        @endif
                        <div class="mb-3">
                            <label  class="form-label">Avatar</label>
                            <input type="file" name="avatar"  value="{{ old('avatar') }}" class="form-control" placeholder="Nhập mật khẩu">
                        </div>
                        @if($errors->has('avatar'))
                        <p class="text-danger">{{ $errors->first('avatar') }}</p>
                        @endif
                        <div class="mb-3">
                            <label class="form-label">Ngày sinh</label>
                            <input type="date" name="birthday" value="{{ old('birthday') }}" class="form-control" required>
                        </div>
                        @if($errors->has('birthday'))
                        <p class="text-danger">{{ $errors->first('birthday') }}</p>
                        @endif
                        <button type="submit" class="btn btn-info w-100 mt-5" style="border-radius: 50px 0px;">Đăng kí</button>
                    </form>
                    <a href="{{ route('show-login') }}" class="float-end fw-bold text-decoration-none text-danger mt-3">Login now</a>
                </div>
            </div>
        </div>
    </div>
@endsection
   
