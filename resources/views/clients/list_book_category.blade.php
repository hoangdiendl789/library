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

    <div class="container">
        <!-- Filter Section -->
        <div class="filter-section">
            <h4>Danh Mục Chính</h4>
            @isset($categories)
                @foreach($categories as $key => $value)
                <a href="{{ route('book.category', ['category' => $value->id]) }}" class="filter-link  @if($value->id == $category_view )bg-info fw-bold text-dark @endif">{{ $value->name }}</a>
                @endforeach
            @endisset
        </div>

        <!-- Product Section -->
        <div class="product-section">
            <div class="product-grid">
                @isset($book)
                @if($book->count() > 0)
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
                @else
                <h1 style="color: #ff5733; font-size: 24px; font-weight: bold; text-align: center; padding: 20px; border: 2px solid #ff5733; border-radius: 10px; background-color: #f8d7da; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); margin-top: 50px; width: 70%; margin-left: auto; margin-right: auto;">
                    Không có sản phẩm cho phân loại này !!!
                </h1>
                @endif
                @endisset
            </div>
        </div>
    </div>
</div>
@endsection
