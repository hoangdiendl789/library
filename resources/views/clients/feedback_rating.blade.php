@extends('layout.master')

@section('title')
Đánh giá sao
@endsection

@section('head')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/feedback-rating.css') }}">
@endsection

@section('content')
<body>
<div class="rating-container">
    <div class="rating-title">Đánh giá sản phẩm</div>
    <form action="{{ route('rating',
     ['book_id' => $book_id,
      'user_id' => $user_id, 
      'comment' => $comment
      ]) 
      }}
      " method="POST">
        @csrf
        <div class="stars">
            <input type="radio" id="star-1" name="rating" value="5">
            <label for="star-1">&#9733;</label>

            <input type="radio" id="star-2" name="rating" value="4">
            <label for="star-2">&#9733;</label>

            <input type="radio" id="star-3" name="rating" value="3">
            <label for="star-3">&#9733;</label>

            <input type="radio" id="star-4" name="rating" value="2">
            <label for="star-4">&#9733;</label>

            <input type="radio" id="star-5" name="rating" value="1">
            <label for="star-5">&#9733;</label>
        </div>
        <button type="submit" class="submit-btn">Gửi đánh giá</button>
    </form>
    <div class="rating-note">Cảm ơn bạn đã đánh giá sản phẩm của chúng tôi!</div>
</div>
</body>
@endsection