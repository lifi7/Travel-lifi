@extends('components._app')
@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <!-- Navbar -->
        <x-navbar title="Data Berita" />
        <!-- End Navbar -->
        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                            <h6>Data Berita</h6>
                            <a class="btn bg-gradient-warning mb-0" href="{{ route('beritas.create') }}">
                                <i class="fas fa-plus"></i>&nbsp;&nbsp; Tambah Berita
                            </a>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                No</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                Gambar</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center text-wrap" style="width: 30%">
                                                Judul</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center text-wrap" style="width: 50%">
                                                Isi</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($beritas as $berita)
                                            <tr>
                                                <td class="text-center">
                                                    <h6 class="mb-0 text-sm">{{ $loop->iteration }}</h6>
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        <img src="{{ asset('/storage/beritas/' . $berita->image) }}" class="avatar avatar-sm" alt="foto-armada">
                                                    </div>
                                                </td> 
                                                <td class="text-center text-wrap text-break" style="width: 20%; text-align:center !important;">
                                                    <h6 class="mb-0 text-sm ">{{ $berita->judul}}</h6>
                                                </td>
                                                <td class="text-center text-wrap text-break" style="width: 40%; text-align:justify !important;">
                                                    <p class="mb-0 text-sm ">{!! Str::words($berita->isi, 30, '...') !!}</p>
                                                </td>
                                            

                                                <td class="text-center text-sm">
                                                    <a href="{{route('beritas.show',$berita->id)}}"
                                                        class="btn btn-outline-success me-1">
                                                        <i class="fas fa-eye fs-5"></i>
                                                    </a>
                                                    <a href="{{route('beritas.edit',$berita->id)}}"
                                                        class="btn btn-outline-info me-1">
                                                        <i class="fas fa-pencil-alt fs-5"></i>
                                                    </a>
                                                    <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                                    action="{{route('beritas.destroy',$berita->id)}}" method="POST" style="display:inline;">
                                                  @csrf
                                                  @method('DELETE')
                                                  <button type="submit" class="btn btn-outline-danger">
                                                    <i class="fas fa-trash fs-5"></i>
                                                  </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-danger">Data Berita belum tersedia.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{ $beritas->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
@section('script')
    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="../assets/js/soft-ui-dashboard.min.js?v=1.1.0"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if (session('success'))
            Swal.fire({
                icon: "success",
                title: "BERHASIL",
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @elseif (session('error'))
            Swal.fire({
                icon: "error",
                title: "GAGAL!",
                text: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @endif
    </script>
@endsection
