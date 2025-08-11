@extends('components._app')
@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <!-- Navbar -->
        <x-navbar title="Dashboard" />
        <!-- End Navbar -->
        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card">
                        <span class="mask border-radius-lg" style="background-color: #106694; opacity: 100;"></span>
                        <div class="card-body p-3 position-relative">
                            <div class="row">
                                <div class="col-8 text-start">
                                    <div class="icon icon-shape bg-white shadow text-center border-radius-2xl">
                                        <i class="fa fa-user text-dark text-gradient text-lg opacity-10"
                                            aria-hidden="true"></i>
                                    </div>
                                    <h5 class="text-white font-weight-bolder mb-0 mt-3">
                                        {{ \App\Models\User::where('role', 'user')->count() }}
                                    </h5>
                                    <span class="text-white text-sm">Pengguna</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card">
                        <span class="mask border-radius-lg" style="background-color: #106694 ; opacity: 100;"></span>
                        <div class="card-body p-3 position-relative">
                            <div class="row">
                                <div class="col-8 text-start">
                                    <div class="icon icon-shape bg-white shadow text-center border-radius-2xl">
                                        <i class="fa fa-shopping-cart text-dark text-gradient text-lg opacity-10"
                                            aria-hidden="true"></i>
                                    </div>
                                    <h5 class="text-white font-weight-bolder mb-0 mt-3">
                                        {{ \App\Models\Pesanan::count() }}
                                    </h5>
                                    <span class="text-white text-sm">Total Pesanan</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card">
                        <span class="mask border-radius-lg" style="background-color: #106694 ; opacity: 100;"></span>
                        <div class="card-body p-3 position-relative">
                            <div class="row">
                                <div class="col-8 text-start">
                                    <div class="icon icon-shape bg-white shadow text-center border-radius-2xl">
                                        <i class="fa fa-bus text-dark text-gradient text-lg opacity-10"
                                            aria-hidden="true"></i>
                                    </div>
                                    <h5 class="text-white font-weight-bolder mb-0 mt-3">
                                        {{ \App\Models\Pelanggan::count() }}
                                    </h5>
                                    <span class="text-white text-sm">Total Pesanan Travel</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card">
                        <span class="mask border-radius-lg" style="background-color: #106694 ; opacity: 100;"></span>
                        <div class="card-body p-3 position-relative">
                            <div class="row">
                                <div class="col-8 text-start">
                                    <div class="icon icon-shape bg-white shadow text-center border-radius-2xl">
                                        <i class="fa fa-cube text-dark text-gradient text-lg opacity-10"
                                            aria-hidden="true"></i>
                                    </div>
                                    <h5 class="text-white font-weight-bolder mb-0 mt-3">
                                        {{ \App\Models\Barang::count() }}
                                    </h5>
                                    <span class="text-white text-sm">Pesanan Paket</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <!-- Ganti chart kiri dengan kartu Active Users berwarna hitam -->
                <div class="col-lg-6 col-12 mt-4 mt-lg-0">
                    <div class="card shadow h-100">
                        <div class="card-header pb-0 p-3">
                            <h6 class="mb-0">Kota Tujuan</h6>
                        </div>
                        <div class="card-body pb-0 p-3">
                            <ul class="list-group">
                                @foreach ($hasil as $kota)
                                    <li class="list-group-item border-0 d-flex align-items-center px-0 mb-2">
                                        <div class="w-100">
                                            <div class="d-flex mb-2">
                                                <span
                                                    class="me-2 text-sm font-weight-bold text-dark">{{ $kota['tujuan'] }}</span>
                                                <span class="ms-auto text-sm font-weight-bold">{{ $kota['persen'] }}%</span>
                                            </div>
                                            <div class="progress progress-md">
                                                <div class="progress-bar"
                                                    style="background-color: #C1E4F4; width:{{ $kota['persen'] }}%"
                                                    role="progressbar" aria-valuenow="{{ $kota['persen'] }}"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Chart sebelah kanan tetap -->
                <div class="col-lg-6">
                    <div class="card z-index-2">
                        <div class="card-header pb-0">
                            <h6>Pendapatan Travel dan Paket</h6>
                        </div>
                        <div class="card-body p-3">
                            <div class="chart">
                                <canvas id="chart-pendapatan" class="chart-canvas" height="170"></canvas>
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
    <script src="../assets/js/plugins/chartjs.min.js"></script>

    <script>
        var ctx = document.getElementById("chart-pendapatan").getContext("2d");

        var gradientTravel = ctx.createLinearGradient(0, 230, 0, 50);
        gradientTravel.addColorStop(1, 'rgba(203,12,159,0.2)');
        gradientTravel.addColorStop(0.2, 'rgba(72,72,176,0.0)');
        gradientTravel.addColorStop(0, 'rgba(203,12,159,0)');

        var gradientPaket = ctx.createLinearGradient(0, 230, 0, 50);
        gradientPaket.addColorStop(1, 'rgba(20,23,39,0.2)');
        gradientPaket.addColorStop(0.2, 'rgba(72,72,176,0.0)');
        gradientPaket.addColorStop(0, 'rgba(20,23,39,0)');

        var pendapatanChart = new Chart(ctx, {
            type: "line",
            data: {
                labels: {!! json_encode($bulanLabels) !!},
                datasets: [{
                        label: "Pendapatan Travel",
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 0,
                        borderColor: "#cb0c9f",
                        backgroundColor: gradientTravel,
                        fill: true,
                        data: {!! json_encode($travelChartData) !!},
                    },
                    {
                        label: "Pendapatan Paket",
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 0,
                        borderColor: "#3A416F",
                        backgroundColor: gradientPaket,
                        fill: true,
                        data: {!! json_encode($paketChartData) !!},
                    }
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                scales: {
                    y: {
                        grid: {
                            drawBorder: false,
                            color: 'rgba(200, 200, 200, 0.1)',
                        },
                        ticks: {
                            color: '#b2b9bf',
                            padding: 10,
                            font: {
                                size: 11,
                                family: "Inter",
                                style: 'normal',
                                lineHeight: 2
                            },
                            callback: function(value) {
                                return 'Rp' + value.toLocaleString(); // Format Rupiah
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                        },
                        ticks: {
                            color: '#b2b9bf',
                            padding: 20,
                            font: {
                                size: 11,
                                family: "Inter",
                                style: 'normal',
                                lineHeight: 2
                            }
                        }
                    }
                },
            },
        });
    </script>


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
    <script async defer src="https://buttons.github.io/buttons.js">
        < /> <!--Control Center
        for Soft Dashboard: parallax effects, scripts
        for the example pages etc-- >
        <
        script src = "../assets/js/soft-ui-dashboard.min.js?v=1.1.0" >
    </script>
@endsection
