@extends('layout.master')

@section('title')
Kiểm tra thanh toán
@endsection


@section('head')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/checkout.css') }}">
@endsection

@section('content')
<div class="order-confirmation container-fluid bg-light py-5">
    <div class="container">
        <div class="order-header d-flex justify-content-between align-items-center pb-3 border-bottom">
            <h2 class="order-title h5 mb-0 text-success fw-bold">XÁC NHẬN ĐƠN HÀNG</h2>
            <a href="{{ route('home') }}" class="btn btn-outline-danger btn-sm order-cancel">Huỷ bỏ</a>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="order-form">
            @csrf
            <div class="row mt-4">
                <div class="col-lg-8">
                    <div class="order-details card shadow-sm mb-4">
                        <div class="card-body">
                            <div class="order-shipping mb-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="shipping-date me-3 text-muted fw-bold"></span>
                                    <span class="shipping-badge badge rounded-pill bg-info text-white">SHIPPING</span>
                                </div>
                            </div>
                            <table class="order-table table">
                                <tbody>
                                    @foreach($productCart as $key => $value)
                                    <tr>
                                        <div class="order-product d-flex align-items-center pb-3">
                                            <div class="product-image me-3">
                                                <img src="{{ asset('storage/images/'.$value->image) }}" alt="" width="50" class="rounded">
                                            </div>
                                            <div class="product-info d-grid me-3">
                                                <a href="#" class="product-name text-decoration-none fw-bold">{{  $value->name }}</a>
                                                @if($value->sale_price != 0)
                                                    <div class="product-origin small text-success">Price: {{  $value->sale_price }}đ</div>
                                                @else
                                                    <div class="product-origin small text-success">Price: {{  $value->price }}đ</div>
                                                @endif
                                                <div class="product-category small text-muted"></div>
                                            </div>
                                            <div class="product-quantity-price d-flex ms-auto">
                                                <div class="product-quantity text-center me-5">Quantity: {{  $value->quantity }}</div>
                                            </div>
                                        </div>
                                        <hr>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="order-summary table-light">
                                    <tr>
                                        <td colspan="2" class="summary-label">Tổng tiền:</td>
                                        <td class="summary-value text-end fw-bold text-danger">{{ number_format($subtotal) }}đ</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="summary-label">Vận chuyển:</td>
                                        <td class="summary-value text-end">30.000đ</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="summary-label">Thuế(10%):</td>
                                        <td class="summary-value text-end">{{ number_format($tax) }}đ</td>
                                    </tr>
                                    @if($data['discount'] != 0)
                                        <tr>
                                            <td colspan="2" class="summary-label">Phần trăm giảm:</td>
                                            <td class="summary-value text-end fw-bold text-danger">-{{ $data['percent'] }}%</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="summary-label">Số tiền giảm:</td>
                                            <td class="summary-value text-end fw-bold text-danger">-{{ number_format($data['discount']) }}đ</td>
                                        </tr>
                                    @endif
                                    <tr class="total-row fw-bold">
                                        <td colspan="2" class="total-label">Số tiền phải thanh toán:</td>
                                        <td class="total-value text-end fw-bold text-danger">{{ number_format($data['total_price']) }}đ</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="customer-info card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="customer-title fw-bold">Thông tin nhận hàng</h5>
                            <div class="mb-3">
                                <h6 class="label text-info">Họ và Tên:</h6>
                                <input class="customer-name text-muted w-100" value="{{ Auth::user()->name }}" type="text" name="guest_name" required>
                            </div>
                            <div class="mb-3">
                                <h6 class="label text-info">Số điện thoại:</h6>
                                <input class="customer-phone text-muted w-100" type="text" value="{{ Auth::user()->phone }}" required name="phone">
                            </div>
                                <input class="customer-email text-muted w-100" type="hidden" required name="email" value="{{ Auth::user()->email }}">
                            <div class="mb-3">
                                <h6 class="label text-info">Địa chỉ:</h6>
                                <input class="customer-address text-muted w-100" type="text" value="{{ Auth::user()->address }}" required name="address">
                            </div>
                            <div class="mb-3">
                                <h6 class="label text-info">Ghi chú:</h6>
                                <textarea class="customer-note text-muted w-100" rows="3" name="note" placeholder="Mời bạn nhập ghi chú"></textarea>
                            </div>
                            <div class="mb-3">
                                <h6 class="label text-info">Hình thức thanh toán:</h6>
                                <div class="payment-method-options">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment" id="payment_method_cod" value="cod" checked>
                                        <label class="form-check-label" for="payment_method_cod">
                                            Thanh toán khi nhận hàng (COD)
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment" id="payment_method_bank" value="bank">
                                        <label class="form-check-label" for="payment_method_bank">
                                            Chuyển khoản ngân hàng
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment" id="payment_method_online" value="online_payment">
                                        <label class="form-check-label" for="payment_method_online">
                                            Thanh toán trực tuyến
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3" id="qr-container" style="display: none;">
                                <h6 class="label text-info">Quét mã QR để chuyển khoản:</h6>
                                <img id="qr-image" src="{{ asset('storage/images/qr_placeholder.png') }}" alt="QR Code" class="img-fluid rounded">
                            </div>
                            
                            
                        </div>
                    </div>
                    <input type="hidden" name="percent" value="{{  $data['percent'] }}">
                    <input type="hidden" name="vat" value="{{ $tax }}">
                    <input type="hidden" name="discount" value="{{ $data['discount'] }}">
                    <input type="hidden" name="total" value="{{ $data['total_price'] }}">
                    <input type="hidden" name="subtotal" value="{{ $subtotal }}">
                    <button  class="btn btn-success order-btn">Đặt hàng</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    $(document).ready(function () {
        $('input[name="payment"]').on('change', function () {
            if ($(this).val() === 'bank') {
                $('#qr-container').show();
                $('#qr-image').attr('src', '{{ asset("storage/images/qr_placeholder.png") }}');
            } else {
                $('#qr-container').hide();
            }
        });
    });
</script>
@endsection
