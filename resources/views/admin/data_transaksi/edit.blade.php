@extends('components._app')
@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">

        <div class="container-fluid py-4">
            <div class="content-wrapper pb-5">
                <div class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h1 class="m-0 text-bold fs-3">Edit Transaksi</h1>
                            </div><!-- /.col -->
                        </div><!-- /.row -->
                    </div><!-- /.container-fluid -->
                </div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body">
                                 
        
                                    <form action="{{ route('transaksis.update', $pesanan->pesanan_id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label text-dua font-weight-bold">ID Pesanan</label>
                                                    <input type="text" class="form-control" name="pesanan_id"
                                                        value="{{ $pesanan->pesanan_id }}" readonly>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label class="font-weight-bold text-dua">Nama</label>
                                                    <input type="text" class="form-control" name="nama"
                                                        value="{{ $pesanan->user->name }}" readonly>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-dua font-weight-bold">Email</label>
                                                    <input type="email" class="form-control" name="email"
                                                        value="{{ $pesanan->user->email }}" readonly>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-dua font-weight-bold">Tanggal Pemesanan</label>
                                                    <input type="text" class="form-control" name="book_at"
                                                        value="{{ \Carbon\Carbon::parse($pesanan->book_at)->translatedFormat('d F Y') }}"
                                                        readonly>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-dua font-weight-bold">Tanggal Keberangkatan</label>
                                                    <input type="text" class="form-control" name="waktu_keberangkatan"
                                                        value="{{ \Carbon\Carbon::parse($pesanan->waktu_keberangkatan)->translatedFormat('d F Y H:i') }}"
                                                        readonly>
                                                </div>
                                            </div>
        
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label text-dua font-weight-bold">Nama Armada</label>
                                                    <select name="armada_id" id="armada_id" class="form-select">
                                                        <option value="">-- Pilih Armada --</option>
                                                        @foreach ($armadas as $armada)
                                                            <option value="{{ $armada->id }}" {{ $pesanan->armada_id == $armada->id ? 'selected' : '' }}>
                                                                {{ $armada->nama_armada }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-dua font-weight-bold">Nama Driver</label>
                                                    <select name="driver_id" id="driver_id" class="form-select">
                                                        <option value="">-- Pilih Driver --</option>
                                                        @foreach ($drivers as $driver)
                                                            <option value="{{ $driver->id }}" {{ $pesanan->driver_id == $driver->id ? 'selected' : '' }}>
                                                                {{ $driver->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-dua font-weight-bold">Status Pembayaran</label>
                                                    <input type="text" class="form-control" name="status_payment"
                                                        value="{{ $pesanan->payment_status }}" readonly>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-dua font-weight-bold">Metode Pembayaran</label>
                                                    <input type="text" class="form-control" name="payment_method"
                                                        value="{{ $pesanan->payment_method }}" readonly>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-dua font-weight-bold">Status Pemesanan</label>
                                                    <select name="status" class="form-select">
                                                        <option value="">-- Pilih Status --</option>
                                                        @foreach ($statuses as $status)
                                                            <option value="{{ $status }}"
                                                                {{ $pesanan->status == $status ? 'selected' : '' }}>
                                                                {{ ucfirst($status) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end">
                                            <button type="submit" class="btn bg-gradient-success text-white mx-1">PERBARUI</button>
                                            <button type="reset" class="btn bg-gradient-warning text-white">ATUR ULANG</button>
                                        </div>
                                    </form>
        
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
@endsection

@section('script')
    <script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .then(editor => {
                editor.model.document.on('change:data', () => {
                    document.querySelector('#editor').value = editor.getData();
                });
            })
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
