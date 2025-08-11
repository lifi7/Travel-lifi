<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Riwayat Pemesanan</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Jost:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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
                        <li class="current">Riwayat Pemesanan</li>
                    </ol>
                </nav>
                <h1>Pemesanan Tiket</h1>
            </div>
        </div><!-- End Page Title -->

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Riwayat Pesanan</h2>
            <p>Riwayat Pesanan dan Tiket Anda
            <p>
        </div><!-- End Section Title -->

        <div class="container">
            <div class="container">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <!-- Tabel untuk Travel -->
                        <!-- Tabel untuk Travel -->
                        <div class="table-responsive">
                            <h4>Riwayat Pesanan Travel</h4>
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Pesanan_id</th>
                                        <th scope="col">Tanggal Keberangkatan</th>
                                        <th scope="col">Rute</th>
                                        <th scope="col">Jam</th>
                                        <th scope="col">Total Harga</th>
                                        <th scope="col">Status</th>
                                        <th scope="col" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pesanans as $pemesanan)
                                        @if ($pemesanan->barang == null)
                                            <!-- Cek jika pesanan tidak terkait dengan barang -->
                                            <tr>
                                                <td>{{ $pemesanan->pesanan_id }}</td>
                                                <td>{{ \Carbon\Carbon::parse($pemesanan->waktu_keberangkatan)->translatedFormat('d M Y') }}
                                                </td>
                                                <td>{{ $pemesanan->keberangkatan }} - {{ $pemesanan->tujuan }}</td>
                                                <td>{{ \Carbon\Carbon::parse($pemesanan->waktu_keberangkatan)->format('H:i') }}
                                                </td>
                                                <td>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</td>
                                                <td>
                                                    <span
                                                        class="badge 
                                                    @if ($pemesanan->payment_status == 'pending') bg-primary
                                                    @elseif($pemesanan->payment_status == 'paid') bg-success
                                                    @elseif($pemesanan->payment_status == 'failed') bg-danger @endif">
                                                        {{ ucfirst($pemesanan->payment_status) }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center flex-wrap gap-1">
                                                        <a href="{{ route('invoice.show', $pemesanan->pesanan_id) }}"
                                                            class="btn btn-outline-primary btn-lg px-2 py-2">
                                                            <i class="fas fa-print"></i>
                                                        </a>
                                                        <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                                            action="{{ route('pesanan.destroy', $pemesanan->pesanan_id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-outline-danger btn-lg px-2 py-2">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Tabel untuk Paket -->
                        <div class="table-responsive">
                            <h4>Riwayat Pesanan Paket</h4>
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Pesanan_id</th>
                                        <th scope="col">Tanggal Keberangkatan</th>
                                        <th scope="col">Pengirim</th>
                                        <th scope="col">Penerima</th>
                                        <th scope="col">Ukuran Paket</th>
                                        <th scope="col">Total Harga</th>
                                        <th scope="col">Status</th>
                                        <th scope="col" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pesanans as $pemesanan)
                                        @if ($pemesanan->barang != null)
                                            <!-- Cek jika pesanan terkait dengan barang -->
                                            <tr>
                                                <td>{{ $pemesanan->pesanan_id }}</td>
                                                <td>{{ \Carbon\Carbon::parse($pemesanan->waktu_keberangkatan)->translatedFormat('d M Y') }}
                                                </td>
                                                <td>{{ $pemesanan->barang->nama_pengirim }}</td>
                                                <td>{{ $pemesanan->barang->nama_penerima }}</td>
                                                <td>{{ $pemesanan->barang->ukuran_paket }}</td>
                                                <td>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</td>
                                                <td>
                                                    <span
                                                        class="badge 
                                @if ($pemesanan->payment_status == 'pending') bg-primary
                                @elseif($pemesanan->payment_status == 'paid') bg-success
                                @elseif($pemesanan->payment_status == 'failed') bg-danger @endif">
                                                        {{ ucfirst($pemesanan->payment_status) }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center flex-wrap gap-1">
                                                        <a href="{{ route('invoice.show', $pemesanan->pesanan_id) }}"
                                                            class="btn btn-outline-primary btn-lg px-2 py-2">
                                                            <i class="fas fa-print"></i>
                                                        </a>
                                                        <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                                            action="{{ route('pesanan.destroy', $pemesanan->pesanan_id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-outline-danger btn-lg px-2 py-2">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>
            </div>

        </div>

    </main>

    <footer id="footer" class="footer">

        <div class="container copyright text-center mt-4">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">TravelBanyuBancar</strong> <span>All Rights
                    Reserved</span>
            </p>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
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
