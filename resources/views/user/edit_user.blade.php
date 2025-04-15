@extends('layout.master')
@section('title')
Chỉnh sửa thông tin
@endsection
@section('register')
@section('head')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/edit_user.css') }}">
@endsection
<body>
    <div class="edit-profile-container">
        <a href="{{ route('blog') }}" class="back-button">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z" /></svg>
        </a>
        @if($errors->has('error'))
        <p class="text-danger text-center">{{ $errors->first('error') }}</p>
        @endif
        @if(Session::get('message'))
        <p class="text-danger text-center align-center">{{ Session::get('message') }}</p>
        @endif

        <div class="edit-profile-header">
            <div>
                <h2>Chỉnh sửa hồ sơ</h2>
            </div>
        </div>

        <div class="edit-profile-content">
            <form action="{{ route('update-user', ['id' => $user->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="username">ID:</label>
                    <input type="text" value="{{ $user->id }}" readonly>
                </div>
                <div class="form-group">
                    <label for="fullname">Ảnh:</label>
                    <input type="file" name="avatar">
                </div>
                <input type="hidden" name="avatar_old" value="{{ $user->avatar }}">
                <img src="{{ asset('storage/images/'.$user->avatar) }}" style="width:50px; height: 50px">
                <div class="form-group">
                    <label for="fullname">Tên đầy đủ:</label>
                    <input type="text" id="fullname" name="fullname" value="{{ $user->name }}">
                </div>


                <div class="form-group">
                    <label for="phone">Số điện thoại:</label>
                    <input type="text" id="phone" name="phone" value="{{ $user->phone }}">
                </div>

                <div class="form-group">
                    <label for="address">Địa chỉ:</label>
                    <textarea id="address" name="address">{{ $user->address }}</textarea>
                </div>

                <div class="form-group">
                    <label for="birthday">Sinh nhật:</label>
                    <input type="date" id="birthday" name="birthday" value="{{ $birthday }}">
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="{{ $user->email }}">
                </div>

                <button type="submit" class="btn">Lưu thay đổi</button>
            </form>
        </div>
    </div>
</body>
@endsection



