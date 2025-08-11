<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Starter Page - Arsha Bootstrap Template</title>
    <meta name="description" content="">
    <meta name="keywords" content="">
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="config('midtrans.clientKey')"></script>
    <!-- Favicons -->
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Jost:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">

    <!-- =======================================================
  * Template Name: Arsha
  * Template URL: https://bootstrapmade.com/arsha-free-bootstrap-html-template-corporate/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="starter-page-page">

    <header id="header" class="header d-flex align-items-center sticky-top pb-5">
        <x-header />
    </header>

    <main class="main">

        <div class="container mt-5 mb-5 py-5">
            <div class="row align-content-center">
                <h4 class="text-satu text-bold">Detail Pesanan</h4>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded">
                        <div class="card-body">
                            <ul class="list-group ">
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-3 text-dua "><strong>ID Pesanan</strong></div>
                                        <div class="col-9 fw-medium">:
                                            {{ $pesanan->pesanan_id }}</div>
                                    </div>
                                </li>
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-3 text-dua "><strong>Keberangkatan</strong></div>
                                        <div class="col-9 fw-medium">:
                                            {{ $pesanan->keberangkatan }}</div>
                                    </div>
                                </li>
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-3 text-dua "><strong>Tujuan</strong></div>
                                        <div class="col-9 fw-medium">: {{ $pesanan->tujuan }}</div>
                                    </div>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded">
                        <div class="card-body">
                            <ul class="list-group ">

                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-3 text-dua "><strong>Tanggal Pemesanan</strong></div>
                                        <div class="col-9 fw-medium">: {{ $pesanan->book_date }}</div>
                                    </div>
                                </li>
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-3 text-dua "><strong>Waktu Keberangkatan</strong></div>
                                        <div class="col-9 fw-medium">: {{ $pesanan->waktu_keberangkatan }}</div>
                                    </div>
                                </li>
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-3 text-dua "><strong>Total Pembayaran</strong></div>
                                        <div class="col-9 fw-medium">: {{ $pesanan->total_harga }}</div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card border-0 shadow-sm rounded">
                        <div class="card-body">
                        @if ($pesanan->pelanggan && $pesanan->pelanggan->isNotEmpty())
                            {{-- TAMPILKAN DATA PENUMPANG TRAVEL --}}
                            <h4 class="mt-4">Detail Penumpang Travel</h4>
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center secondary text-white">
                                        <th>NO</th>
                                        <th>Nama</th>
                                        <th>Nomer HP</th>
                                        <th>Alamat Keberangkatan</th>
                                        <th>Alamat Tujuan</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pesanan->pelanggan as $no => $pelanggan)
                                        <tr class="text-center">
                                            <td>{{ $no + 1 }}</td>
                                            <td>{{ $pelanggan->name }}</td>
                                            <td>{{ $pelanggan->phone }}</td>
                                            <td>{{ $pelanggan->alamat_keberangkatan }}</td>
                                            <td>{{ $pelanggan->alamat_tujuan }}</td>
                                            <td>{{ $pelanggan->catatan }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @elseif ($pesanan->barang)
                            {{-- TAMPILKAN DATA PENGIRIMAN barang --}}
                            <h4 class="mt-4">Detail Pengiriman Barang</h4>
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center secondary text-white">
                                        <th>NO</th>
                                        <th>Nama Pengirim</th>
                                        <th>No HP</th>
                                        <th>Alamat Pengirim</th>
                                        <th>Nama Penerima</th>
                                        <th>No HP Penerima</th>
                                        <th>Alamat Penerima</th>
                                        <th>Ukuran Barang</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="text-center">
                                        <td>1</td>
                                        <td>{{ $pesanan->barang->nama_pengirim }}</td>
                                        <td>{{ $pesanan->barang->no_pengirim }}</td>
                                        <td>{{ $pesanan->barang->alamat_pengirim }}</td>
                                        <td>{{ $pesanan->barang->nama_penerima }}</td>
                                        <td>{{ $pesanan->barang->no_penerima }}</td>
                                        <td>{{ $pesanan->barang->alamat_penerima }}</td>
                                        <td>{{ $pesanan->barang->ukuran_paket }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        @else
                            <p class="text-center mt-4">Tidak ada data penumpang atau paket untuk pesanan ini.</p>
                        @endif
                        

                        </div>
                    </div>
                </div>
            </div>
           
                <button  id="pay-button" class="btn btn-success mt-3">
                    <i class="fas fa-credit-card"></i> Bayar Sekarang
                </button>
        </div>

    </main>


    <footer id="footer" class="footer">

        <div class="container copyright text-center mt-4">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">TravelBanyuBancar</strong> <span>All Rights
                    Reserved</span></p>
            <div class="credits">
                <!-- All the links in the footer should remain intact. -->
                <!-- You can delete the links only if you've purchased the pro version. -->
                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
            </div>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/waypoints/noframework.waypoints.js') }}"></script>
    <script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>

    <!-- Main JS File -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script type="text/javascript">
        // For example trigger on button clicked, or any time you need
        var payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function() {
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    alert("Payment success!");
                    console.log(result);
                    window.location.href = "{{ route('checkout.success') }}";
                },
                onPending: function(result) {
                    alert("Waiting for your payment!");
                    console.log(result);
                },
                onError: function(result) {
                    alert("Payment failed!");
                    console.log(result);
                },
                onClose: function() {
                    alert('You closed the popup without finishing the payment');
                }
            });
        });
    </script>
</body>

</html>
