@extends('layout.master')

@section('title')
Giỏ hàng
@endsection

@section('head')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/cart.css') }}">
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/style.css') }}">
@endsection

@include('layout.header')
@include('layout.footer')

@section('content')
<body>
    <div class="cart-container">
        <div class="extra">
            @if(!$carts->isEmpty())
            <!-- Example Book Items -->
            @foreach($carts as $key => $value)
            <div class="cart-item {{ $value->id_cart }}">
                <a href="{{ route('book-detail', ['id'=> $value->id]) }}">
                    <img src="{{ asset('storage/images/'.$value->image  ) }}" alt="Book Image" class="book-image">
                </a>
                <div class="book-details">
                    <p class="book-title">{{ $value->name }}</p>
                    <p class="book-author">Author: {{ $value->author }}</p>
                    <p class="book-id">ID:{{ $value->id }}</p>
                    @if($value->sale_price != 0)
                    <p class="price">Price:{{ number_format($value->sale_price) }}đ</p>
                    @else
                    <p class="price">Price:{{ number_format($value->price) }}đ</p>
                    @endif
                </div>
                <div class="cart-controls">
                    <div class="quantity-controls">
                        <form method="POST" action="{{ route('reduce.cart',$value->id_cart) }}">
                            @csrf
                            <button class="reduce"  data-cart="{{ $value->id_cart }}">-</button>
                        </form>
                        <input type="text" class="quantity quantity{{ $value->id_cart }}" value="{{ $value->quantity }}">
                        <form method="POST" action="{{ route('increase.cart',$value->id_cart) }}">
                            @csrf
                            <button class="increase" data-cart="{{ $value->id_cart }}">+</button>
                        </form>
                    </div>
                    <button class="remove-button delete" data-cart="{{ $value->id_cart }}"><i class="fas fa-trash"></i></button>
                </div>
            </div>
            @endforeach
            <div class="order-summary">
                <h3>Thông tin đơn hàng</h3>
            
                <form method="GET" action="{{ route('cart', Auth::id()) }}">
                    @csrf
                    <div class="form-group">
                        <label for="coupon">Nhập mã giảm giá:</label>
                        <input type="text" id="coupon" value="@if($discountValue != "")
                                                                {{ $discountValue }}
                                                            @endif
                        " name="coupon_code" placeholder="Mã giảm giá">
                        <button type="submit" class="apply-coupon">Áp dụng</button>
                        @if($discount != 0)
                        <a  href="{{ route('cart', ['id' => Auth::id()]) }}" class="apply-coupon-delete">Huỷ bỏ</a>
                        @endif
                    </div>
                </form>
            
                <ul>
                    <li>Tạm tính: <span>{{ number_format($subtotal) }}đ</span></li>
                    <li>Thuế (10%): <span>{{ number_format($tax) }}đ</span></li>
                    <li>Phí ship: <span>30.000đ</span></li>
                    @if($discount != 0)
                    <li class="text-danger">Phần trăm giảm: <span>-{{ ($percent) }}%</span></li>
                    <li class="text-danger">Giảm giá: <span>-{{ number_format($discount) }}đ</span></li>
                    @endif
                    <li class="total">Tổng cộng: <span>{{ number_format($total) }}đ</span></li>
                </ul>
            
                <form action="{{ route('checkout') }}" method="POST">
                    @csrf
                    <input type="hidden" name="total_price" value="{{ $total }}">
                    <input type="hidden" name="percent" value="{{ $percent }}">
                    <input type="hidden" name="discount" value="{{ $discount }}">
                    <button class="checkout-button">Mua hàng</button>
                </form>
            </div>
            
            @else
            <div class="cart-empty">
                <a class="animated-text">Giỏ hàng hổng có gì cả!!!!</a>
            </div>
            @endif
        </div>

        <div class="cart-empty d-none">
            <a class="animated-text">Giỏ hàng hổng có gì cả!!!!</a>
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
</body>
{{-- xoa --}}
<script>
    $(".delete").click(function() {
        var id_cart = $(this).data('cart')
        console.log(id_cart)
        $.ajax({
            url: '/delete/' + id_cart
            , type: 'delete'
            , data: {
                _token: '{{ csrf_token() }}'
            }
            , success: function(response) {
                console.log(response.status)
                if (response.status == 200) {
                    $(`.${id_cart}`).remove()
                }
            }
            , error: function() {
                console.log('Đã xảy ra lỗi')
            }

        })
    })

</script>
@endsection

