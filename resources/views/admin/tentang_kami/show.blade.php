@extends('components._app')

@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <div class="container-fluid py-4">
            <div class="content-wrapper pb-5">
                <div class="container mt-5 mb-5">
                    <h4 class="text-satu mb-4">Detail Tentang Kami</h4>
                    <div class="row g-4">
                        <!-- Gambar Armada -->
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body d-flex justify-content-center">
                                        <img src="{{ asset('storage/abouts/' .$about->image)}} " alt="foto profile" class="img-fluid rounded mx-auto d-block" width="200px" height="200px">
                                    
                                </div>
                            </div>
                        </div>

                        <!-- Detail Armada -->
                        <div class="col-md-8">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body">
                                    <h3>{{ $about->judul }}</h3>
                                    <hr/>
                                    <code>
                                        <p>{!! $about->description !!}</p>
                                    </code>
                                    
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
