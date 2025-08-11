@extends('components._app')

@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <div class="container-fluid py-4">
            <div class="content-wrapper pb-5">
                <div class="container mt-5 mb-5">
                    <h4 class="text-satu mb-4">Detail Profile User</h4>
                    <div class="row g-4">
                        <!-- Gambar Armada -->
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body d-flex justify-content-center">
                                    <img src="{{$user->img ? asset('storage/' . $user->img) : asset('assets/img/profile.jpg') }}" alt="Foto Armada"
                                        class="img-fluid rounded-1" style="max-height: 230px; object-fit: cover;">
                                </div>
                            </div>
                        </div>

                        <!-- Detail Armada -->
                        <div class="col-md-9">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body">
                                    <ul class="list-group ">

                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-3 text-dua "><strong>Nama</strong></div>
                                                <div class="col-9 fw-medium">: {{ $user->name }}</div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-3 text-dua "><strong>Email</strong></div>
                                                <div class="col-9 fw-medium">: {{ $user->email }}</div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-3 text-dua "><strong>No Telepon</strong></div>
                                                <div class="col-9 fw-medium">: {{ $user->phone }}</div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-3 text-dua "><strong>Alamat</strong></div>
                                                <div class="col-9 fw-medium">: {{ $user->address }}</div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- End Detail -->
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
