@extends('layout.frontend')
@section('title', 'Beranda')

@section('content')

    <!-- Header part end-->

    <!-- banner part start-->
    <section class="banner_part">
        <div class="container">
            <div class="row align-content-center">
                <div class="col-lg-7 col-xl-5">
                    <div class="banner_text">
                        <h1><span>Booking Lapangan</span><br>
                    Badminton</h1>
                        <p>Pilih lapangan, tentukan jam main, dan konfirmasi dalam hitungan menit. Tanpa antre, tanpa ribet.</p>
                        <a href="{{ route('booking.create') }}" class="btn_1">booking sekarang <span class="ti-angle-right"></span> </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- banner part start-->

    <!-- about part start-->
    <section class="about_part">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6 offset-xl-1 col-xl-4">
                    <div class="about_img">
                        <img src="{{ asset('landing/img/badminton1.png') }}" alt="">
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="about_text">
                        <h4>Tentang Kami</h4>
                        <h2>Selamat Datang <br>
                        di Badminton Arena</h2>
                        <p>Kami menyediakan lapangan badminton indoor dengan lantai karpet berstandar, pencahayaan terang, dan sistem booking online yang mudah dipakai.</p>
                        <p>Booking bisa dilakukan kapan saja. Pilih jadwal kosong, kirim pesanan, dan admin akan mengonfirmasi lewat WhatsApp.</p>
                        <a href="{{ route('tentang') }}" class="btn_2">selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about part start-->

    <!-- upcoming_event part start-->

    <section class="section_padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <div class="section_tittle text-center">
                        <h4>Lapangan Kami</h4>
                        <h2>Pilih Lapangan Favoritmu</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($lapangan as $l)
                    @include('frontend.lapangan-card', ['l' => $l])
                @endforeach
            </div>
        </div>
    </section>

    <section class="upcoming_event section_padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-5">
                    <div class="section_tittle text-center">
                        <h4>Jadwal Terdekat</h4>
                        <h2>Lapangan Siap Dipesan</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-xl-6">
                    <div class="upcoming_event_1">
                        <img src="{{ asset('landing/img/images2.png') }}" alt="#">
                        <div class="upcoming_event_text">
                            <div class="date">
                                <h3>5 <span>des</span> </h3>
                            </div>
                            <div class="time">
                                <ul class="list-unstyle">
                                    <li> <span class="ti-time"></span> 08.00 - 09.00</li>
                                    <li> <span class="ti-location-pin"></span> Lapangan Domino</li>
                                </ul>
                            </div>
                            <p>Karpet Vinyl, Rp 90.000 / jam. Slot kosong tersedia, booking sekarang sebelum penuh.</p>
                            <a href="{{ route('booking.create') }}" class="btn_2">Booking</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6  col-xl-6">
                    <div class="upcoming_event_1">
                        <img src="{{ asset('landing/img/images1.png') }}" alt="#">
                        <div class="upcoming_event_text">
                            <div class="date">
                                <h3>5 <span>des</span> </h3>
                            </div>
                            <div class="time">
                                <ul class="list-unstyle">
                                    <li> <span class="ti-time"></span> 10.00 - 11.00</li>
                                    <li> <span class="ti-location-pin"></span> Lapangan Domino</li>
                                </ul>
                            </div>
                            <p>Kayu, Rp 85.000 / jam. Slot kosong tersedia, booking sekarang sebelum penuh.</p>
                            <a href="{{ route('booking.create') }}" class="btn_2">Booking</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- upcoming_event part start-->

    <!-- learn_about part start-->
    <section class="learn_about section_padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-5">
                    <div class="section_tittle text-center">
                        <h4>tips &amp; trik</h4>
                        <h2>Tips Bermain Badminton</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="swiper-container gallery-top">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="swiper-slide-container overlay">
                                    <img src="{{ asset('landing/img/images10.png') }}" alt="">
                                    <div class="slider_content">
                                        <a id="play-video_1" class="video-play-button popup-youtube"  href="https://www.youtube.com/watch?v=pBFQdxA-apI">
                                            <span class="ti-control-play"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="swiper-slide-container overlay">
                                    <img src="{{ asset('landing/img/slider_content_1.png') }}" alt="">
                                    <div class="slider_content">
                                        <a id="play-video_1" class="video-play-button popup-youtube"  href="https://www.youtube.com/watch?v=pBFQdxA-apI">
                                            <span class="ti-control-play"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="swiper-slide-container overlay">
                                    <img src="{{ asset('landing/img/slider_content_2.png') }}" alt="">
                                    <div class="slider_content">
                                        <a id="play-video_1" class="video-play-button popup-youtube"  href="https://www.youtube.com/watch?v=pBFQdxA-apI">
                                            <span class="ti-control-play"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="swiper-slide-container overlay">
                                    <img src="{{ asset('landing/img/slider_content_1.png') }}" alt="">
                                    <div class="slider_content">
                                        <a id="play-video_1" class="video-play-button popup-youtube"  href="https://www.youtube.com/watch?v=pBFQdxA-apI">
                                            <span class="ti-control-play"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="swiper-slide-container overlay">
                                    <img src="{{ asset('landing/img/slider_content_2.png') }}" alt="">
                                    <div class="slider_content">
                                        <a id="play-video_1" class="video-play-button popup-youtube"  href="https://www.youtube.com/watch?v=pBFQdxA-apI">
                                            <span class="ti-control-play"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Add Arrows -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                    <div class="swiper-container gallery-thumbs">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="swiper-slide-container">
                                    <img src="{{ asset('landing/img/images5.png') }}" alt="">
                                    <div class="slider_content">
                                        <a id="play-video" class="video-play-button popup-youtube d-none d-lg-block"  href="https://https://www.youtube.com/watch?v=oJBlAliF690">
                                            <span class="ti-control-play"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="swiper-slide-container">
                                    <img src="{{ asset('landing/img/images6.png') }}" alt="">
                                    <div class="slider_content">
                                        <a id="play-video" class="video-play-button popup-youtube d-none d-lg-block"  href="https://https://www.youtube.com/watch?v=YyYzgCnPBpU">
                                            <span class="ti-control-play"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="swiper-slide-container">
                                    <img src="{{ asset('landing/img/images7.png') }}" alt="">
                                    <div class="slider_content">
                                        <a id="play-video" class="video-play-button popup-youtube d-none d-lg-block"  href="https://https://www.youtube.com/watch?v=BZa3mRbQgJc">
                                            <span class="ti-control-play"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="swiper-slide-container">
                                    <img src="{{ asset('landing/img/images8.png') }}" alt="">
                                    <div class="slider_content">
                                        <a id="play-video" class="video-play-button popup-youtube d-none d-lg-block"  href="https://https://www.youtube.com/watch?v=bVoLf0aZ66c">
                                            <span class="ti-control-play"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="swiper-slide-container">
                                    <img src="{{ asset('landing/img/images9.png') }}" alt="">
                                    <div class="slider_content">
                                        <a id="play-video" class="video-play-button popup-youtube d-none d-lg-block"  href="https://www.youtube.com/watch?v=pBFQdxA-apI">
                                            <span class="ti-control-play"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- upcoming_event part start-->

    <!-- about part start-->
    <section class="about_part recreational_part">
        <div class="container-fluid">
            <div class="row align-items-center justify-content-center">
                <div class="col-md-6 offset-xl-1 col-xl-4">
                    <div class="about_text">
                        <h4>Program Latihan</h4>
                        <h2>Main santai atau latihan serius, semua level diterima.</h2>
                        <p>Kami menyediakan lapangan badminton indoor dengan lantai karpet berstandar, pencahayaan terang, dan sistem booking online yang mudah dipakai.</p>
                        <p>Booking bisa dilakukan kapan saja. Pilih jadwal kosong, kirim pesanan, dan admin akan mengonfirmasi lewat WhatsApp.</p>
                        <a href="{{ route('tentang') }}" class="btn_2">selengkapnya</a>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="about_img">
                        <img src="{{ asset('landing/img/images11.png') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about part start-->

    <!-- player info part start-->
    <section class="player_info section_padding">
    <div class="container">
        <div class="row">
            <div class="player_info_item owl owl-carousel">

                <div class="player_info_iner">
                    <div class="row align-items-center">
                        <div class="col-md-6 col-xl-5">
                            <div class="player_info_img">
                                <img src="{{ asset('landing/img/coach.png') }}" alt="">
                            </div>
                        </div>
                        <div class="col-md-6 offset-xl-1 col-xl-5">
                            <div class="player_info_text">
                                <h3>Mulyo Handoyo</h3>
                                <p>Berpengalaman melatih pemain dari pemula hingga tingkat kompetisi.</p>
                                <a href="#" class="">Pelatih Badminton</a> <img src="{{ asset('landing/img/logo minton.png') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="player_info_iner">
                    <div class="row align-items-center">
                        <div class="col-md-6 col-xl-5">
                            <div class="player_info_img">
                                <img src="{{ asset('landing/img/pelatih2.png') }}" alt="">
                            </div>
                        </div>
                        <div class="col-md-6 offset-xl-1 col-xl-5">
                            <div class="player_info_text">
                                <h3>Coach Richard Mainaky</h3>
                                <p>Pelatih legendaris Indonesia spesialis sektor ganda campuran yang mengabdi di Pelatnas PBSI Cipayung selama 26 tahun (1995–2021)</p>
                                <a href="#" class="">Pelatih Badminton</a> <img src="{{ asset('landing/img/logo minton.png') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
    <!-- about part start-->

    <!-- gallery_part part start-->
    <section class="gallery_part">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-xl-5">
                    <div class="section_tittle text-center">
                        <h4>Galeri</h4>
                        <h2>Suasana Lapangan Kami</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="gallery_part_item">
                        <div class="grid">
                            <div class="grid-sizer"></div>
                            <a href="{{ asset('landing/img/gallery/galeri1.png') }}" class="grid-item grid-item--height1 bg_img img-gal" style="background-image: url('{{ asset('landing/img/gallery/galeri1.png') }}')">
                                <div class="single_gallery_item">
                                    <div class="single_gallery_item_iner">
                                        <div class="gallery_item_text">
                                            <h3>Suasana Lapangan Badminton</h3>
                                            <p>Main bareng teman, seru setiap hari</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ asset('landing/img/gallery/gallery_item_2.png') }}" class="grid-item grid-item--height2 bg_img img-gal" style="background-image: url('{{ asset('landing/img/gallery/galeri2.png') }}')">
                                <div class="single_gallery_item">
                                    <div class="single_gallery_item_iner">
                                        <div class="gallery_item_text">
                                            <h3>Lapangan Indoor</h3>
                                            <p>Sparing malam hari</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ asset('landing/img/gallery/galeri3.png') }}" class="grid-item grid-item--width2 grid-item--height2 bg_img img-gal" style="background-image: url('{{ asset('landing/img/gallery/galeri3.png') }}')">
                                <div class="single_gallery_item">
                                    <div class="single_gallery_item_iner">
                                        <div class="gallery_item_text">
                                            <h3>Lapangan Indoor</h3>
                                            <p>Sparing malam hari</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ asset('landing/img/gallery/galeri4.png') }}" class="grid-item grid-item--height3 bg_img img-gal" style="background-image: url('{{ asset('landing/img/gallery/galeri4.png') }}')">
                                <div class="single_gallery_item">
                                    <div class="single_gallery_item_iner">
                                        <div class="gallery_item_text">
                                            <h3>Lapangan Indoor</h3>
                                            <p>Sparing malam hari</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ asset('landing/img/gallery/galeri5.png') }}" class="grid-item grid-item--height3 bg_img img-gal" style="background-image: url('{{ asset('landing/img/gallery/galeri5.png') }}')">
                                <div class="single_gallery_item">
                                    <div class="single_gallery_item_iner">
                                        <div class="gallery_item_text">
                                            <h3>Lapangan Indoor</h3>
                                            <p>Sparing malam hari</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ asset('landing/img/gallery/galeri6.png') }}" class="grid-item grid-item--width2 grid-item--height2 bg_img img-gal" style="background-image: url('{{ asset('landing/img/gallery/galeri6.png') }}')">
                                <div class="single_gallery_item">
                                    <div class="single_gallery_item_iner">
                                        <div class="gallery_item_text">
                                            <h3>Lapangan Indoor</h3>
                                            <p>Sparing malam hari</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ asset('landing/img/gallery/galeri7.png') }}" class="grid-item grid-item--height2 bg_img img-gal" style="background-image: url('{{ asset('landing/img/gallery/galeri7.png') }}')">
                                <div class="single_gallery_item">
                                    <div class="single_gallery_item_iner">
                                        <div class="gallery_item_text">
                                            <h3>Lapangan Indoor</h3>
                                            <p>Sparing malam hari</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ asset('landing/img/gallery/galeri8.png') }}" class="grid-item grid-item--height1 bg_img img-gal" style="background-image: url('{{ asset('landing/img/gallery/galeri8.png') }}')">
                                <div class="single_gallery_item">
                                    <div class="single_gallery_item_iner">
                                        <div class="gallery_item_text">
                                            <h3>Lapangan Indoor</h3>
                                            <p>Sparing malam hari</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- gallery_part part end-->

    <!-- blog_part part start-->
    <section class="blog_part section_padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-5">
                    <div class="section_tittle text-center">
                        <h4>Berita</h4>
                        <h2>Info &amp; Promo Terbaru</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 col-lg-4 col-xl-4">
                    <div class="single-home-blog">
                        <div class="card">
                            <img src="{{ asset('landing/img/blog/promo1.png') }}" class="card-img-top" alt="promo">
                            <div class="card-body">
                                <span class="dot">23 November 2026</span>
                                <a href="#"><h5 class="card-title">Promo main pagi diskon 20% setiap hari kerja</h5></a>
                                <ul>
                                    <li> <span class="ti-tag"></span>Promo</li>
                                    <li> <span class="ti-time"></span>Berlaku 07.00 - 11.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-4">
                    <div class="single-home-blog">
                        <div class="card">
                           <img src="{{ asset('landing/img/blog/promo2.png') }}" class="card-img-top" alt="promo">
                            <div class="card-body">
                                <span class="dot">23 November 2026</span>
                                 <a href="#"><h5 class="card-title">Paket main 4 jam, lebih hemat untuk komunitas</h5></a>
                                <ul>
                                    <li> <span class="ti-tag"></span>Paket</li>
                                    <li> <span class="ti-time"></span>Hubungi admin</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-4">
                    <div class="single-home-blog">
                        <div class="card">
                            <img src="{{ asset('landing/img/blog/promo3.png') }}" class="card-img-top" alt="promo">
                            <div class="card-body">
                                <span class="dot">23 November 2026</span>
                                                                <a href="#"><h5 class="card-title">Lapangan baru dengan lantai karpet berstandar</h5></a>
                                <ul>
                                    <li> <span class="ti-layers"></span>Info</li>
                                    <li> <span class="ti-location-pin"></span>Jl. Setiabudi No. 128</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-4">
                    <div class="single-home-blog d-none d-sm-block d-lg-none">
                        <div class="card">
                            <img src="{{ asset('landing/img/blog/blog_4.png') }}" class="card-img-top" alt="blog">
                            <div class="card-body">
                                <span class="dot">23 November 2026</span>
                                <a href="#"><h5 class="card-title">Promo main pagi diskon 20% setiap hari kerja</h5></a>
                                <a href=""></a>
                                <ul>
                                    <li> <span class="ti-layers"></span>Sports news</li>
                                    <li> <span class="ti-comments"></span>2 Comments</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- blog_part part end-->

    <!-- social_connect_part part start-->
    <section class="social_connect_part">
        <div class="container-fluid">
            <div class="row justify-content-center ">
                <div class="col-xl-5">
                    <div class="section_tittle text-center">
                        <h4>Media Sosial</h4>
                        <h2> Ikuti Instagram Kami</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="social_connect">
                    <div class="single-social_connect">
                        <div class="social_connect_img">
                            <img src="{{ asset('landing/img/insta/antony.png') }}" class="" alt="blog">
                            <div class="social_connect_overlay">
                                <a href="#"><span class="ti-instagram"></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="single-social_connect">
                        <div class="social_connect_img">
                            <img src="{{ asset('landing/img/insta/1.png') }}" class="" alt="blog">
                            <div class="social_connect_overlay">
                                <a href="#"><span class="ti-instagram"></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="single-social_connect">
                        <div class="social_connect_img">
                            <img src="{{ asset('landing/img/insta/2.png') }}" class="" alt="blog">
                            <div class="social_connect_overlay">
                                <a href="#"><span class="ti-instagram"></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="single-social_connect">
                        <div class="social_connect_img">
                            <img src="{{ asset('landing/img/insta/3.png') }}" class="" alt="blog">
                            <div class="social_connect_overlay">
                                <a href="#"><span class="ti-instagram"></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="single-social_connect">
                        <div class="social_connect_img">
                            <img src="{{ asset('landing/img/insta/4.png') }}" class="" alt="blog">
                            <div class="social_connect_overlay">
                                <a href="#"><span class="ti-instagram"></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="single-social_connect">
                        <div class="social_connect_img">
                            <img src="{{ asset('landing/img/insta/5.png') }}" class="" alt="blog">
                            <div class="social_connect_overlay">
                                <a href="#"><span class="ti-instagram"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </section>
    <!-- social_connect_part part end-->

    <!-- footer part start-->

@endsection
