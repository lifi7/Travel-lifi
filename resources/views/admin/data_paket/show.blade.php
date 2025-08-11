@extends('components._app')

@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <div class="container-fluid py-4">
            <div class="content-wrapper pb-5">
                <div class="container mt-5 mb-5">
                    <h4 class="text-satu mb-4">Detail Rute Paket</h4>
                    <div class="row g-4">

                        <!-- Detail Rute -->
                        <div class="col-md-12">
                            <div class="card border-0 shadow-sm rounded">
                                
                                <div class="card-body">
                                    <ul class="list-group ">

                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-3 text-dua "><strong>Kota Keberangkatan</strong></div>
                                                <div class="col-9 fw-medium">: {{ $paket->keberangkatan }}</div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-3 text-dua "><strong>Kota Tujuan</strong></div>
                                                <div class="col-9 fw-medium">: {{ $paket->tujuan }}</div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-3 text-dua "><strong>Waktu</strong></div>
                                                <div class="col-9 fw-medium">: {{ \Carbon\Carbon::createFromFormat('H:i:s', $paket->waktu)->format('H:i') }}</div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-3 text-dua "><strong>Harga</strong></div>
                                                <div class="col-9 fw-medium">: Rp.{{ number_format($paket->harga, 0, ',', '.') }}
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
