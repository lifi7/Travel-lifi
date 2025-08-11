<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Form Pemesanan Travel</title>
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

    <!-- =======================================================
    * Template Name: Arsha
    * Template URL: https://bootstrapmade.com/arsha-free-bootstrap-html-template-corporate/
    * Updated: Aug 07 2024 with Bootstrap v5.3.3
    * Author: BootstrapMade.com
    * License: https://bootstrapmade.com/license/
    ======================================================== -->
</head>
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

        <section id="team" class="team section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Form Pemesanan Travel</h2>
                {{-- <p>Kami menyediakan layanan transportasi dan logistik yang aman, nyaman, dan terpercaya.</p> --}}
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row">

                    <div class="col-md-12">
                        <form action="{{ route('pesanan.store') }}" method="POST">
                            @csrf
                            <div class="card p-3">
                                <div class="mt-4 mb-4">
                                    <h6 class="text-uppercase">Detail Keberangakatan</h6>
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <div class="inputbox mt-3 mr-2">
                                                <select name="keberangkatan" id="keberangkatan" class="form-control"
                                                    required>
                                                    <option value="" selected disabled>Pilih Keberangkatan
                                                    </option>
                                                    @foreach ($rutes->unique('keberangkatan') as $rute)
                                                        <option value="{{ $rute->keberangkatan }}">{{ $rute->keberangkatan }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            
                                        </div>
                                        <div class="col-md-6">
                                            <div class="inputbox mt-3 mr-2">
                                                <select name="tujuan" id="tujuan" class="form-control" required>
                                                    <option value="" selected disabled>Pilih Tujuan</option>
                                                    @foreach ($rutes->unique('tujuan') as $rute )
                                                        <option value="{{$rute->tujuan}}">{{$rute->tujuan}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-6">
                                            <div class="inputbox mt-3 mr-2 position-relative">
                                                <label for="tanggal_keberangkatan" class="label-tanggal">Tanggal
                                                    Keberangkatan</label>
                                                <input type="date" name="tanggal_keberangkatan"
                                                    id="tanggal_keberangkatan" class="form-control" required="required">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="inputbox mt-3 mr-2">
                                                <label for="waktu" class="label-waktu">Waktu</label>
                                                <select name="waktu" id="waktu" class="form-control" required>
                                                    <option value="" selected disabled>Pilih Waktu</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4 mb-4">
                                        <h6 class="text-uppercase">Detail Penumpang</h6>
                                        <div id="passenger-container">
                                            <div class="passenger-form">
                                                <h6 class="text-uppercase mt-4 ">Penumpang 1</h6>
                                                <div class="inputbox mt-3">
                                                    <input type="text" name="name[]" class="form-control" placeholder="Nama" required>
                                                </div>
                                                <div class="inputbox mt-3">
                                                    <input type="tel" name="phone[]" class="form-control" placeholder="No. Telp" required>
                                                </div>
                                                <div class="row mt-3">
                                                    <div class="col-md-6">
                                                        <div class="inputbox mt-3 mr-2">
                                                            <input type="text" name="alamat_keberangkatan[]" class="form-control" placeholder="Alamat Keberangkatan" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="inputbox mt-3 mr-2">
                                                            <input type="text" name="alamat_tujuan[]" class="form-control" placeholder="Alamat Tujuan" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="inputbox mt-3">
                                                    <input type="text" name="catatan[]" class="form-control" placeholder="Catatan tambahan">
                                                </div>                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4 mb-4" id="passenger-container">
                                        <a href="#" id="add-passenger"
                                            class="btn btn-sm btn-success text-white tambah-penumpang">
                                            <i class="bi bi-person-plus-fill"></i> Tambah Penumpang
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="rute_id" id="rute_id" value="">
                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-success">Pesan Tiket</button>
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
    <script src="assets/vendor/php-email-from_travel/validate.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
    <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>
    <script>
        const ruteData = @json($rutes);
    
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
    
    

<script>
    let passengerCount = 1;
document.getElementById('add-passenger').addEventListener('click', function(e) {
    e.preventDefault();
    passengerCount++;

    const container = document.getElementById('passenger-container');
    const newForm = document.createElement('div');
    newForm.classList.add('passenger-form');

    newForm.innerHTML = `
        <h6 class="text-uppercase mt-4">Penumpang ${passengerCount}</h6>
        <div class="inputbox mt-3">
            <input type="text" name="name[]" class="form-control" placeholder="Nama" required>
        </div>
        <div class="inputbox mt-3">
            <input type="tel" name="phone[]" class="form-control" placeholder="No. Telp" required pattern="[0-9]{10,13}"
                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
        </div>
        <div class="row mt-3">
            <div class="col-md-6">
                <div class="inputbox mt-3 mr-2">
                    <input type="text" name="alamat_keberangkatan[]" class="form-control" placeholder="Alamat Keberangkatan" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="inputbox mt-3 mr-2">
                    <input type="text" name="alamat_tujuan[]" class="form-control" placeholder="Alamat Tujuan" required>
                </div>
            </div>
        </div>
        <div class="inputbox mt-3">
            <input type="text" name="catatan[]" class="form-control" placeholder="Catatan tambahan">
        </div>
    `;

    container.appendChild(newForm);
});

</script>

</body>

</html>
