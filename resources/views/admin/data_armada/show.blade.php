@extends('components._app')

@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <div class="container-fluid py-4">
            <div class="content-wrapper pb-5">
                <div class="container mt-5 mb-5">
                    <h4 class="text-satu mb-4">Detail Armada</h4>
                    <div class="row g-4">
                        <!-- Gambar Armada -->
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body d-flex justify-content-center">
                                    <img src="{{ asset('/storage/armadas/' . $armada->image) }}" alt="Foto Armada"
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
                                                <div class="col-3 text-dua "><strong>Nama Armada</strong></div>
                                                <div class="col-9 fw-medium">: {{ $armada->nama_armada }}</div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-3 text-dua "><strong>Jenis dan Tahun</strong></div>
                                                <div class="col-9 fw-medium">: {{ $armada->jenis_tahun }}</div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-3 text-dua "><strong>Jumlah Kursi</strong></div>
                                                <div class="col-9 fw-medium">: {{ $armada->jumlah_kursi }}</div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-3 text-dua "><strong>Status</strong></div>
                                                <div class="col-9 fw-medium">: <span
                                                        class="badge 
                                                            @if ($armada->status == 'Dalam Perjalanan') bg-warning
                                                            @elseif($armada->status == 'Tersedia') bg-success
                                                            @elseif($armada->status == 'Dalam Perbaikan') bg-danger @endif">
                                                        {{ ucfirst($armada->status) }}
                                                    </span>
                                                </div>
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
