@extends('components._app')
@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <!-- Navbar -->
        <x-navbar title="Data Rute" />
        <!-- End Navbar -->
        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                            <h6>Data Rute</h6>
                            <a class="btn bg-gradient-warning mb-0" href="{{ route('rutes.create') }}">
                                <i class="fas fa-plus"></i>&nbsp;&nbsp; Tambah Rute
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
                                                Keberangkatan</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                Tujuan</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center" style="width: 20%">
                                                Deskripsi</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                Waktu</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                Harga</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $no=($rutes->currentPage() -1) * $rutes->perPage() +1;
                                        @endphp
                                        @forelse ($rutes as $rute)
                                            <tr>
                                                <td class="text-center">
                                                    <h6 class="mb-0 text-sm">{{ $no++ }}</h6>
                                                </td>
                                                <td class="text-center">
                                                    <h6 class="mb-0 text-sm">{{ $rute->keberangkatan}}</h6>
                                                </td>
                                                <td class="text-center">
                                                    <h6 class="mb-0 text-sm">{{ $rute->tujuan}}</h6>
                                                </td>
                                                <td class="text-center text-wrap text-break" style="width: 20%">
                                                    <h6 class="mb-0 text-sm">{{ $rute->deskripsi}}</h6>
                                                </td>
                                                <td class="text-center">
                                                    <p class="text-xs text-secondary mb-0 text-center">{{ \Carbon\Carbon::createFromFormat('H:i:s', $rute->waktu)->format('H:i') }}
                                                    </p>
                                                </td>
                                                <td class="text-center">
                                                    <p class="text-xs text-secondary mb-0 text-center">
                                                       Rp.{{ number_format($rute->harga, 0, ',', '.') }}
                                                    </p>
                                                </td>

                                                <td class="text-center text-sm">
                                                    <a href="{{route('rutes.show',$rute->id)}}"
                                                        class="btn btn-outline-success me-1">
                                                        <i class="fas fa-eye fs-5"></i>
                                                    </a>
                                                    <a href="{{route('rutes.edit',$rute->id)}}"
                                                        class="btn btn-outline-info me-1">
                                                        <i class="fas fa-pencil-alt fs-5"></i>
                                                    </a>
                                                    <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                                    action="{{route('rutes.destroy',$rute->id)}}" method="POST" style="display:inline;">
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
                                            <td colspan="7" class="text-center text-danger">Data Rute belum tersedia.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                             <div class="d-flex justify-content-center mt-4">
                                {{$rutes->links('vendor.pagination.bootstrap-5')}}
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
