@extends('components._app')

@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <div class="container-fluid py-4">
            <div class="content-wrapper pb-5">
                <div class="container mt-5 mb-5">
                    <h4 class="text-satu mb-4">Detail Driver</h4>
                    <div class="row g-4">
                        <!-- Gambar Armada -->
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body ">
                                    <img src="{{$driver->image ? asset('storage/drivers/' .$driver->image) : asset('images/profile.jpg') }}" alt="foto profile" class="img-fluid rounded mx-auto d-block" width="200px" height="200px">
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
                                                <div class="col-3 fw-semibold"><strong>Nama</strong></div>
                                                <div class="col-9 fw-medium">: {{$driver->name }}</div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-3 fw-semibold"><strong>Alamat</strong></div>
                                                <div class="col-9 fw-medium">: {{$driver->nomor_lisensi }}</div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-3 text-dua fw-semibold"><strong>No Telepon</strong></div>
                                                <div class="col-9 fw-medium">: {{$driver->phone }}</div>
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
