@extends('layout.master')
@section('title')
Đăng nhập
@endsection
@section('register')
<div class="container-fluid vh-100 d-flex align-items-center justify-content-center" style="background-color: #f8f9fa;">
    <div class="row shadow-lg rounded overflow-hidden w-75" style="max-width: 900px;">
        <!-- Image Section -->
        <div class="col-md-6 p-0 d-flex align-items-center justify-content-center" style="background-color: #f8f9fa;">
            <img src="{{ asset('images/login_image.jpg') }}" alt="Login Image" class="img-fluid" style="max-height: 500px; max-width: 100%;">
        </div>
        <!-- Form Section -->
        <div class="col-md-6 p-5 bg-white d-flex flex-column justify-content-between">
            <div>
                <a href="#"><span class="badge rounded-pill bg-danger float-end">Huỷ bỏ</span></a>
            </div>
            <div>
                <h2 class="fw-bold mb-4 text-center text-danger">ĐĂNG NHẬP</h2>
                <h2 class="fst-italic text-center text-success">
                    @isset($message)
                    {{ $message }}
                    @endisset
                </h2>

                <form action="{{ route('login') }}" method="POST" id="loginForm">
                    @csrf
                    <div class="mb-3">
                        <label for="userName" class="form-label">Tài khoản</label>
                        <input type="text" id="userName" name="user_name" class="form-control" placeholder="Nhập email">
                    </div>
                    <div class="mb-3">
                        <label for="passWord" class="form-label">Password</label>
                        <input type="password" id="passWord" name="password" class="form-control" placeholder="Nhập password">
                    </div>
                    @if($errors->has('password'))
                        <p class="text-danger">{{ $errors->first('password') }}</p>
                    @endif
                    <div class="mb-3 form-check">
                        <input type="checkbox" id="show-password" class="form-check-input">
                        <label for="remember" class="form-check-label">Hiện mật khẩu</label>
                    </div>
                    <button type="submit" class="btn btn-info w-100" style="border-radius: 50px 0px;">
                        Log in now
                    </button>
                </form>
            </div>
            <div class="mt-4 text-center">
                <a href="{{ route('show-form-create') }}" class="text-decoration-none text-success me-3">Create new account</a>
                <a class="text-decoration-none text-danger">Forgot password?</a>
            </div>
        </div>
    </div>
</div>
<script>
    $("#show-password").click(function(){
        var id = $("#passWord").attr("type");
        if(id == 'password'){
            $(`#passWord`).attr('type', 'text')
        }else{
            $(`#passWord`).attr('type', 'password')
        }
        console.log(id); 
    });
</script>
@endsection