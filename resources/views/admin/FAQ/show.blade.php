@extends('components._app')

@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <div class="container-fluid py-4">
            <div class="content-wrapper pb-5">
                <div class="container mt-5 mb-5">
                    <h4 class="text-satu mb-4">Detail FAQ</h4>
                    <div class="row g-4">
                       

                        <!-- Detail Armada -->
                        <div class="col-md-10">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body">
                                    <h3>{{ $faq->pertanyaan }}</h3>
                                    <hr/>
                                    <p>
                                        <p>{{$faq->jawaban}}</p>
                                    </p>
                                    <hr/>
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
