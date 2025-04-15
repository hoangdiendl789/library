@section('footer')


<footer id="footer" class="padding-large">
    <div class="container">
        <div class="row">
            <div class="footer-top-area">
                <div class="row d-flex flex-wrap justify-content-between">
                    <div class="col-lg-3 col-sm-6 pb-3">
                        <div class="footer-menu">
                            <img src="{{ asset('clients/images/main-logo.png') }}" alt="logo" class="img-fluid mb-2">
                            <p>Dù là những điều nhỏ bé, hãy sống trọn
                                 vẹn và vượt qua khó khăn. Hãy để sự vững chãi 
                                 và quyết tâm dẫn lối, như cách sự kiên trì giúp ta 
                                 vượt qua mọi thử thách.</p>
                            <div class="social-links">
                                <ul class="d-flex list-unstyled">
                                    <li>
                                        <a href="#">
                                            <svg class="facebook">
                                                <use xlink:href="#facebook" />
                                            </svg>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <svg class="instagram">
                                                <use xlink:href="#instagram" />
                                            </svg>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <svg class="twitter">
                                                <use xlink:href="#twitter" />
                                            </svg>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <svg class="linkedin">
                                                <use xlink:href="#linkedin" />
                                            </svg>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <svg class="youtube">
                                                <use xlink:href="#youtube" />
                                            </svg>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 pb-3">
                        <div class="footer-menu text-capitalize">
                            <h5 class="widget-title pb-2">Liên Kết Nhanh</h5>
                            <ul class="menu-list list-unstyled text-capitalize">
                                <li class="menu-item mb-1">
                                    <a href="#">Home</a>
                                </li>
                                <li class="menu-item mb-1">
                                    <a href="#">About</a>
                                </li>
                                <li class="menu-item mb-1">
                                    <a href="#">Shop</a>
                                </li>
                                <li class="menu-item mb-1">
                                    <a href="#">Blogs</a>
                                </li>
                                <li class="menu-item mb-1">
                                    <a href="#">Contact</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 pb-3">
                        <div class="footer-menu text-capitalize">
                            <h5 class="widget-title pb-2">Trợ giúp & Thông tin </h5>
                            <ul class="menu-list list-unstyled">
                                <li class="menu-item mb-1">
                                    <a href="#">Theo dõi đơn hàng của bạn</a>
                                </li>
                                <li class="menu-item mb-1">
                                    <a href="#">Chính sách trả hàng</a>
                                </li>
                                <li class="menu-item mb-1">
                                    <a href="#">Vận chuyển + Giao hàng</a>
                                </li>
                                <li class="menu-item mb-1">
                                    <a href="#">Liên hệ với chúng tôi</a>
                                </li>
                                <li class="menu-item mb-1">
                                    <a href="#">Câu hỏi thường gặp</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 pb-3">
                        <div class="footer-menu contact-item">
                            <h5 class="widget-title text-capitalize pb-2">Liên hệ</h5>
                            <p>Bạn có thắc mắc hoặc góp ý gì không?
                                @if(Auth::check())
                            <form action="{{ route('contact.store') }}" method="POST">
                                @csrf
                                <input type="text" name="content" placeholder="Bạn góp ý gì ?">
                                <button>Gửi</button>
                            </form>
                            @endif
                            <p class="mt-2">Nếu bạn cần hỗ trợ? Chỉ cần gọi cho chúng tôi.
                                 <a href="#" class="text-decoration-underline">
                                    0378 983 123</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<hr>
<div id="footer-bottom" class="mb-2">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between">
            <div class="ship-and-payment d-flex gap-md-5 flex-wrap">
                <div class="shipping d-flex">
                    <p>Vận chuyển</p>
                    <div class="card-wrap ps-2">
                        <img src="{{ asset('clients/images/dhl.png') }}" alt="visa">
                        <img src="{{ asset('clients/images/shippingcard.png') }}" alt="mastercard">
                    </div>
                </div>
                <div class="payment-method d-flex">
                    <p>Các phương thức thanh toán:</p>
                    <div class="card-wrap ps-2">
                        <img src="{{ asset('clients/images/visa.jpg') }}" alt="visa">
                        <img src="{{ asset('clients/images/mastercard.jpg') }}" alt="mastercard">
                        <img src="{{ asset('clients/images/paypal.jpg') }}" alt="paypal">
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>Mua bán và là thư viện sách uy tín hàng đầu Việt Nam
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
