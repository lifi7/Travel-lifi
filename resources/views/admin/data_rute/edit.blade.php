@extends('components._app')
@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">

        <div class="container-fluid py-4">
            <div class="content-wrapper pb-5">
                <div class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                              <div class="col-sm-6">
                            <h1 class="m-0 text-bold fs-3">Edit Rute</h1>
                        </div><!-- /.col -->
                        </div><!-- /.row -->
                    </div><!-- /.container-fluid -->
                </div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body">
                                    <form action="{{ route('rutes.update', $rute->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <!-- Keberangkatan -->
                                        <div class="mb-3">
                                            <label class="form-label font-weight-bold">Keberangkatan</label>
                                            <input type="text" name="keberangkatan" class="form-control"
                                                value="{{ old('keberangkatan', $rute->keberangkatan) }}"
                                                placeholder="Masukkan Nama Kota Keberangkatan" required>
                                        </div>
                                        <!-- Tujuan -->
                                        <div class="mb-3">
                                            <label class="form-label font-weight-bold">Tujuan</label>
                                            <input type="text" name="tujuan" class="form-control"
                                                value="{{ old('tujuan', $rute->tujuan) }}"
                                                placeholder="Masukkan Nama Kota Tujuan" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label font-weight-bold">Isi</label>
                                            <textarea id="editor" name="deskripsi" class="form-control" rows="4" placeholder="Masukkan Deskripsi Tentang Kami" required>{{old('deskripsi', $rute->deskripsi)}}</textarea>
                                        </div>
                                        <!-- Waktu -->
                                        <div class="mb-3">
                                            <label class="form-label font-weight-bold">Waktu</label>
                                            <input type="time" name="waktu" class="form-control"
                                                value="{{ old('waktu', \Carbon\Carbon::parse($rute->waktu)->format('H:i')) }}"
                                                placeholder="Masukkan Waktu paket" required>

                                        </div>
                                        <!-- Harga -->
                                        <div class="mb-3">
                                            <label class="form-label font-weight-bold">Harga</label>
                                            <input type="number" name="harga" class="form-control"
                                                value="{{ old('harga', $rute->harga) }}" placeholder="Masukkan Nama Armada"
                                                required>
                                        </div>


                                        <!-- Tombol Submit -->
                                        <button type="submit" class="btn bg-gradient-success text-white">Ubah</button>
                                        <button type="reset" class="btn bg-gradient-warning text-white">Reset</button>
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
