@extends('components._app')
@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <!-- Navbar -->
        <x-navbar title="Data Transaksi" />
        <!-- End Navbar -->
        <div class="container-fluid py-4">
            <div class="row">
                <div class="py-4">
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                                    <h6>Data Transaksi</h6>
                                    <div class="d-flex flex-wrap align-items-center gap-2">

                                        <!-- Form Pencarian -->
                                        <form class="d-flex" role="search" method="GET" action="{{route('transaksis.index')}}">
                                            <div class="input-group input-group-sm flex-wrap" style="width: 300px; height: 40px;">
                                              <input type="text" name="search" class="form-control rounded-end-0" placeholder="Masukkan ID atau Nama" style="height: 100%;" value="{{ $request->get('search') }}">
                                              <button class="btn btn-primary text-white  rounded-start-0" type="submit" style="height: 100%;">
                                                <i class="fas fa-search"></i>
                                              </button>
                                            </div>
                                          </form>
                                          

                                        <!-- Tombol Ekspor -->
                                        <button type="button" class="btn bg-gradient-secondary text-white mb-0"
                                            data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                            Ekspor <i class="fas fa-file-csv ms-1"></i>
                                        </button>

                                        <!-- Modal Ekspor -->
                                        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static"
                                            data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">

                                                    <!-- Header Modal -->
                                                    <div class="modal-header border-0">
                                                        <h5 class="modal-title text-dark fw-bold" id="staticBackdropLabel">
                                                            Travel Banyu Bancar
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>

                                                    <!-- Body Modal -->
                                                    <div class="modal-body text-dark">
                                                        <form id="exportForm">
                                                            <div class="mb-3">
                                                                <label for="tglawal"
                                                                    class="form-label text-dua fw-semibold">Tanggal
                                                                    Awal</label>
                                                                <input type="date" class="form-control" id="tglawal"
                                                                    name="tglawal" placeholder="Masukkan Tanggal Awal">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="tglakhir"
                                                                    class="form-label text-dua fw-semibold">Tanggal
                                                                    Akhir</label>
                                                                <input type="date" class="form-control" id="tglakhir"
                                                                    name="tglakhir" placeholder="Masukkan Tanggal Akhir">
                                                            </div>
                                                        </form>
                                                    </div>

                                                    <!-- Footer Modal -->
                                                    <div class="modal-footer border-0">
                                                        <button type="button" class="btn bg-gradient-primary text-white"
                                                            data-bs-dismiss="modal">Tutup</button>
                                                        <a href="#" id="exportBtn" target="_blank"
                                                            class="btn bg-gradient-secondary text-white">Export</a>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                    </div>


                                </div>
                                <div class="card-body px-0 pt-0 pb-2">
                                    <div class="table-responsive p-0">
                                        <table class="table align-items-center mb-0">
                                            <thead>
                                                <tr>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                        No</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                        ID Pesanan</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center" style="width: 10%">
                                                        Nama </th>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center"
                                                        style="width: 7%">Rute</th>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center text-wrap text-break"
                                                        style="width: 12%">Tanggal Keberangkatan</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                        Armada</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                        Driver</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center text-wrap text-break">
                                                        Status Pembayaran</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                        Status</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                        Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                 @php
                                            $no=($pesanans->currentPage() -1) * $pesanans->perPage() +1;
                                        @endphp
                                                @foreach ($pesanans as $pesanan)
                                                    <tr>
                                                        <td class="text-center">
                                                            <h6>{{ $no++}}</h6>
                                                        </td>
                                                        <td class="text-center" style="width: 5%">
                                                            <h6 class=" text-xs font-weight-bold">{{ $pesanan->pesanan_id }}
                                                            </h6>

                                                        </td>
                                                        <td class="text-center" style="width: 10%">
                                                            <span class="mb-0 text-sm">{{ $pesanan->user->name }}</span>
                                                            <p class="text-xs text-secondary mb-0 text-wrap text-break">
                                                                {{ $pesanan->user->email }}</p>
                                                        </td>
                                                        <td style="width: 7%">
                                                            <span
                                                                class="text-xs font-weight-bold">{{ $pesanan->keberangkatan }}
                                                                - {{ $pesanan->tujuan }}</span><br>
                                                        </td>
                                                        <td class="text-center" style="width: 12%">
                                                            <span
                                                                class="text-xs font-weight-bold text-wrap text-break">{{ \Carbon\Carbon::parse($pesanan->waktu_keberangkatan)->translatedFormat('d F Y H:i') }}
                                                                WIB
                                                            </span>
                                                        </td>
                                                        <td class="text-center" style="width: 7%">
                                                            <span
                                                                class="text-secondary text-xs font-weight-bold">{{ optional($pesanan->armada)->nama_armada ?? '-' }}
                                                            </span>
                                                        <td class="text-center" style="width: 7%">
                                                            <span
                                                                class="text-secondary text-xs font-weight-bold">{{ optional($pesanan->driver)->name ?? '-' }}
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span
                                                                class="badge 
                                @if ($pesanan->payment_status == 'pending') bg-primary
                                @elseif($pesanan->payment_status == 'paid') bg-success
                                @elseif($pesanan->payment_status == 'failed') bg-danger @endif">
                                                                {{ ucfirst($pesanan->payment_status) }}
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span
                                                                class="badge 
                                @if ($pesanan->status == 'pending') bg-primary
                                @elseif($pesanan->status == 'processing') bg-warning
                                @elseif($pesanan->status == 'shipped') bg-info
                                @elseif($pesanan->status == 'completed') bg-success
                                @elseif($pesanan->status == 'cancelled') bg-danger @endif">
                                                                {{ ucfirst($pesanan->status) }}
                                                            </span>
                                                        </td>
                                                        <td class="text-center text-sm">
                                                            <div class="d-flex justify-content-center flex-wrap gap-1">
                                                                <a href="{{ route('transaksis.show', $pesanan->pesanan_id) }}"
                                                                    class="btn btn-outline-success btn-lg px-2 py-2">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                                <a href="{{ route('transaksis.edit', $pesanan->pesanan_id) }}"
                                                                    class="btn btn-outline-info btn-lg px-2 py-2">
                                                                    <i class="fas fa-pencil-alt"></i>
                                                                </a>
                                                                <a href="{{ route('invoice', $pesanan->pesanan_id) }}"
                                                                    class="btn btn-outline-primary btn-lg px-2 py-2">
                                                                    <i class="fas fa-print"></i>
                                                                </a>
                                                                <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                                                    action="{{ route('transaksis.destroy', $pesanan->pesanan_id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="btn btn-outline-danger btn-lg px-2 py-2">
                                                                        <i class="fas fa-trash"></i>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <div class="d-flex justify-content-center mt-4">
                                {{$pesanans->links('vendor.pagination.bootstrap-5')}}
                             </div>
                                    </div>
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
    <!--   Core JS Files   -->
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const exportBtn = document.getElementById('exportBtn');

            exportBtn.addEventListener('click', function(e) {
                e.preventDefault(); // cegah link langsung jalan

                const tglAwal = document.getElementById('tglawal').value;
                const tglAkhir = document.getElementById('tglakhir').value;

                if (!tglAwal || !tglAkhir) {
                    alert("Silakan pilih tanggal awal dan tanggal akhir.");
                    return;
                }

                // Buat URL dinamis berdasarkan tanggal
                const url = `/admin/transaksis/export/${tglAwal}/${tglAkhir}`;

                // Buka tab baru dengan URL export
                window.open(url, '_blank');
            });
        });
    </script>
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="../assets/js/soft-ui-dashboard.min.js?v=1.1.0"></script>
@endsection
