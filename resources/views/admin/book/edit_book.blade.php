@extends('admin.layouts.master_admin')
@section('content')
<h1 class="mt-4">EDIT BOOK</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Edit Book</li>
</ol>
@error('error')
<p class="text-danger">{{ $message }}</p>
@enderror

@if(Session::get('message'))
    <p class="text-danger">{{ Session::get('message') }}</p>
@endif

<div style="width: 50%">
    <form action="{{ route('update-book', ['id' => $book->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <!-- Tên sách -->
        <div class="mb-3">
            <label for="name" class="form-label fw-bold">Tên Sách</label>
            <input type="text" class="form-control shadow-sm" id="name" name="name" value="{{ $book->name }}" placeholder="Nhập tên sách" required>
            @if($errors->has('name'))
            <p class="text-danger">{{ $errors->first('name') }}</p>
            @endif
        </div>

        <!-- Giá -->
        <div class="mb-3">
            <label for="price" class="form-label fw-bold">Giá</label>
            <input type="text" class="form-control shadow-sm" id="price" name="price" value="{{ $book->price }}" placeholder="Nhập giá sách" required>
            @if($errors->has('price'))
            <p class="text-danger">{{ $errors->first('price') }}</p>
            @endif
        </div>

        <!-- Tác giả -->
        <div class="mb-3">
            <label for="author" class="form-label fw-bold">Tác Giả</label>
            <input type="text" class="form-control shadow-sm" id="author" name="author" value="{{ $book->author }}" placeholder="Nhập tên tác giả" required>
            @if($errors->has('author'))
            <p class="text-danger">{{ $errors->first('author') }}</p>
            @endif
        </div>

        <!-- Số lượng -->
        <div class="mb-3">
            <label for="quantity" class="form-label fw-bold">Số Lượng</label>
            <input type="text" class="form-control shadow-sm" id="quantity" name="quantity" value="{{ $book->quantity }}" placeholder="Nhập số lượng sách" required>
            @if($errors->has('quantity'))
            <p class="text-danger">{{ $errors->first('quantity') }}</p>
            @endif
        </div>

        <!-- Ngày xuất bản -->
        <div class="mb-3">
            <label for="ngay_xuat_ban" class="form-label fw-bold">Ngày xuất bản</label>
            <input type="date" class="form-control shadow-sm" id="ngay_xuat_ban" value="{{ $date }}" name="ngay_xuat_ban" required>
            @if($errors->has('ngay_xuat_ban'))
            <p class="text-danger">{{ $errors->first('ngay_xuat_ban') }}</p>
            @endif
        </div>

        <!-- Ảnh bìa -->
        <div class="mb-3">
            <label for="avatar" class="form-label fw-bold">Ảnh bìa</label>
            <input type="file" class="form-control shadow-sm" id="avatar" name="avatar">
            <input type="hidden" name="avatar_old" value="{{ $book->image }}" > 
            <img src="{{ asset('storage/images/'.$book->image) }}" class="img-thumbnail mt-2" style="width: 100px; height: auto;">
            @if($errors->has('avatar'))
            <p class="text-danger">{{ $errors->first('avatar') }}</p>
            @endif
        </div>

        <!-- Phân loại -->
        <div class="mb-3">
            <label for="category" class="form-label fw-bold">Phân loại</label>
            <select name="category" id="category" class="form-select">
                @foreach($categories as $key => $value)
                <option value="{{ $value['id'] }}" @if($value->id == $book->category_id) selected @endif>
                    {{ $value['name'] }}
                </option>
                @endforeach
            </select>
        </div>

        <!-- Xuất xứ -->
        <div class="mb-3">
            <label for="factory" class="form-label fw-bold">Xuất xứ</label>
            <select name="factory" id="factory" class="form-select">
                @foreach($factories as $key => $value)
                <option value="{{ $value->id }}" @if($value->id == $book->factory_id) selected @endif>
                    {{ $value['name'] }}
                </option>
                @endforeach
            </select>
        </div>

        <!-- Mô tả -->
        <div class="mb-3">
            <label for="description" class="form-label fw-bold">Mô Tả</label>
            <textarea class="form-control shadow-sm" id="description" name="description" rows="10" placeholder="Nhập mô tả về sách">{{ $book->decription }}</textarea>
            @if($errors->has('description'))
            <p class="text-danger">{{ $errors->first('description') }}</p>
            @endif
        </div>

        <div class="mb-3 fw-bold">
            <label for="status" class="form-label d-block">Trạng thái bán</label>
            <div class="d-flex align-items-center gap-3">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="status" id="status_sale" value="1" {{ $book->status == '1' ? 'checked' : '' }}>
                    <label class="form-check-label" for="status_sale">Bán</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="status" id="status_not_sale" value="0" {{ $book->status == '0' ? 'checked' : '' }}>
                    <label class="form-check-label" for="status_not_sale">Chưa bán</label>
                </div>
            </div>
        </div>
        @if($errors->has('status'))
            <p class="text-danger">{{ $errors->first('status') }}</p>
        @endif
        
        <!-- Nút hành động -->
        <div class="d-flex gap-3 justify-content-center">
            <button type="submit" class="btn btn-primary shadow-sm" style="background-color: #7FFFD4; border: none; color: #191970;">Cập nhật</button>
            <a href="{{ route('home-admin') }}" class="btn btn-danger shadow-sm">Huỷ Bỏ</a>
        </div>
    </form>
</div>
@endsection
@include('admin.layouts.footer')
