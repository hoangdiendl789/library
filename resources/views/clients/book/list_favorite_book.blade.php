@extends('layout.master')

@section('title')
Danh sách yêu thích
@endsection

@section('head')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/favorite.css') }}">
@endsection

@section('content')
<body>
    <div class="container ">
        <div class="row gap-4">
            <a href="{{ route('home') }}" 
            class="btn btn-small-secondary mb-4 text-start" 
            style="font-size: 10px;  padding: 3px 8px; /* Giảm padding ngang */margin-left: 0; width: auto; /* Cho phép nút tự co giãn theo nội dung */background: linear-gradient(90deg, #6a11cb, #2575fc); color: white; text-decoration: none; border-radius: 4px; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2); transition: all 0.3s ease;">
            &larr; Quay Lại
            </a>
            <h1 class="text-center mb-4" style=" font-family: 'Arial, sans-serif'; color: #4CAF50;text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);background: linear-gradient(90deg, #ff7e5f, #feb47b);-webkit-background-clip: text;-webkit-text-fill-color: transparent;animation: fadeIn 2s ease-in-out;padding: 10px;border-bottom: 2px solid #4CAF50;">
            Danh Sách Sách Yêu Thích
            </h1>
            <!-- Loop qua danh sách sách yêu thích -->
            @foreach($favorite as $key => $value)
            <div class="book-card {{ $value->id_f }}">
                <a href="{{ route('book-detail', ['id'=> $value->id]) }}">
                    <img src="{{ asset('storage/images/'. $value->image) }}" alt="Book Image" class="book-image">
                </a>
                <div class="book-info">
                    <div class="book-title">{{ $value->name }}</div>
                    <div class="book-author">Tác giả: {{ $value->author }}</div>
                </div>
                <button class="delete-button" data-id="{{  $value->id_f }}" >X</button>
            </div>
            @endforeach
        </div>
    </div>
</body>
 <!-- The Modal Thong bao-->
 <div class="modal fade show" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class=" modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content w-50 mx-auto bg-info">
            <div class="modal-body text-center fw-bold text-danger">
                ....
            </div>
        </div>
    </div>
</div>

<script>
    $(".delete-button").click(function(){
        var id = $(this).data('id')
        console.log(id)
        $.ajax({
            url : '/delete-favorite-book/' + id,
            type: 'delete',
            data: {
                _token : '{{ csrf_token() }}'
            },
            success : function(response){
                $(`.${id}`).remove();
                $(".modal-body").text(response.message)
                new bootstrap.Modal("#exampleModal").show();
            },
            error: function() {
                console.log('Đã xảy ra lỗi')
            }
        })
    })
    </script>
@endsection