<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Dashboard - Library Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="{{ URL::asset('admin/css/styles.css')  }}" rel="stylesheet" />
    <link href="{{ URL::asset('admin/css/manager-book.css')  }}" rel="stylesheet" />
    <link href="{{ URL::asset('admin/css/loan-slip.css')  }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand" href="{{ route('home-admin') }}" 
        style="
        display: inline-flex; 
        align-items: center; 
        justify-content: center; 
        margin: 13px;
        height: 35px; 
        font-family: 'Poppins', sans-serif; 
        font-weight: bold; 
        font-size: 24px; 
        color: #4CAF50; 
        text-transform: uppercase; 
        letter-spacing: 2px; 
        padding: 0 20px; 
        border-radius: 8px; 
        box-shadow: 0 0 10px rgba(76, 175, 80, 0.8), 0 0 20px rgba(76, 175, 80, 0.5); 
        transition: all 0.3s ease;">
            BOOKLY
        </a>



        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        <!-- Navbar Search-->
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group">
                <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
            </div>
        </form>
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <!-- Nút dropdown -->
                <a class="nav-link dropdown-toggle text-secondary" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user fa-fw"></i>
                </a>

                <!-- Danh sách dropdown -->
                <ul class="dropdown-menu dropdown-menu-end bg-light shadow-lg" aria-labelledby="navbarDropdown">
                    @if(!Auth::check())
                    <li>
                        <a class="dropdown-item text-dark fw-semibold" href="{{ route('show-login') }}">
                            <i class="fas fa-sign-in-alt me-2 text-success"></i> Login
                        </a>
                    </li>
                    @endif
                    <li>
                        <a class="dropdown-item text-dark fw-semibold" href="#!">
                            <i class="fas fa-cog me-2 text-warning"></i> Settings
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item text-dark fw-semibold" href="#!">
                            <i class="fas fa-list me-2 text-info"></i> Activity Log
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    @if(Auth::check())
                    <li>
                        <a class="dropdown-item text-dark fw-semibold" href="{{ route('logout') }}">
                            <i class="fas fa-sign-out-alt me-2 text-danger"></i> Logout
                        </a>
                    </li>
                    @endif

                </ul>
            </li>
        </ul>

    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Main Part</div>
                        <a class="nav-link" href="{{ route('home-admin') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        <a href="{{ route('list.contacts') }}" class="nav-link" >
                            <div class="sb-nav-link-icon"><i class="bi bi-bell"></i></div>
                            <div class="position-relative">
                                <span class="me-3">Contacts</span>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    @isset($quantityEmail)
                                    {{ $quantityEmail->count() }}
                                    @endisset
                                <span class="visually-hidden"></span>
                            </div>
                        </a>
                        <div class="sb-sidenav-menu-heading">Menu</div>
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts1" aria-expanded="false" aria-controls="collapseLayouts">
                            <div class="sb-nav-link-icon">
                                <i class="fas fa-columns"></i>
                            </div>
                            Book
                            <div class="sb-sidenav-collapse-arrow">
                                <i class="fas fa-angle-down"></i>
                            </div>
                        </a>
                        <div class="collapse" id="collapseLayouts1" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="{{ route('manager-book') }}">Manager Book</a>
                                <a class="nav-link" href="{{ route('author-statistics-by-book') }}">Manager BooksPerAuthor</a>
                                <a class="nav-link" href="{{ route('create-book') }}">Add Book</a>
                            </nav>
                        </div>
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts2" aria-expanded="false" aria-controls="collapseLayouts">
                            <div class="sb-nav-link-icon">
                                <i class="fas fa-columns"></i>
                            </div>
                            User
                            <div class="sb-sidenav-collapse-arrow">
                                <i class="fas fa-angle-down"></i>
                            </div>
                        </a>
                        <div class="collapse" id="collapseLayouts2" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a href="{{ route('manager-user') }}" class="nav-link" >Manager user</a>
                            </nav>
                        </div>
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts3" aria-expanded="false" aria-controls="collapseLayouts">
                            <div class="sb-nav-link-icon">
                                <i class="fas fa-columns"></i>
                            </div>
                           Slider
                            <div class="sb-sidenav-collapse-arrow">
                                <i class="fas fa-angle-down"></i>
                            </div>
                        </a>
                        <div class="collapse" id="collapseLayouts3" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a href="{{ route('slide') }}" class="nav-link" >
                                    Add slide
                                </a>
                                    <a href="{{ route('list.slide') }}" class="nav-link" >
                                    Manager Silde
                                </a>
                            </nav>
                        </div>
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts4" aria-expanded="false" aria-controls="collapseLayouts">
                            <div class="sb-nav-link-icon">
                                <i class="fas fa-columns"></i>
                            </div>
                           Order
                            <div class="sb-sidenav-collapse-arrow">
                                <i class="fas fa-angle-down"></i>
                            </div>
                        </a>
                        <div class="collapse" id="collapseLayouts4" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a href="{{ route('manager.order') }}" class="nav-link" >
                                    Manager Order
                                </a>
                            </nav>
                        </div>
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts5" aria-expanded="false" aria-controls="collapseLayouts">
                            <div class="sb-nav-link-icon">
                                <i class="fas fa-columns"></i>
                            </div>
                           Categories
                            <div class="sb-sidenav-collapse-arrow">
                                <i class="fas fa-angle-down"></i>
                            </div>
                        </a>
                        <div class="collapse" id="collapseLayouts5" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a href="{{ route('category') }}" class="nav-link" >
                                    add category
                                </a>
                            </nav>
                        </div>
                        <div class="collapse" id="collapseLayouts5" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a href="{{ route('list.category') }}" class="nav-link" >
                                    Manager categories
                                </a>
                            </nav>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    @yield('admin_home_page')
                    @yield('create_book')
                    @yield('manager_book')
                    @yield('manager_user')
                    @yield('content')
                </div>
            </main>
            @include('admin.layouts.footer')
            @yield('footer_admin')
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ URL::asset('admin/js/scripts.js') }}"></script>
    <script src="{{ URL::asset('admin/assets/demo/chart-area-demo.js') }}"></script>
    <script src="{{ URL::asset('admin/assets/demo/chart-bar-demo.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="{{ URL::asset('admin/js/datatables-simple-demo.js') }}"></script>
    
</body>
</html>

