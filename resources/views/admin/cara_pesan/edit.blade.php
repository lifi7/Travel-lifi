@extends('components._app')
@section('content')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
  
    <div class="container-fluid py-4">
        <div class="content-wrapper pb-5">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <div class="col-sm-6">
                            <h1 class="m-0 text-bold fs-3">Edit Cara Memesan</h1>
                        </div>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm rounded">
                            <div class="card-body">
                                <form action="{{ route('caras.update', $cara->id) }}"  method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                        
                                    <!-- Upload Foto Armada -->
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">Nama</label>
                                        <input type="text" name="icon" class="form-control" value="{{old('icon',$cara->icon)}}"
                                            placeholder="Masukkan Icon" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">Nama</label>
                                        <input type="text" name="judul" class="form-control" value="{{old('judul',$cara->judul)}}"
                                            placeholder="Masukkan Judul" required>
                                    </div>
                                    <!-- Jenis & Tahun -->
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">Isi</label>
                                        <textarea id="editor" name="isi" class="form-control" rows="4" placeholder="Masukkan Isi Cara" required>{{ old('isi', $cara->isi) }}</textarea>
                                    </div>
            
                                    
            
                                    <!-- Tombol -->
                                    <button type="submit" class="btn bg-gradient-success text-white">Simpan</button>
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