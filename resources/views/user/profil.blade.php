
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Profil</title>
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
        .profile-container {
            max-width: 600px;
            /* background: white; */
            padding: 30px;
            border-radius: 10px;
            /* box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); */
            margin: auto;
            margin-top: 50px;
        }

        .padding {
            padding: 3rem !important;
            margin-left: 200px
        }

        .card-img-top {
            height: 300px;
        }

        .card-no-border .card {
            border-color: #d7dfe3;
            border-radius: 4px;
            margin-bottom: 30px;
            -webkit-box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.05);
            box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.05)
        }

        .card-body {
            -ms-flex: 1 1 auto;
            flex: 1 1 auto;
            padding: 1.25rem
        }

        .pro-img {
            margin-top: -80px;
            margin-bottom: 20px
        }

        .little-profile .pro-img img {
            width: 128px;
            height: 128px;
            -webkit-box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            border-radius: 100%
        }

        html body .m-b-0 {
            margin-bottom: 0px
        }

        h3 {
            line-height: 30px;
            font-size: 21px
        }

        .btn-rounded.btn-md {
            padding: 12px 35px;
            font-size: 16px
        }

        html body .m-t-10 {
            margin-top: 10px
        }

        .btn-primary,
        .btn-primary.disabled {
            background: #7460ee;
            border: 1px solid #7460ee;
            -webkit-box-shadow: 0 2px 2px 0 rgba(116, 96, 238, 0.14), 0 3px 1px -2px rgba(116, 96, 238, 0.2), 0 1px 5px 0 rgba(116, 96, 238, 0.12);
            box-shadow: 0 2px 2px 0 rgba(116, 96, 238, 0.14), 0 3px 1px -2px rgba(116, 96, 238, 0.2), 0 1px 5px 0 rgba(116, 96, 238, 0.12);
            -webkit-transition: 0.2s ease-in;
            -o-transition: 0.2s ease-in;
            transition: 0.2s ease-in
        }

        .btn-rounded {
            border-radius: 60px;
            padding: 7px 18px
        }

        .m-t-20 {
            margin-bottom: 10px
        }

        .text-center {
            text-align: center !important
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            color: #455a64;
            font-family: "Poppins", sans-serif;
            font-weight: 400
        }

        p {
            margin-top: 0;
            margin-bottom: 1rem
        }
    </style>
</head>

<body>

    <header id="header" class="header d-flex align-items-center sticky-top">
        <x-header />
    </header>

    <main class="main pt-5">
        <!-- Page Title -->
        <div class="page-title">
            <div class="container">
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{route('home')}}">Home</a></li>
                        <li class="current">Profil</li>
                    </ol>
                </nav>
                <h1>Profil</h1>
            </div>
        </div><!-- End Page Title -->
          <div class="profile-container">
              <div class="card">
                  <img class="card-img-top" src="{{ asset('assets/img/bayubancar.jpg') }}" alt="Card image cap">
                  <div class="card-body little-profile text-center">
                      <div class="pro-img">
                          <img src="{{ auth()->user()->img ? asset('storage/' . auth()->user()->img) : asset('assets/img/profile.jpg') }}"
                              alt="user">
                      </div>
                      <h3 class="m-b-0">{{ $profile->name }}</h3>
                      <p>{{ $profile->email }}</p>
                      <div class="row text-center m-t-20 flex-column align-items-center">
                        <div class="col-12 m-t-10">
                            <h3 class="m-b-0 font-light">Alamat</h3>
                            <p>{{$profile->address}}</p>
                        </div>
                        <div class="col-12 m-t-10">
                            <h3 class="m-b-0 font-light">Nomor Telepon</h3>
                            <p>{{$profile->phone}}</p>
                        </div>
                        <div class="col-12 m-t-10">
                            <h3 class="m-b-0 font-light">Pesanan</h3>
                            <p>{{ $profile->pesanan->count() }} Pesanan</p>
                        </div>
                    </div>
                    
                      <div class="d-flex justify-content-center gap-2 mt-3">
                          <!-- Logout Button -->
                          <a href="{{ route('logout') }}" class="btn btn-outline-danger btn-md btn-rounded"
                              onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                              Logout
                          </a>
                          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                              @csrf
                          </form>
  
                          <a type="button" class="waves-effect waves-dark btn btn-primary btn-md btn-rounded"
                              data-bs-toggle="modal" data-bs-target="#editProfileModal">
                              Edit Profile
                          </a>
                      </div>
                  </div>
              </div>
              <!-- MODAL EDIT PROFILE -->
              <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel"
                  aria-hidden="true">
                  <div class="modal-dialog">
                      <div class="modal-content">
                          <div class="modal-header">
                              <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"
                                  aria-label="Close"></button>
                          </div>
                          <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                              @csrf
                              @method('PUT')
                              <div class="modal-body">
                                  <div class="mb-3">
                                      <label for="name" class="form-label">Nama Lengkap</label>
                                      <input type="text" class="form-control" id="name" name="name"
                                          value="{{ auth()->user()->name }}" required>
                                  </div>
                                  <div class="mb-3">
                                      <label for="email" class="form-label">Email</label>
                                      <input type="email" class="form-control" id="email" name="email"
                                          value="{{ auth()->user()->email }}" required>
                                  </div>
                                  <div class="mb-3">
                                      <label for="phone" class="form-label">No Telepon</label>
                                      <input type="text" class="form-control" id="phone" name="phone"
                                          value="{{ auth()->user()->phone }}" required>
                                  </div>
                                  <div class="mb-3">
                                      <label for="address" class="form-label">Alamat</label>
                                      <input type="text" class="form-control" id="address" name="address"
                                          value="{{ auth()->user()->address }}" required>
                                  </div>
                                  <div class="mb-3">
                                      <label for="img" class="form-label">Foto Profil</label>
                                      <input type="file" class="form-control" id="img" name="img"
                                          accept="image/*">
                                  </div>
                              </div>
                              <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary"
                                      data-bs-dismiss="modal">Batal</button>
                                  <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                              </div>
                          </form>
  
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
    </section>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('showModal'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                var myModal = new bootstrap.Modal(document.getElementById("{{ session('showModal') }}"));
                myModal.show();
            });
        </script>
    @endif

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 1700,
                background: ' fff',
                color: ' #114232',
            });
        </script>
    @endif

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>

</html>

