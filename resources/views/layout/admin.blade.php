<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('landing/img/badminton1.png') }}?v=2">

    <link href="{{ asset('backend/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
        table.dataTable thead .sorting:before,
        table.dataTable thead .sorting_asc:before,
        table.dataTable thead .sorting_desc:before {
            content: "\25B2" !important;
        }
        table.dataTable thead .sorting:after,
        table.dataTable thead .sorting_asc:after,
        table.dataTable thead .sorting_desc:after {
            content: "\25BC" !important;
        }
    </style>

    @stack('styles')
</head>
<body>

    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>

    <div id="main-wrapper">
        <div class="nav-header">
                                    <a href="{{ route('admin.dashboard') }}" class="brand-logo">
                <img src="{{ asset('landing/img/logo minton.png') }}" alt="logo" style="max-height: 50px; width: auto;">
            </a>
            </a>
            <div class="nav-control">
                <div class="hamburger">
                    <span class="line"></span><span class="line"></span><span class="line"></span>
                </div>
            </div>
        </div>
        <div class="header">
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left">
                            <div class="dashboard_bar">
                                @yield('page-title', 'Dashboard')
                                <span>@yield('page-subtitle', 'Selamat datang di panel admin')</span>
                            </div>
                        </div>
                        <ul class="navbar-nav header-right">
                            <li class="nav-item dropdown header-profile">
                                <a class="nav-link" href="javascript:void(0)" role="button" data-bs-toggle="dropdown">
                                    <img src="{{ asset('backend/images/profile/17.jpg') }}" width="20" alt="avatar">
                                    <div class="header-info">
                                        <span class="text-black"><strong>{{ auth()->user()->name ?? 'Admin' }}</strong></span>
                                        <p class="fs-12 mb-0">Administrator</p>
                                    </div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a href="{{ route('home') }}" class="dropdown-item ai-icon" target="_blank">
                                        <i class="fa fa-globe text-primary"></i><span class="ms-2">Lihat Website</span>
                                    </a>
                                    <a href="#" class="dropdown-item ai-icon"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa fa-sign-out-alt text-danger"></i><span class="ms-2">Logout</span>
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
        <div class="deznav">
            <div class="deznav-scroll dz-scroll">
                <ul class="metismenu" id="menu">
                    <li class="{{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
                        <a class="ai-icon" href="{{ route('admin.dashboard') }}">
                            <i class="flaticon-381-networking"></i>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('admin.lapangan.*') ? 'mm-active' : '' }}">
                        <a class="ai-icon" href="{{ route('admin.lapangan.index') }}">
                            <i class="flaticon-381-layer-1"></i>
                            <span class="nav-text">Data Lapangan</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('admin.reservasi.*') ? 'mm-active' : '' }}">
                        <a class="ai-icon" href="{{ route('admin.reservasi.index') }}">
                            <i class="flaticon-381-notepad"></i>
                            <span class="nav-text">Reservasi</span>
                        </a>
                    </li>
                    {{-- Tambahkan menu lain di sini, mis. Pelanggan, Laporan, Pengaturan --}}
                </ul>

                <div class="copyright">
                    <p><strong>{{ config('app.name') }}</strong> &copy; {{ date('Y') }}</p>
                </div>
            </div>
        </div>

        <div class="content-body">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

        <div class="footer">
            <div class="copyright">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Sistem Reservasi Lapangan Badminton.</p>
            </div>
        </div>
    </div>

    {{-- Form logout (POST + CSRF), dipicu dari menu Logout di dropdown profil --}}
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <script src="{{ asset('backend/vendor/global/global.min.js') }}"></script>
    <script src="{{ asset('backend/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('backend/js/custom.min.js') }}"></script>
    <script src="{{ asset('backend/js/deznav-init.js') }}"></script>
    @stack('scripts')
</body>
</html>
