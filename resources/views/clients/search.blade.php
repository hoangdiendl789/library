@extends('layout.master')

@section('title')
Tìm kiếm sách
@endsection

@include('layout.header')
@include('layout.footer')

@section('head')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/style.css') }}">
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/search.css') }}">
@endsection

@section('content')
<div class="main-container">
    <!-- Search Bar -->
    <div class="search-bar">
        <form action="{{ route('search-book') }}" method="POST">
            @csrf
            <input type="text" name="value" placeholder="Nhập tên sách hoặc từ khóa..." required>
            <button type="submit">Tìm kiếm</button>
        </form>
    </div>

    <div class="container">
        <!-- Filter Section -->
        <div class="filter-section">
            <h3>Lọc Theo</h3>
            <h4>Danh Mục Chính</h4>
            @isset($categoriesS)
                @foreach($categoriesS as $key => $value)
                <a href="{{ route('search-book-category', ['search' => $valueSearch, 'category' => $value->id]) }}" class="filter-link">{{ $value->name }}</a>
                @endforeach
            @endisset
        </div>

        <!-- Product Section -->
        <div class="product-section">
            <div class="header">
                @isset($book)
                <h2 class="text-success">Kết Quả Tìm Kiếm: "{{ $valueSearch }}" 
                    @isset($category_view)
                        và Loại : {{ $category_view }}
                    @endisset
                    ({{ $book->count() }} Kết Quả)</h2>
                @endisset
            </div>

            <div class="product-grid">
                @isset($book)
                @foreach($book as $key => $value)
                <div class="product-card">
                    <a href="{{ route('book-detail', ['id'=> $value->id]) }}">
                        <img src="{{ asset('storage/images/'. $value->image) }}" alt="Dora The Explorer">
                    </a>
                    <h4>{{ $value->name }}</h4>
                    <p class="price">{{ number_format($value->price) }}đ</p>
                    <div class="stars">
                        @for($i = 0; $i < $value->avg_rating; $i++)
                        <span class="star filled">★</span>
                        @endfor
                        @for($i = 0; $i < 5 - $value->avg_rating; $i++)
                        <span class="star">☆</span>
                        @endfor
                    </div>
                </div>
                @endforeach
                @endisset
            </div>
        </div>
    </div>
</div>
@endsection
