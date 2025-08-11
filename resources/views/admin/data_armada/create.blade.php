@extends('components._app')
@section('content')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
  
    <div class="container-fluid py-4">
        <div class="content-wrapper pb-5">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0 text-bold fs-3">Tambah Armada</h1>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm rounded">
                            <div class="card-body">
                                <form action="{{ route('armadas.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
            
                                    <!-- Upload Foto Armada -->
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">Foto Armada</label>
                                        <input type="file" name="image" class="form-control" required>
                                    </div>
            
                                    <!-- Nama Armada -->
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">Nama Armada</label>
                                        <input type="text" name="nama_armada" class="form-control" placeholder="Masukkan Nama Armada" required>
                                    </div>
            
                                    <!-- Jenis & Tahun -->
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">Jenis & Tahun</label>
                                        <input type="text" name="jenis_tahun" class="form-control" placeholder="Contoh: Elf 2020" required>
                                    </div>
            
                                    <!-- Plat Nomor -->
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">Plat Nomor</label>
                                        <input type="text" name="plat_nomor" class="form-control" placeholder="Masukkan Plat Nomor" required>
                                    </div>
            
                                    <!-- Jumlah Kursi -->
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">Jumlah Kursi</label>
                                        <input type="number" name="jumlah_kursi" class="form-control" placeholder="Masukkan Jumlah Kursi" required>
                                    </div>
            
                                    <!-- Status Armada -->
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">Status Armada</label>
                                        <select name="status" class="form-control" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Tersedia">Tersedia</option>
                                            <option value="Dalam Perjalanan">Dalam Perjalanan</option>
                                            <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                                        </select>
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