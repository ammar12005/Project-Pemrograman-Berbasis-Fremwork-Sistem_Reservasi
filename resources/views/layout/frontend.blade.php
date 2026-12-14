<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('landing/img/badminton1.png') }}?v=2">

    <link rel="stylesheet" href="{{ asset('landing/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/swiper.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/style.css') }}">
    @stack('styles')
    <style>
        /* ===== Gambar latar (memakai asset(), jadi harus tetap di file .blade.php) ===== */
        .banner_part {
            background-image: url('{{ asset('landing/img/banner.png') }}');
            background-size: cover;
            background-position: center;
        }
        .breadcrumb_bg {
            background-image: url('{{ asset('landing/img/images3.png') }}');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .learn_about {
            background-image: url('{{ asset('landing/img/images2.png') }}');
            background-size: cover;
            background-position: center;
        }

        /* ===== Banner judul halaman: lapisan gelap supaya teks putih terbaca ===== */
        .breadcrumb_bg::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 0;
        }
        .breadcrumb .breadcrumb_iner {
            position: relative;
            z-index: 1;
        }
        .breadcrumb .breadcrumb_iner .breadcrumb_iner_item h1,
        .breadcrumb .breadcrumb_iner .breadcrumb_iner_item p {
            color: #fff !important;
        }

        /* ===== Gambar kartu seragam ===== */
        .player_info_img img {
            width: 100%;
            height: 340px;
            object-fit: cover;
            object-position: top center;
        }
        .player_info .owl-nav {
            display: none !important;
        }

        /* ===== Area kanan header: telepon, sapaan, ADMIN, LOGIN/LOGOUT satu baris sejajar ===== */
        .sub_header_social_icon {
            float: none !important;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px 18px;
        }
        .sub_header_social_icon > a,
        .sub_header_social_icon > span {
            margin: 0 !important;
            white-space: nowrap;
        }
        .sub_header_social_icon .header-greeting {
            font-weight: 500;
            color: #222;
        }
        @media (max-width: 767px) {
            .sub_header_social_icon {
                justify-content: flex-start;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <header class="header_area">
        <div class="sub_header">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-4 col-xl-6">
                        <div id="logo">
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('landing/img/logo minton.png') }}" alt="{{ config('app.name') }}" style="max-height: 70px; width: auto;">
                            </a>
                        </div>
                    </div>
                    <div class="col-md-8 col-xl-6">
                        <div class="sub_header_social_icon">
                            <a href="https://wa.me/6289676423399?text=Halo%2C%20saya%20mau%20tanya%20booking%20lapangan" target="_blank" rel="noopener">
                                <i class="flaticon-phone"></i>+62 896-7642-3399
                            </a>
                            @auth
                                <span class="header-greeting">Halo, {{ \Illuminate\Support\Str::words(auth()->user()->name, 2, '') }}</span>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ url('/admin') }}" class="register_icon"><i class="ti-dashboard"></i>ADMIN</a>
                                @endif
                                <a href="#" class="register_icon"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="ti-arrow-right"></i>LOGOUT
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="register_icon"><i class="ti-arrow-right"></i>LOGIN</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="main_menu">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg navbar-light">
                            <button class="navbar-toggler" type="button" data-toggle="collapse"
                                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                    aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <ul class="navbar-nav mr-auto">
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('lapangan.*') ? 'active' : '' }}" href="{{ route('lapangan.index') }}">Lapangan</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('booking.*') ? 'active' : '' }}" href="{{ route('booking.create') }}">Booking</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}" href="{{ route('galeri') }}">Galeri</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a>
                                    </li>
                                </ul>
                                <div class="header_social_icon d-none d-lg-block">
                                    <ul>
                                        <li><a href="#"><i class="ti-facebook"></i></a></li>
                                        <li><a href="#"><i class="ti-instagram"></i></a></li>
                                        <li><a href="#"><i class="ti-twitter"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>

    @hasSection('breadcrumb')
        <section class="breadcrumb breadcrumb_bg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb_iner">
                            <div class="breadcrumb_iner_item">
                                <h1>@yield('breadcrumb')</h1>
                                <p>Beranda<span>/</span>@yield('breadcrumb')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Notifikasi sukses dan error validasi (template ini memakai Bootstrap 4) --}}
    @if (session('success') || $errors->any())
        <div class="container mt-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
        </div>
    @endif

    @yield('content')

    <section class="footer-area section_padding">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-sm-6 mb-4 mb-xl-0 single-footer-widget">
                    <h4>{{ config('app.name') }}</h4>
                    <p>Sewa lapangan badminton mudah, cepat, dan tanpa antre. Pilih jadwal, booking, main.</p>
                </div>
                <div class="col-xl-3 col-sm-6 mb-4 mb-xl-0 single-footer-widget">
                    <h4>Menu</h4>
                    <ul>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('lapangan.index') }}">Lapangan</a></li>
                        <li><a href="{{ route('booking.create') }}">Booking</a></li>
                    </ul>
                </div>
                <div class="col-xl-5 col-sm-12 mb-4 mb-xl-0 single-footer-widget">
                    <h4>Kontak</h4>
                    <ul>
                        <li><span class="ti-location-pin"></span> Jl. Setiabudi No. 128, Semarang</li>
                        <li><span class="ti-mobile"></span> +62 896-7642-3399</li>
                        <li><span class="ti-time"></span> Buka setiap hari 07.00 - 23.00</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <footer class="copyright_part">
        <div class="container">
            <div class="row align-items-center">
                <p class="footer-text m-0 col-lg-8 col-md-12">
                    Copyright &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                </p>
                <div class="col-lg-4 col-md-12 text-center text-lg-right footer-social">
                    <a href="#"><i class="ti-facebook"></i></a>
                    <a href="#"><i class="ti-instagram"></i></a>
                    <a href="#"><i class="ti-twitter"></i></a>
                </div>
            </div>
        </div>
    </footer>

    @auth
        {{-- Form logout (POST + CSRF), dipicu dari tombol LOGOUT di header --}}
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    @endauth

    <script src="{{ asset('landing/js/jquery-1.12.1.min.js') }}"></script>
    <script src="{{ asset('landing/js/popper.min.js') }}"></script>
    <script src="{{ asset('landing/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('landing/js/aos.js') }}"></script>
    <script src="{{ asset('landing/js/jquery.magnific-popup.js') }}"></script>
    <script src="{{ asset('landing/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('landing/js/masonry.pkgd.min.js') }}"></script>
    <script src="{{ asset('landing/js/swiper.min.js') }}"></script>
    <script src="{{ asset('landing/js/custom.js') }}"></script>
    @stack('scripts')
</body>
</html>
