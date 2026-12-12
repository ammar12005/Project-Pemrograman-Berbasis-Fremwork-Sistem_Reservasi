@extends('layout.frontend')
@section('title', 'Tentang Kami')

@section('content')

    <!-- Header part end-->

    <!--::breadcrumb part start::-->
    <section class="breadcrumb breadcrumb_bg">
         <div class="container">
             <div class="row">
               <div class="col-lg-12">
                  <div class="breadcrumb_iner">
                     <div class="breadcrumb_iner_item">
                        <h1>Tentang Kami</h1>
                        <p>Beranda<span>/</span>Tentang Kami</p>
                     </div>
                  </div>
               </div>
             </div>
         </div>
     </section>
     <!--::breadcrumb part start::-->

    <!-- about part start-->
    <section class="about_part mb_130">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6 offset-xl-1 col-xl-4">
                    <div class="about_img">
                        <img src="{{ asset('landing/img/badminton1.png') }}" alt="">
                    </div>
                </div>
                <div class="col-sm-6 col-xl-4">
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

                <div class="player_info_iner">
                    <div class="row align-items-center">
                        <div class="col-md-6 col-xl-5">
                            <div class="player_info_img">
                                <img src="{{ asset('landing/img/pelatih3.png') }}" alt="">
                            </div>
                        </div>
                        <div class="col-md-6 offset-xl-1 col-xl-5">
                            <div class="player_info_text">
                                <h3>Coach Paulus Firman</h3>
                                <p>Pelatih spesialis sektor ganda asal Indonesia yang memiliki rekam jejak panjang di kancah internasional.</p>
                                <a href="#" class="">Pelatih Badminton</a> <img src="{{ asset('landing/img/logo minton.png') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="player_info_iner">
                    <div class="row align-items-center">
                        <div class="col-md-6 col-xl-5">
                            <div class="player_info_img">
                                <img src="{{ asset('landing/img/pelatih4.png') }}" alt="">
                            </div>
                        </div>
                        <div class="col-md-6 offset-xl-1 col-xl-5">
                            <div class="player_info_text">
                                <h3>Coach Wong Tat Meng</h3>
                                <p>Pelatih senior asal Malaysia yang dikenal bertangan dingin di sektor tunggal (putra maupun putri).</p>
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
                            <img src="{{ asset('landing/img/insta/ig1.png') }}" class="" alt="blog">
                            <div class="social_connect_overlay">
                                <a href="#"><span class="ti-instagram"></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="single-social_connect">
                        <div class="social_connect_img">
                            <img src="{{ asset('landing/img/insta/ig2.png') }}" class="" alt="blog">
                            <div class="social_connect_overlay">
                                <a href="#"><span class="ti-instagram"></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="single-social_connect">
                        <div class="social_connect_img">
                            <img src="{{ asset('landing/img/insta/ig3.png') }}" class="" alt="blog">
                            <div class="social_connect_overlay">
                                <a href="#"><span class="ti-instagram"></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="single-social_connect">
                        <div class="social_connect_img">
                            <img src="{{ asset('landing/img/insta/ig4.png') }}" class="" alt="blog">
                            <div class="social_connect_overlay">
                                <a href="#"><span class="ti-instagram"></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="single-social_connect">
                        <div class="social_connect_img">
                            <img src="{{ asset('landing/img/insta/ig5.png') }}" class="" alt="blog">
                            <div class="social_connect_overlay">
                                <a href="#"><span class="ti-instagram"></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="single-social_connect">
                        <div class="social_connect_img">
                            <img src="{{ asset('landing/img/insta/ig6.png') }}" class="" alt="blog">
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
