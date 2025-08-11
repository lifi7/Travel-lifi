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
                            <h1 class="m-0 text-bold fs-3">Edit FAQ</h1>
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
                                <form action="{{ route('faqs.update', $faq->id) }}"  method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                        
                                    <!-- Upload Foto Armada -->
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">Nama</label>
                                        <input type="text" name="pertanyaan" class="form-control" value="{{old('icon',$faq->pertanyaan)}}"
                                            placeholder="Masukkan Pertanyaan" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">Nama</label>
                                        <input type="text" name="jawaban" class="form-control" value="{{old('judul',$faq->jawaban)}}"
                                            placeholder="Masukkan Jawaban" required>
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