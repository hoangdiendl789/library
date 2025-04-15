@section('header')
<div id="preloader" class="preloader-container">
    <div class="book">
        <div class="inner">
            <div class="left"></div>
            <div class="middle"></div>
            <div class="right"></div>
        </div>
        <ul>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
        </ul>
    </div>
</div>
<header id="header" class="site-header">

    <div class="top-info border-bottom d-none d-md-block ">
        <div class="container-fluid">
            <div class="row g-0">
                <div class="col-md-4">
                    <p class="fs-6 my-2 text-center text-success">Cần hỗ trợ hãy liên hệ qua : 0378 983 204</a></p>
                </div>
                <div class="col-md-4 border-start border-end">
                    <p class="fs-6 my-2 text-center">Nhiều ưu đã hấp dẫn hãy trải nghiệm ngay <a class="text-decoration-underline text-danger" href="index.html">Shop Now</a></p>
                </div>
                <div class="col-md-4">
                    <p class="fs-6 my-2 text-center text-info">Giao hàng trong 2-3 ngày làm việc và trả hàng miễn phí</p>
                </div>
            </div>
        </div>
    </div>

    <nav id="header-nav" class="navbar navbar-expand-lg py-3">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('clients/images/main-logo.png') }}" class="logo">
            </a>
            <button class="navbar-toggler d-flex d-lg-none order-3 p-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#bdNavbar" aria-controls="bdNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <svg class="navbar-icon">
                    <use xlink:href="#navbar-icon"></use>
                </svg>
            </button>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="bdNavbar" aria-labelledby="bdNavbarOffcanvasLabel">
                <div class="offcanvas-header px-4 pb-0">
                    <a class="navbar-brand" href="index.html">
                        <img src="{{ asset('clients/images/main-logo.png') }}" class="logo">
                    </a>
                    <button type="button" class="btn-close btn-close-black" data-bs-dismiss="offcanvas" aria-label="Close" data-bs-target="#bdNavbar"></button>
                </div>
                <div class="offcanvas-body">
                    <ul id="navbar" class="navbar-nav text-uppercase justify-content-start justify-content-lg-center align-items-start align-items-lg-center flex-grow-1">
                        <li class="nav-item">
                            <a class="nav-link me-4 active" href="index.html">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link me-4" href="{{ route('shop') }}">Shop</a>
                        </li>
                        @if(Auth::check())
                        <li class="nav-item">
                            <a class="nav-link me-4" href="{{ route('blog') }}">Blog</a>
                        </li>
                        @else
                        <a data-bs-toggle="modal" data-bs-target="#myModal">
                            <li class="nav-item">
                                <a class="nav-link me-4" href="{{ route('blog') }}">Blogs</a>
                            </li>
                        </a>
                        @endif
                        
                        <li class="nav-item dropdown" style="position: relative;">
                            <a class="nav-link me-4 dropdown-toggle" style="font-weight: bold; color: #010a14; padding: 0.5rem 1rem; border-radius: 5px; transition: background-color 0.3s ease;" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                                Category
                            </a>
                            <ul class="dropdown-menu animate slide border" style="background: #f9f9f9; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); border-radius: 8px; padding: 0.5rem; transition: opacity 0.3s ease;">
                                @foreach($categories as $key => $value)
                                <li style="padding: 0.3rem 0;">
                                    <a href="{{ route('book.category', ['category' => $value->id]) }}" class="filter-link" style="display: block; padding: 0.5rem 1rem; color: #555; text-decoration: none; border-radius: 5px; transition: background-color 0.3s ease;">
                                        {{ $value->name }}
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </li>
                        
                    </ul>
                    <div class="user-items d-flex">
                        <ul class="d-flex justify-content-end list-unstyled mb-0">
                            <li class="search-item pe-3">
                                <a class="search-button">
                                    <svg class="search">
                                        <use xlink:href="#search"></use>
                                    </svg>
                                </a>
                            </li>
                            <li class="pe-3">

                                @if(Auth::check())
                                <a href="{{ route('cart', ['id' => Auth::id()]) }}" >
                                    <svg class="user">
                                        <use xlink:href="#cart"></use>
                                    </svg>
                                </a>
                                @else
                                <a  data-bs-toggle="modal" data-bs-target="#myModal">
                                    <svg class="user">
                                        <use xlink:href="#cart"></use>
                                    </svg>
                                </a>
                                @endif
                            </li>
                            <li class="wishlist-dropdown dropdown pe-3">
                                @if(Auth::check())
                                <a href="{{ route('list-favorite', ['id' => Auth::id()]) }}" class="dropdown-toggle">
                                    <svg class="wishlist">
                                        <use xlink:href="#heart"></use>
                                    </svg>
                                </a>
                                @else
                                <a class="dropdown-toggle" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                                    <svg class="wishlist">
                                        <use xlink:href="#heart"></use>
                                    </svg>
                                </a>
                                @endif
                                <a id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                    <svg class="cart ">
                                        <use xlink:href="#user"></use>
                                    </svg>
                                </a>
                                <ul class="dropdown-menu shadow-lg rounded-3 border-0" aria-labelledby="dropdownMenuButton">
                                    @if(Auth::check())
                                    <li>
                                        <a href="{{ route('logout') }}" class="dropdown-item d-flex align-items-center gap-2 py-2">
                                            <i class="bi bi-box-arrow-right"></i> Đăng xuất
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('history.order', Auth::id()) }}" class="dropdown-item d-flex align-items-center gap-2 py-2">
                                            <i class="bi bi-clock"></i></i> Lịch sử 
                                        </a>
                                    </li>
                                    @else
                                    <li>
                                        <a href="{{ route('show-login') }}" class="dropdown-item d-flex align-items-center gap-2 py-2">
                                            <i class="bi bi-box-arrow-in-right"></i> Đăng nhập
                                        </a>
                                    </li>
                                    @endif


                                </ul>
                            </li>
                    </div>
                </div>
                </li>
                </ul>
            </div>
        </div>
        </div>
        </div>
    </nav>

</header>

@yield('slider')

<!-- The Modal -->
<div class="modal" id="myModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Thông báo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                Bạn hãy đăng nhập để trãi nghiệm tính năng
            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Thoát</button>
                <a href="{{ route('show-login') }}" class="btn btn-success" data-dismiss="modal">Đăng nhập</a>
            </div>

        </div>
    </div>
</div>
<script>
    $(".search-item").click(function() {
        window.location.href = "search"
    })

</script>
@endsection

