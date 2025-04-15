    @extends('layout.master')

    @section('title')
    Chi tiết sách
    @endsection

    @section('head')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/book-detail.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/style.css') }}">
    @endsection

    @include('layout.header')
    @include('layout.footer')

    @section('content')
    @if($errors->has('error'))
    <p class="border border-danger rounded p-2 text-center text-danger m-3 mx-auto" style="width: 300px; font-size: 14px;">
        {{ $errors->first('error') }}
    </p>
    @endif
    <div class="container">

        <div class="product-card">
            <!-- Image Section -->
            <div class="image-section">
                <img src="{{ asset('storage/images/'.$book->image) }}" alt="Product Image" class="product-image">
            </div>

            <!-- Info Section -->
            <div class="info-section">
                <h1>{{ $book->name }}</h1>
                <div class="author">
                    Nơi sản xuất: <b>{{ $book->fac_name }}</b> | Tác giả: <b>{{ $book->author }}</b>
                </div>
                <div class="ratings">
                    <span>({{ $rating->sum_rating }} đánh giá)</span> | <span>Đã mua: {{ $quantity_order }}</span>
                </div>
                <div class="flash-sale">
                    <span>HIGH-DEMAND BOOK</span>
                </div>
                <div class="price">
                    <span class="">Giá: </span>
                    <span class="discounted-price">{{ number_format($book->price) }}đ</span>
                </div>
                <input type="number" id="number" class="w-25" value="1">
                <div class="actions">
                    @if(Auth::check())
                    <button class="add-to-cart" data-id-user="{{ Auth::id() }}" data-id-book="{{ $book->id }}">Thêm vào giỏ hàng</button>
                    <button class="add-to-favorite" data-id-user="{{ Auth::id() }}" data-id-book="{{ $book->id }}">Yêu thích</button>
                    @else
                    <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal1">Thêm vào giỏ hàng</button>
                    <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal1">Yêu thích</button>
                    @endif
                </div>
                <div class="shipping">
                    <p><span>Thời gian phát hành:</span> {{$date }}</p>
                </div>
                <div class="details">
                    <div><span>Mã hàng: </span> {{ $book->id }}</div>
                    <div><span>Số lượng: </span>{{ $book->quantity }}</div>
                    <div><span>Tên tác giả: </span>{{ $book->author }}</div>
                    <div><span>Thể loại: </span>{{ $book->cate_name }}</div>
                    <div><span>Nơi sản xuất: </span>{{ $book->fac_name }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="reviews-section row">
            <div class="col-md-6">
                <h2>Đánh giá sản phẩm</h2>
                <div class="rating-summary">
                    <div class="rating-overview">
                        <span class="rating-score">{{ $rating->avg_rating }}</span>
                        <span>/5</span>
                        <div class="rating-stars">
                            <div class="rating  d-flex align-items-center">
                                @for($i = 0 ; $i < $rating->avg_rating ; $i++ )
                                    <div class="star-rating animated-stars">
                                        <input type="radio" id="star1" name="rating" value="{{ $i+1 }}">
                                        <label for="star1" class="bi bi-star-fill star-rating-checked"></label>
                                    </div>
                                    @endfor
                                    @for($i = 0 ; $i < 5- $rating->avg_rating ; $i++ )
                                        <div class="star-rating animated-stars">
                                            <input type="radio" id="star1" name="rating" value="{{ $i+1 }}">
                                            <label for="star1" class="bi bi-star-fill"></label>
                                        </div>
                                        @endfor
                            </div>

                        </div>
                        <span>({{ $rating->sum_rating }} đánh giá)</span>
                    </div>
                    <div class="rating-details">
                        @foreach($countRating as $key => $crt)
                        <div class="rating-bar">
                            <span>{{ $key }} sao</span>
                            <div class="bar-container">
                                <div class="bar" style="width: 0%;"></div>
                            </div>
                            <span>{{ $crt }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="create-cmt">
                    <h3>Bình luận</h3>
                    @if(Auth::check())
                    <div class="comment-form">
                        <form action="{{ route('comment', ['book_id'=> $book->id, 'user_id' =>Auth::id()]) }}" method="GET">
                            @csrf
                            <textarea name="comment" placeholder="Viết bình luận của bạn..." rows="3" required></textarea>
                            <button class="submit-comment">🚀 Gửi bình luận</button>
                        </form>
                    </div>
                    @else
                    <div class="review-note">
                        Chỉ có thành viên mới có thể viết nhận xét. Vui lòng <a href="{{ route('show-login') }}">đăng nhập</a> hoặc <a href="{{ route('show-form-create') }}">đăng ký</a>.
                    </div>
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <!-- Thêm Phần Bình Luận -->
                <h3>Bình luận của khách</h3>
                <div class="comment-list">
                    @foreach($feedback as $key => $value)
                    <div class="comment">
                        <span class="username">{{ $value->name }}</span>
                        <span class="comment-date">{{ $value->time }}</span>
                        <p>{{ $value->comment }}</p>
                    </div>
                    @endforeach
                    {{ $feedback->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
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

    </div>

    {{-- modal login --}}

    <div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Thông báo</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Bạn hãy đăng nhập để trải nghiệm tính năng này.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Thoát</button>
                    <a href="{{ route('show-login') }}" class="btn btn-success">Đăng nhập</a>
                </div>
            </div>
        </div>
    </div>

{{-- addfavorite --}}
    <script>
        $(".add-to-favorite").click(function() {
            var book_id = $(this).data('id-book')
            var user_id = $(this).data('id-user')
            console.log([
                book_id
                , user_id
            ])
            $.ajax({
                url: '/favorite/' + book_id + '/' + user_id
                , type: 'POST'
                , data: {
                    _token: '{{csrf_token() }}'
                }
                , success: function(response) {
                    console.log(response.message)
                    $(".modal-body").text(response.message)
                    new bootstrap.Modal("#exampleModal").show()
                }
                , error: function() {
                    console.log('Đã xảy ra lỗi')
                }
            })
        })

    </script>
{{-- addcart --}}
<script>
    $(".add-to-cart").click(function() {
        var book_id = $(this).data('id-book')
        var user_id = $(this).data('id-user')
        var quantity = $("#number").val();
        console.log([
            book_id
            , user_id,
            quantity
        ])
        $.ajax({
            url: '/create-cart/' + book_id + '/' + quantity + '/' + user_id
            , type: 'POST'
            , data: {
                _token: '{{csrf_token() }}'
            }
            , success: function(response) {
                console.log(response.message)
                $(".modal-body").text(response.message)
                new bootstrap.Modal("#exampleModal").show()
            }
            , error: function() {
                console.log('Đã xảy ra lỗi')
            }
        })
    })

</script>

    @endsection

