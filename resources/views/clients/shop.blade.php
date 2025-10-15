@extends('layout.master')

@section('title')
Shop
@endsection

@include('layout.header')
@include('layout.footer')

@section('head')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/shop.css') }}">
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/style.css') }}">

@endsection

@section('content')
<body>
  <div class="container my-5">
    <div class="row">
      <!-- Sidebar Menu -->
      <div class="col-md-3">
        <div class="card menu-card">
          <div class="menu-card-header">
            Chọn Loại Sách
          </div>
          <ul>
            @isset($categories)
            @foreach($categories as $key => $value)
            <li><a href="{{ route('shop-book-category', ['category' => $value->id]) }}" class="filter-link">{{ $value->name }}</a></li>
            @endforeach
        @endisset
          </ul>
        </div>
      </div>

      <!-- Book Cards -->
      <div class="col-md-9">
        <div class="row g-4">
          @if($book->count())
          @foreach($book as $key => $value)
          <div class="col-md-4 click-view" data-id={{ $value->id }}>
            <div class="book-card">
                <a href="{{ route('book-detail', ['id'=> $value->id]) }}">
                    <img src="{{ asset('storage/images/'. $value->image) }}" class="img-fluid" alt="Book Cover">
                </a>
              <div class="p-3">
                <h6 class="book-title text-truncate">{{ $value->name }}</h6>
                <div class="d-flex justify-content-between align-items-center mt-2">
                  <span class="price">{{ number_format($value->price) }} đ</span>
                </div>
                <div class="d-flex">
                    @for($i = 0; $i < $value->avg_rating; $i++)
                    <div class="stars">★</div>
                    @endfor
                    @for($i = 0; $i < 5 - $value->avg_rating; $i++)
                    <div class="stars">☆</div>
                    @endfor
                </div>
              </div>
            </div>
          </div>
          @endforeach
          @else
          <h1 style="color: #ff5733; font-size: 24px; font-weight: bold; text-align: center; padding: 20px; border: 2px solid #ff5733; border-radius: 10px; background-color: #f8d7da; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); margin-top: 50px; width: 70%; margin-left: auto; margin-right: auto;">
              Không có sản phẩm cho phân loại này !!!
          </h1>
          @endif
        </div>
      </div>
    </div>
  </div>
</body>
<script>
  $(".click-view").click(function(){
      var id = $(this).data('id')
      console.log(id)
      $.ajax({
          url : '/count-view/' + id ,
          type: 'post',
          data : {
              _token : '{{ csrf_token() }}'
          },
          success: function(response){
              console.log(response.message)
          }
      })
  })
  </script>
@endsection
