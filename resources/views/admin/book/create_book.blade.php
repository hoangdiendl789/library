@extends('admin.layouts.master_admin')
@section('create_book')
<h1 class="mt-4">CREATE BOOK</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Create Book</li>
</ol>

<h2 class="text-center mb-3" style="margin-top: 90px;color: #00FF00; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5)">Thêm Sách Mới</h2>
@error('error')
<p class="text-danger text-center">{{ $message }}</p>
@enderror
@if(Session::get('message'))
    <p class="text-danger text-center">{{Session::get('message') }}</p>
@endif
<div class="card shadow border-0 rounded-3">
    <div class="card-body p-3">
        <div class="row">
            <!-- Phần ảnh hiển thị giao diện -->
            <div class="col-md-5 d-flex flex-column align-items-center">
                <div class="mb-3">
                    <div class="border p-2 rounded bg-light" style="width: 100%; height: 350px; display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('images/image_create_book.png') }}" alt="Ảnh sách" style="max-width: 100%; max-height: 100%; border-radius: 5px;">
                    </div>
                </div>
            </div>

            <!-- Phần biểu mẫu thêm sách -->
            <div class="col-md-7">
                <form action="{{ route('store-book') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!-- Tên sách -->
                    <div class="mb-2 ">
                        <label for="name" class="form-label fw-bold">Tên Sách</label>
                        <input type="text" class="form-control shadow-sm" id="name" name="name" value="{{ old('name') }}" placeholder="Nhập tên sách" required>
                    </div>
                    @if($errors->has('name'))
                    <p class="text-danger">{{ $errors->first('name') }}</p>
                    @endif
                    <!-- Giá -->
                    <div class="mb-2">
                        <label for="price" class="form-label fw-bold">Giá</label>
                        <input type="text" class="form-control shadow-sm" id="price" name="price" value="{{ old('price') }}" placeholder="Nhập giá sách" required>
                    </div>
                    @if($errors->has('price'))
                    <p class="text-danger">{{ $errors->first('price') }}</p>
                    @endif
                    <!-- Tác giả -->
                    <div class="mb-2">
                        <label for="author" class="form-label fw-bold">Tác Giả</label>
                        <input type="text" class="form-control shadow-sm" id="author" name="author" value="{{ old('author') }}" placeholder="Nhập tên tác giả" required>
                    </div>
                    @if($errors->has('author'))
                    <p class="text-danger">{{ $errors->first('author') }}</p>
                    @endif
                    <!-- Số lượng -->
                    <div class="mb-2">
                        <label for="quantity" class="form-label fw-bold">Số Lượng</label>
                        <input type="text" class="form-control shadow-sm" id="quantity" name="quantity" value="{{ old('quantity') }}" placeholder="Nhập số lượng sách" required>
                    </div>
                    @if($errors->has('quantity'))
                    <p class="text-danger">{{ $errors->first('quantity') }}</p>
                    @endif
                    <!-- Ngày xuất bản -->
                    <div class="mb-2">
                        <label for="ngay_xuat_ban" class="form-label fw-bold">Ngày xuất bản</label>
                        <input type="date" class="form-control shadow-sm" id="ngay_xuat_ban" value="{{ old('ngay_xuat_ban') }}" name="ngay_xuat_ban" required>
                    </div>
                    @if($errors->has('ngay_xuat_ban'))
                    <p class="text-danger">{{ $errors->first('ngay_xuat_ban') }}</p>
                    @endif
                    <!-- Ảnh bìa -->
                    <div class="mb-2">
                        <label for="avatar" class="form-label fw-bold">Ảnh bìa</label>
                        <input type="file" class="form-control shadow-sm" id="avatar" name="avatar" required>
                    </div>
                    @if($errors->has('avatar'))
                    <p class="text-danger">{{ $errors->first('avatar') }}</p>
                    @endif
                    <!-- Phân loại -->
                    <div class="mb-2 fw-bold">
                        <label for="category" class="form-label">Phân loại</label>
                        <select name="category" id="category" class="form-select">
                            @foreach($categories as $key => $value)
                            <option value="{{ $value['id'] }}">{{ $value['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Xuất xứ -->
                    <div class="mb-2 fw-bold">
                        <label for="factory" class="form-label">Xuất xứ</label>
                        <select name="factory" id="factory" class="form-select">
                            @foreach($factories as $key => $value)
                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Mô tả -->
                    <div class="mb-2 fw-bold">
                        <label for="description" class="form-label fw-bold">Mô Tả</label>
                        <textarea class="form-control shadow-sm" id="description" name="description" rows="3" placeholder="Nhập mô tả về sách">{{ old('description') }}</textarea>
                    </div>
                    @if($errors->has('description'))
                    <p class="text-danger">{{ $errors->first('description') }}</p>
                    @endif
                    <!-- Trạng thái bán -->
                    <div class="mb-3 fw-bold">
                        <label for="status" class="form-label d-block">Trạng thái bán</label>
                        <div class="d-flex align-items-center gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_sale" value="1" {{ old('status') == '1' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_sale">Bán</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_not_sale" value="0" {{ old('status') == '0' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_not_sale">Chưa bán</label>
                            </div>
                        </div>
                    </div>
                    @if($errors->has('status'))
                        <p class="text-danger">{{ $errors->first('status') }}</p>
                    @endif
                    <!-- Nút hành động -->
                    <div class="d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary btn-md me-2 shadow" style="border-radius: 50px 0px; background-color: #7FFFD4; border: none; color: #191970">
                            Thêm Sách
                        </button>
                        <a href="{{ route('home-admin') }}" class="btn btn-danger btn-md shadow" style="border-radius: 50px 0px">
                            Huỷ Bỏ
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@include('admin.layouts.footer')
