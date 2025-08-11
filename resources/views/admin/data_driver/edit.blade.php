@extends('components._app')
@section('content')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
  
    <div class="container-fluid py-4">
        <div class="content-wrapper pb-5">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0 text-bold fs-3">Edit Driver</h1>
                        </div>
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm rounded">
                            <div class="card-body">
                                <form action="{{route('drivers.update',$driver->id)}}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <!-- Upload Gambar -->
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">Foto</label>
                                        <input type="file" name="image" class="form-control" 
                                        >
                                        @if ($driver->image)
                                        <small class="text-muted">Foto saat ini: <br>
                                            <img src="{{ asset('storage/drivers/' . $driver->image) }}" alt="Foto Armada" width="150">
                                        </small>
                                    @endif
                                    </div>
        
                                    <!-- Nama  -->
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">Nama</label>
                                        <input type="text" name="name" class="form-control" value="{{old('name',$driver->name)}}"
                                            placeholder="Masukkan Nama Driver" required>
                                    </div>
        
                                    <!-- No Telepon  -->
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">No Telepon</label>
                                        <input type="text" name="phone" class="form-control"  value="{{old('phone',$driver->phone)}}"
                                            placeholder="Masukkan Nomor Telepon" required>
                                    </div>
                                    <!-- No Lisensi  -->
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">No Lisensi</label>
                                        <input type="text" name="nomor_lisensi" class="form-control"  value="{{old('nomor_lisensi',$driver->nomor_lisensi)}}"
                                            placeholder="Masukkan Nomor Lisensi" required>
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