<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Pemesanan</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Jost:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Arsha
  * Template URL: https://bootstrapmade.com/arsha-free-bootstrap-html-template-corporate/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="starter-page-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <x-header />
  </header>

  <main class="main pt-5">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="container">
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{route('home')}}">Home</a></li>
            <li class="current">Pemesanan</li>
          </ol>
        </nav>
        <h1>Pemesanan Tiket</h1>
      </div>
    </div><!-- End Page Title -->
    <section id="team" class="team section">


      <div class="container">

          <div class="row gy-4">

              <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                  <a href="{{ route('pemesanan_travel') }}" class="team-member d-flex align-items-start text-decoration-none text-dark">
                      <div class="pic"><img src="assets/img/team/team-1.jpg?v=2" class="img-fluid"
                              alt=""></div>
                      <div class="member-info">
                          <h4>Travel</h4>
                          <p>Layanan travel kami menyediakan transportasi antar-jemput dengan armada yang nyaman,
                              siap mengantar Anda dengan aman.</p>
                      </div>
                  </a>
              </div><!-- End Team Member -->

              <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                  <a class="team-member d-flex align-items-start text-decoration-none text-dark"
                      href="{{ route('pemesanan_barang') }}" style="cursor: pointer;">
                      <div class="pic"><img src="assets/img/team/team-2.jpg?v=2" class="img-fluid"
                              alt=""></div>
                      <div class="member-info">
                          <h4>Kirim Paket/Barang</h4>
                          <p>Kami juga melayani pengiriman paket. Layanan ini memastikan paket Anda sampai tujuan
                              dengan cepat, aman, dan terpercaya.</p>
                      </div>
                  </a>
              </div><!-- End Team Member -->
          </div>

      </div>

  </section>

  </main>

  <footer id="footer" class="footer">

    <div class="container copyright text-center mt-4">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">TravelBanyuBancar</strong> <span>All Rights Reserved</span>
        </p>
    </div>

</footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-from_travel/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>