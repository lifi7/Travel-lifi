<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
    <title>Login | Travel Banyu Bancar</title>

    <!-- Fonts and icons -->
    <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/soft-ui-dashboard/assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/soft-ui-dashboard/assets/css/nucleo-svg.css" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link id="pagestyle" href="../assets/css/soft-ui-dashboard.css?v=1.1.0" rel="stylesheet" />
    <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <main class="main-content min-vh-100 d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card shadow-lg rounded-3 border-0">
                        <div class="card-header text-center bg-transparent mt-3">
                            <h3 class="font-weight-bolder text-info">Selamat Datang</h3>
                            <p class="mb-0">Masukkan email dan kata sandi untuk masuk</p>
                        </div>
                        <div class="card-body px-4 py-3">
                            <!-- Menampilkan pesan kesalahan jika ada -->
                            @if (session('Gagal'))
                                <div class="alert" role="alert" style="color: red; text-align: center;">
                                    {{ session('Gagal') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert" role="alert" style="color: red; text-align: center;">
                                    @foreach ($errors->all() as $error)
                                        <p>{{ $error }}</p>
                                    @endforeach
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login.submit') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required autocomplete="on">
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Kata Sandi</label>
                                    <input type="password" class="form-control" id="password" name="password" required autocomplete="off">
                                </div>
                                <div class="text-end mb-3">
                                    <a href="{{ route('password.request') }}" class="text-info fw-bold text-sm">Lupa kata sandi?</a>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-info text-white">Masuk</button>
                                </div>
                            </form>
                        </div>
                        <div class="card-footer text-center py-3">
                            <p class="mb-0 text-sm">
                                Belum Punya Akun?
                                <a href="{{ route('signup') }}" class="text-info font-weight-bold">Daftar</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Core JS Files -->
    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), { damping: '0.5' });
        }
    </script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="../assets/js/soft-ui-dashboard.min.js?v=1.1.0"></script>
</body>

</html>