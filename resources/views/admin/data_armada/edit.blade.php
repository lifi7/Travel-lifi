@extends('components._app')
@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">

        <div class="container-fluid py-4">
            <div class="content-wrapper pb-5">
                <div class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                            <h1 class="m-0 text-bold fs-3">Edit Armada</h1>
                        </div>
                        </div><!-- /.row -->
                    </div><!-- /.container-fluid -->
                </div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body">
                                    <form action="{{ route('armadas.update', $armada->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <!-- Upload Gambar -->
                                        <div class="mb-3">
                                            <label class="form-label font-weight-bold">Foto Armada</label>
                                            <input type="file" name="image" class="form-control">
                                            @if ($armada->image)
                                                <small class="text-muted">Foto saat ini: <br>
                                                    <img src="{{ asset('storage/armadas/' . $armada->image) }}"
                                                        alt="Foto Armada" width="150">
                                                </small>
                                            @endif
                                        </div>

                                        <!-- Nama Armada -->
                                        <div class="mb-3">
                                            <label class="form-label font-weight-bold">Nama Armada</label>
                                            <input type="text" name="nama_armada" class="form-control"
                                                value="{{ old('nama_armada', $armada->nama_armada) }}"
                                                placeholder="Masukkan Nama Armada" required>
                                        </div>

                                        <!-- Jenis & Tahun -->
                                        <div class="mb-3">
                                            <label class="form-label font-weight-bold">Jenis & Tahun</label>
                                            <input type="text" name="jenis_tahun" class="form-control"
                                                value="{{ old('jenis_tahun', $armada->jenis_tahun) }}"
                                                placeholder="Contoh: Elf 2020" required>
                                        </div>

                                        <!-- Plat Nomor -->
                                        <div class="mb-3">
                                            <label class="form-label font-weight-bold">Plat Nomor</label>
                                            <input type="text" name="plat_nomor" class="form-control"
                                                value="{{ old('plat_nomor', $armada->plat_nomor) }}"
                                                placeholder="Masukkan Plat Nomor" required>
                                        </div>

                                        <!-- Jumlah Kursi -->
                                        <div class="mb-3">
                                            <label class="form-label font-weight-bold">Jumlah Kursi</label>
                                            <input type="number" name="jumlah_kursi" class="form-control"
                                                value="{{ old('jumlah_kursi', $armada->jumlah_kursi) }}"
                                                placeholder="Masukkan Jumlah Kursi" required>
                                        </div>

                                        <!-- Status Armada -->
                                        <div class="mb-3">
                                            <label class="form-label font-weight-bold">Status Armada</label>
                                            <select name="status" class="form-select" required>
                                                <option value="">-- Pilih Status --</option>
                                                <option value="Tersedia"
                                                    {{ old('status', $armada->status) == 'Tersedia' ? 'selected' : '' }}>
                                                    Tersedia</option>
                                                <option value="Dalam Perjalanan"
                                                    {{ old('status', $armada->status) == 'Dalam Perjalanan' ? 'selected' : '' }}>
                                                    Dalam Perjalanan</option>
                                                <option value="Dalam Perbaikan"
                                                    {{ old('status', $armada->status) == 'Dalam Perbaikan' ? 'selected' : '' }}>
                                                    Dalam Perbaikan</option>
                                            </select>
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
