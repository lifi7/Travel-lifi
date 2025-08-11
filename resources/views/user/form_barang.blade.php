<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Form Pemesanan Kirim Paket/Barang</title>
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

    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet">
    <style>
        .form-control {
            border-bottom: 2px solid #eee !important;
            border: none;
            font-weight: 600
        }

        .form-control:focus {
            color: #495057;
            background-color: #fff;
            border-color: #8bbafe;
            outline: 0;
            box-shadow: none;
            border-radius: 0px;
            border-bottom: 2px solid blue !important;
        }



        .inputbox {
            position: relative;
            margin-bottom: 20px;
            width: 100%
        }

        .inputbox span {
            position: absolute;
            top: 7px;
            left: 11px;
            transition: 0.5s
        }

        .inputbox i {
            position: absolute;
            top: 13px;
            right: 8px;
            transition: 0.5s;
            color: #3F51B5
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0
        }

        .inputbox input:focus~span {
            transform: translateX(-0px) translateY(-15px);
            font-size: 12px
        }

        .inputbox input:valid~span {
            transform: translateX(-0px) translateY(-15px);
            font-size: 12px
        }

        .card-blue {

            background-color: #492bc4;
        }

        .hightlight {

            background-color: #5737d9;
            padding: 10px;
            border-radius: 10px;
            margin-top: 15px;
            font-size: 14px;
        }

        .yellow {

            color: #fdcc49;
        }

        .decoration {

            text-decoration: none;
            font-size: 14px;
        }

        .btn-success {
            color: #fff;
            background-color: #492bc4;
            border-color: #492bc4;
        }

        .btn-success:hover {
            color: #fff;
            background-color: #492bc4;
            border-color: #492bc4;
        }


        .decoration:hover {

            text-decoration: none;
            color: #fdcc49;
        }

        /* Label tetap terlihat */
        .label-tanggal,
        .label-waktu {
            position: absolute;
            top: -15px;
            left: 10px;
            font-size: 14px;
            color: #6c757d;
        }

        /* Pastikan input box memiliki posisi relatif */
        .inputbox {
            position: relative;
        }

        .tambah-penumpang {
            text-decoration: none;
            color: inherit;
            /* Menggunakan warna default teks */
            font-weight: bold;
            transition: opacity 0.3s ease-in-out;
        }

        .tambah-penumpang:hover {
            opacity: 0.7;
            /* Efek transparansi saat hover */
            text-decoration: none;
            /* Menghilangkan underline saat hover */
        }
    </style>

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
                        <li class="current">Kirim Paket</li>
                    </ol>
                </nav>
                <h1>Pemesanan Pengiriman Paket</h1>
            </div>
        </div><!-- End Page Title -->

        <section id="team" class="team section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Form Pemesanan Kirim Paket/Barang</h2>
            </div><!-- End Section Title -->

            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                      <form action="{{ route('pesanan_barang.store') }}" method="POST">
                            @csrf
                            <div class="card p-3">
                                <div class="mt-4 mb-4">
                                    <h6 class="text-uppercase">Detail Pengiriman</h6>
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <div class="inputbox mt-3 mr-2">
                                                <select name="keberangkatan" id="keberangkatan" class="form-control"
                                                    required>
                                                    <option value="" selected disabled>Asal Pengiriman</option>
                                                    @foreach ($pakets->unique('keberangkatan') as $paket)
                                                        <option value="{{ $paket->keberangkatan }}">
                                                            {{ $paket->keberangkatan }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="inputbox mt-3 mr-2">
                                                <select name="tujuan" id="tujuan" class="form-control" required>
                                                    <option value="" selected disabled>Tujuan Pengiriman</option>
                                                    @foreach ($pakets->unique('tujuan') as $paket)
                                                        <option value="{{ $paket->tujuan }}">{{ $paket->tujuan }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-6">
                                            <div class="inputbox mt-3 mr-2 position-relative">
                                                <label class="label-tanggal">Tanggal Pengiriman</label>
                                                <input type="date" name="tanggal_pengiriman" class="form-control"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="inputbox mt-3 mr-2">
                                                <label class="label-waktu">Waktu</label>
                                                <select name="waktu" id="waktu" class="form-control" required>
                                                    <option value="" selected disabled>Pilih Waktu</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Data Pengirim -->
                                    <h6 class="text-uppercase mt-4">Data Pengirim</h6>
                                    <div class="passenger-form">
                                        <div class="inputbox mt-3">
                                            <input type="text" name="nama_pengirim" class="form-control" placeholder="Nama Pengirim" required>
                                        </div>
                                        <div class="inputbox mt-3">
                                            <input type="tel" name="no_pengirim" class="form-control" placeholder="No. Telp Pengirim" required
                                                pattern="[0-9]{10,13}"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        </div>
                                        <div class="inputbox mt-3">
                                            <input type="text" name="alamat_pengirim" class="form-control" placeholder="Alamat Lengkap Pengirim" required>
                                            
                                        </div>
                                    </div>

                                    <!-- Data Penerima -->
                                    <h6 class="text-uppercase mt-4">Data Penerima</h6>
                                    <div class="inputbox mt-3">
                                        <input type="text" name="nama_penerima" class="form-control" placeholder="Nama Penerima" required>
                                        
                                    </div>
                                    <div class="inputbox mt-3">
                                        <input type="tel" name="no_penerima" class="form-control" placeholder="No. Telp Penerima" required
                                            pattern="[0-9]{10,13}"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                    </div>
                                    <div class="inputbox mt-3">
                                        <input type="text" name="alamat_penerima" class="form-control" placeholder="Alamat Lengkap Penerima" required>
                                    </div>

                                    <!-- Detail Paket -->
                                    <h6 class="text-uppercase mt-4">Detail Paket</h6>
                                    <div class="inputbox mt-3">
                                        <input type="text" name="ukuran_paket" class="form-control" placeholder="Ukuran Paket (P x L x T)" required>
                                       
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 mb-4 d-flex justify-content-between">
                               
                                <button type="submit" class="btn btn-success px-3">Pesan</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

        </section><!-- /Team Section -->

    </main>


    <footer id="footer" class="footer">

        <div class="container copyright text-center mt-4">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">TravelBanyuBancar</strong> <span>All Rights
                    Reserved</span></p>
          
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
  
    <script>
        const ruteData = @json($pakets);
    
        const keberangkatanSelect = document.getElementById('keberangkatan');
        const tujuanSelect = document.getElementById('tujuan');
        const waktuSelect = document.getElementById('waktu');
    
        function updateWaktuOptions() {
            const selectedKeberangkatan = keberangkatanSelect.value;
            const selectedTujuan = tujuanSelect.value;
    
            // Kosongkan opsi waktu
            waktuSelect.innerHTML = '<option value="" selected disabled>Pilih Waktu</option>';
    
            if (selectedKeberangkatan && selectedTujuan) {
                const filtered = ruteData.filter(r => 
                    r.keberangkatan === selectedKeberangkatan &&
                    r.tujuan === selectedTujuan
                );
    
                filtered.forEach(r => {
                    // Format waktu jadi 07:00
                    const waktuFormatted = r.waktu?.slice(0, 5); 
                    if (waktuFormatted) {
                        const option = document.createElement('option');
                        option.value = waktuFormatted;
                        option.textContent = waktuFormatted;
                        waktuSelect.appendChild(option);
                    }
                });
            }
        }
    
        keberangkatanSelect.addEventListener('change', updateWaktuOptions);
        tujuanSelect.addEventListener('change', updateWaktuOptions);
    </script>
</body>

</html>
