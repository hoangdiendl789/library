@extends('admin.layouts.master_admin')
@section('create_book')
<h1 class="mt-4">EDIT CATEGORIES</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Edit Categories</li>
</ol>

<h2 class="text-center mb-3" style="margin-top: 90px;color: #00FF00; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5)">Cập nhật phân loại </h2>
@error('error')
<p class="text-danger text-center">{{ $message }}</p>
@enderror
@if(Session::get('message'))
    <p class="text-danger text-center">{{Session::get('message') }}</p>
@endif
<div class="card shadow border-0 rounded-3">
    <div class="card-body p-3">
        <div class="row">
            <!-- Phần biểu mẫu thêm sách -->
            <div class="">
                <form action="{{ route('update.category', $category->id) }}" method="POST" enctype="multipart/form-data">
                    @method('put')
                    @csrf
                    <!-- Tên sách -->
                    <div class="mb-2 ">
                        <label for="name" class="form-label fw-bold">Phân loại </label>
                        <input type="text" class="form-control shadow-sm" id="name" name="name" value="{{ old('name', $category->name) }}" placeholder="Nhập tiêu đề" required>
                    </div>
                    @if($errors->has('name'))
                    <p class="text-danger">{{ $errors->first('name') }}</p>
                    @endif
                    <!-- Nút hành động -->
                    <div class="d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary btn-md me-2 shadow" style="border-radius: 50px 0px; background-color: #7FFFD4; border: none; color: #191970">
                            Cập nhật 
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
