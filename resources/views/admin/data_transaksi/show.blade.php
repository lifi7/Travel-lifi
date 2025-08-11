@extends('components._app')

@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <div class="container-fluid py-4">
            <div class="content-wrapper pb-5">
                <div class="container mt-5 mb-5">
                    <div class="card border-0 shadow-sm rounded">
                        <div class="card-body">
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
                                        <input type="text" class="form-control" name="nama_armada"
                                        value="{{ $pesanan->armada->nama_armada ?? '-' }}"
                                        readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-dua font-weight-bold">Nama Driver</label>
                                        <input type="text" class="form-control" name="nama_driver"
                                        value="{{ $pesanan->driver->name ?? '-' }}"
                                        readonly>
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
                                        <input type="text" class="form-control" name="status"
                                        value="{{ $pesanan->status }}"
                                        readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if ($pesanan->pelanggan && $pesanan->pelanggan->isNotEmpty())
                    {{-- TAMPILKAN DATA PENUMPANG TRAVEL --}}
                    <h4 class="mt-4">Detail Penumpang Travel</h4>
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead class="bg-gradient-primary text-white text-center">
                                <tr>
                                    <th class="text-uppercase text-sm font-weight-bold">No</th>
                                    <th class="text-uppercase text-sm font-weight-bold">Nama</th>
                                    <th class="text-uppercase text-sm font-weight-bold">Nomer HP</th>
                                    <th class="text-uppercase text-sm font-weight-bold">Alamat Keberangkatan</th>
                                    <th class="text-uppercase text-sm font-weight-bold">Alamat Tujuan</th>
                                    <th class="text-uppercase text-sm font-weight-bold">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                @foreach ($pesanan->pelanggan as $no => $pelanggan)
                                    <tr>
                                        <td class="text-sm">{{ $no + 1 }}</td>
                                        <td class="text-sm">{{ $pelanggan->name }}</td>
                                        <td class="text-sm">{{ $pelanggan->phone }}</td>
                                        <td class="text-sm">{{ $pelanggan->alamat_keberangkatan }}</td>
                                        <td class="text-sm">{{ $pelanggan->alamat_tujuan }}</td>
                                        <td class="text-sm">{{ $pelanggan->catatan }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @elseif ($pesanan->barang)
                    {{-- TAMPILKAN DATA PENGIRIMAN barang --}}
                    <h4 class="mt-4">Detail Pengiriman barang</h4>
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead class="bg-gradient-info text-white text-center">
                                <tr>
                                    <th class="text-uppercase text-sm font-weight-bold">No</th>
                                    <th class="text-uppercase text-sm font-weight-bold">Nama Pengirim</th>
                                    <th class="text-uppercase text-sm font-weight-bold">No HP</th>
                                    <th class="text-uppercase text-sm font-weight-bold">Alamat Pengirim</th>
                                    <th class="text-uppercase text-sm font-weight-bold">Nama Penerima</th>
                                    <th class="text-uppercase text-sm font-weight-bold">No HP Penerima</th>
                                    <th class="text-uppercase text-sm font-weight-bold">Alamat Penerima</th>
                                    <th class="text-uppercase text-sm font-weight-bold">Ukuran Barang</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                    <tr>
                                        <td class="text-sm">{{  1 }}</td>
                                        <td class="text-sm">{{ $pesanan->barang->nama_pengirim }}</td>
                                        <td class="text-sm">{{ $pesanan->barang->no_pengirim }}</td>
                                        <td class="text-sm">{{ $pesanan->barang->alamat_pengirim }}</td>
                                        <td class="text-sm">{{ $pesanan->barang->nama_penerima }}</td>
                                        <td class="text-sm">{{ $pesanan->barang->no_penerima }}</td>
                                        <td class="text-sm">{{ $pesanan->barang->alamat_penerima }}</td>
                                        <td class="text-sm">{{ $pesanan->barang->ukuran_paket }}</td>
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                    
                @else
                    <p class="text-center mt-4">Tidak ada data penumpang atau paket untuk pesanan ini.</p>
                @endif
                </div>
            </div>
        </div>
    </main>
@endsection
