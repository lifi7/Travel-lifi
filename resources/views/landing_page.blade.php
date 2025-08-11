@extends('components.app')
@section('content')
    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section dark-background min-vh-100">

            <div class="container">
                <div class="row gy-4">
                    <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="zoom-out">
                        <h1>Best For Your Trip</h1>
                        <p>Bersama Banyu Bancar, perjalanan bukan sekadar perjalanan ini tentang kenyamanan dan kepercayaan
                        </p>
                        <div class="d-flex">
                            @guest
                                
                            <a href="{{ route('login') }}" class="btn-get-started">Pesan Sekarang</a>
                            @endguest
                            @auth
                                <a href="{{ route('pemesanan') }}" class="btn-get-started">Pesan Sekarang</a>
                            @endauth
                        </div>
                    </div>
                    <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="200">
                        <img src="assets/img/hero-img.png" class="img-fluid animated" alt="">
                    </div>
                </div>
            </div>
        </section><!-- /Hero Section -->
        <!-- About Section -->
        @guest
            <section id="about" class="about section">
                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Tentang Kami</h2>
                </div><!-- End Section Title -->
                <div class="container">

                    <div class="row gy-4">

                        <div class="col-lg-6 content text-center" data-aos="fade-up" data-aos-delay="100">
                            <img src="{{ asset('/storage/abouts/' . $abouts->image) }}" alt="Tentang Banyu Bancar"
                                class="img-fluid">
                        </div>

                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                            <p>{!! nl2br(strip_tags($abouts->description, '<br><strong><em>')) !!} </p>
                        </div>

                    </div>

                </div>
            </section><!-- /About Section -->
        @endguest

        <!-- Services Section -->
        <section id="services" class="services section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Cara Pemesanan</h2>
                <p>Cara Pemesanan dan Booking Travel Banyu Bancar</p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row gy-4">
                    @foreach ($caras as $cara)
                        <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
                            <div class="service-item position-relative">
                                <div class="icon"><i class="{{ $cara->icon }}"></i></div>
                                <h4><a href="" class="stretched-link">{{ $cara->judul }}</a></h4>
                                <p>{!! nl2br(strip_tags($cara->isi, '<br><strong><em>')) !!}</p>
                            </div>
                        </div>
                    @endforeach


                </div>

            </div>
        </section>
        <!-- Layanan Section -->
        <section id="team" class="team section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Layanan Kami</h2>
                <p>Kami menyediakan layanan transportasi dan logistik yang aman, nyaman, dan terpercaya.</p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row gy-4">

                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="team-member d-flex align-items-start">
                            <div class="pic"><img src="assets/img/team/team-1.jpg?v=2" class="img-fluid" alt="">
                            </div>
                            <div class="member-info">
                                <h4>Travel</h4>
                                <p>Layanan travel kami menyediakan transportasi antar-jemput dengan armada yang nyaman, siap
                                    mengantar Anda dengan aman.</p>
                            </div>
                        </div>
                    </div><!-- End Team Member -->

                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="team-member d-flex align-items-start">
                            <div class="pic"><img src="assets/img/team/team-2.jpg?v=2" class="img-fluid" alt="">
                            </div>
                            <div class="member-info">
                                <h4>Kirim Paket/Barang</h4>
                                <p>Kami juga melayani pengiriman paket. Layanan ini memastikan paket Anda sampai tujuan
                                    dengan cepat, aman, dan terpercaya.</p>
                            </div>
                        </div>
                    </div><!-- End Team Member -->
                </div>

            </div>

        </section><!-- /Layanan Section -->

        <!-- Pricing Section -->
        <section id="pricing" class="pricing section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Jadwal Perjalanan</h2>
                <p>Jadwal Perjalanan Tersedia Untuk Anda</p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row gy-4">

                    @foreach ($groupedRutes as $key => $group)
                        @php
                            // Ambil satu data untuk menampilkan harga dan deskripsi
                            $first = $group->first();
                            $jam = $group
                                ->pluck('waktu')
                                ->map(function ($w) {
                                    return \Carbon\Carbon::parse($w)->format('H:i');
                                })
                                ->join(' & ');

                        @endphp

                        <div class="col-xl-3 col-md-6 d-flex" data-aos="zoom-in" data-aos-delay="100">
                            <div class="pricing-item"
                                style="background: linear-gradient(rgba(255, 255, 255, 1), rgba(124, 126, 209, 0.7)),url('assets/img/jadwal-bg.jpeg'); background-size: cover; background-position: center;">
                                <h3>{{ $first->keberangkatan }} - {{ $first->tujuan }}</h3>
                                <h4>
                                    <sup>Rp</sup>{{ number_format($first->harga, 0, ',', '.') }}
                                </h4>
                                <ul>
                                    <li><i class="bi bi-check"></i>
                                        <span>Pemberangkatan pukul {{ $jam }} WIB</span>
                                    </li>
                                    <li><i class="bi bi-check"></i>
                                        <span>{!! nl2br(strip_tags($first->deskripsi, '<br><strong><em>')) !!}</span>
                                    </li>
                                    <li><i class="bi bi-check"></i>
                                        <span>Kapasitas Armada 8-12 penumpang</span>
                                    </li>
                                </ul>
                                @guest
                                    <a href="{{ route('login') }}" class="buy-btn">Pesan</a>
                                @endguest
                                @auth
                                    <a href="{{ route('pemesanan') }}" class="buy-btn">Pesan</a>
                                @endauth
                                
                            </div>
                        </div>
                    @endforeach

                    <div class="col-xl-3 col-md-6 d-flex" data-aos="zoom-in" data-aos-delay="100">
                        <div class="pricing-item"
                            style="background: linear-gradient(rgba(255, 255, 255, 1), rgba(124, 126, 209, 0.7)),url('assets/img/jadwal-bg.jpeg'); background-size: cover; background-position: center;"">
                            <h3>Malang - Tujuan</h3>
                            <h4><sup>Rp</sup>130.000<span></h4>
                            <ul>
                                <li><i class="bi bi-check"></i> <span>Pemberangkatan pukul 07:00 - 08:00 WIB</span></li>
                                <li><i class="bi bi-check"></i> <span>Penjemputan area Malang yaitu Rampal, Sulfat,
                                        Sawojajar, Suhat, Pakis, Wendit, Arjosari</span></li>
                                <li><i class="bi bi-check"></i> <span>Kapasitas Armada 8-12 penumpang</span></li>
                            </ul>
                            <a href="{{ route('login') }}" class="buy-btn">Pesan</a>
                        </div>
                    </div><!-- End Pricing Item -->

                </div>

            </div>

        </section><!-- /Pricing Section -->

        <!-- Faq 2 Section -->
        <section id="faq-2" class="faq-2 section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Frequently Asked Questions</h2>
                <p>Temukan jawaban dari pertanyaan yang sering diajukan tentang layanan travel kami.
                    Jika masih ada hal yang ingin ditanyakan, silakan hubungi kami.</p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row justify-content-center">

                    <div class="col-lg-10">

                        <div class="faq-container">
                            @foreach ($faqs as $index => $faq)
                                <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                                    <i class="faq-icon bi bi-question-circle"></i>
                                    <h3>{{ $faq->pertanyaan }}</h3>
                                    <div class="faq-content">
                                        <p>{!! nl2br(strip_tags($faq->jawaban, '<br><strong><em>')) !!}</p>
                                    </div>
                                    <i class="faq-toggle bi bi-chevron-right"></i>
                                </div><!-- End Faq item-->
                            @endforeach
                        </div>
                        

                    </div>

                </div>

            </div>

        </section>

        <!-- Call To Action Section -->
        <section id="call-to-action" class="call-to-action section dark-background">
            <img src="assets/img/cta-bg.jpg" alt="">

            <div class="container">
                <div class="row" data-aos="zoom-in" data-aos-delay="100">
                    <div class="col-xl-9 text-center text-xl-start">
                        <h3>WhatsApp Business</h3>
                        <p>Jika ingin memesan atau bertanya lebih lanjut, silakan hubungi kami melalui WhatsApp Business.
                        </p>
                    </div>
                    <div class="col-xl-3 cta-btn-container text-center">
                        <a class="cta-btn align-middle" href="https://wa.me/6282140490944" target="_blank">Hubungi via
                            WhatsApp</a>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
