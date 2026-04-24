@extends('layouts.app')

@section('style')
<style>
    .stat-card {
        border: none;
        border-radius: 20px;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        overflow: hidden;
        background: #fff;
    }
    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
    }
    .stat-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        background: var(--gold-primary);
        color: #fff;
        margin-bottom: 1.25rem;
    }
    @media (max-width: 767px) {
        .stat-card { padding: 1.5rem !important; }
        .stat-icon { 
            width: 48px; 
            height: 48px; 
            font-size: 1.25rem; 
            margin-bottom: 1rem;
            border-radius: 12px;
        }
        .stat-card h2 { font-size: 1.5rem !important; }
        .stat-card h6 { font-size: 0.7rem !important; }
    }
    .welcome-banner {
        background: var(--dark-bg);
        background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(15, 23, 42, 0.7) 100%), url('https://images.unsplash.com/photo-1610312278520-bcc893a3ff1d?auto=format&fit=crop&q=80&w=1000');
        background-size: cover;
        background-position: center;
        border-radius: 24px;
        padding: 4rem 3rem;
        color: #fff;
        margin-bottom: 2.5rem;
        border-bottom: 5px solid var(--gold-primary);
        position: relative;
        overflow: hidden;
    }
    .welcome-banner::after {
        content: "";
        position: absolute;
        top: -10%;
        right: -5%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(212, 175, 55, 0.2) 0%, transparent 70%);
        border-radius: 50%;
    }
    .btn-gold {
        background: var(--gold-gradient);
        border: none;
        color: #fff !important;
        font-weight: 700;
        padding: 14px 35px;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        transition: all 0.3s ease;
        box-shadow: 0 10px 15px -3px rgba(212, 175, 55, 0.3);
        text-decoration: none;
        display: inline-block;
        font-size: 0.9rem;
    }
    .btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 20px 25px -5px rgba(212, 175, 55, 0.4);
    }
    .tracking-wider { letter-spacing: 0.05em; }
</style>
@endsection

@section('content')
    <div class="container-fluid pb-5 mt-5 pt-5">
        <!-- Welcome Section -->
        <div class="welcome-banner shadow-lg animate-fade-in">
            <div class="row align-items-center position-relative" style="z-index: 2;">
                <div class="col-md-8 text-start">
                    <h1 class="display-4 fw-bold mb-3">Selamat Datang, <span style="color:var(--gold-primary)">{{ Auth::user()->name ?? Auth::user()->username }}</span>!</h1>
                    <!-- <p class="lead mb-4" style="color: #cbd5e1; max-width: 600px;">Portal manajemen eksklusif untuk koleksi emas dan transaksi bernilai Anda. Pantau pertumbuhan aset secara real-time.</p> -->
                    <button type="button" class="btn btn-gold" data-bs-toggle="modal"
                        data-bs-target="#exampleModalAbsen" onclick="getLocation()">
                        <i class="fa fa-fingerprint me-2"></i> Konfirmasi Kehadiran
                    </button>
                </div>
                <div class="col-md-4 d-none d-md-block text-end">
                    <div class="gold-orb    ">
                        <i class="fa fa-gem fa-5x text-white-50 anim-glow"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Grid -->
        <div class="row g-3 g-md-4 px-2 mb-5">
            <div class="col-6 col-md-3">
                <div class="card stat-card shadow-sm p-4 h-100 border-start border-4 border-warning">
                    <div class="stat-icon shadow-sm">
                        <i class="fa fa-users"></i>
                    </div>
                    <h6 class="text-muted fw-bold text-uppercase small tracking-wider mb-2">Total Pengguna</h6>
                    <h2 class="display-6 fw-bold mb-0">{{ $User }}</h2>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card shadow-sm p-4 h-100 border-start border-4 border-dark">
                    <div class="stat-icon shadow-sm" style="background: var(--dark-bg); color: var(--gold-primary)">
                        <i class="fa fa-box"></i>
                    </div>
                    <h6 class="text-muted fw-bold text-uppercase small tracking-wider mb-2">Inventaris Item</h6>
                    <h2 class="display-6 fw-bold mb-0">{{ $CategoryCount }} <span class="fs-4 fw-normal text-muted">Emas</span></h2>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card shadow-sm p-4 h-100 border-start border-4 border-gold" style="border-inline-start-color: #d4af37 !important;">
                    <div class="stat-icon shadow-sm" style="background: #d4af37; color: #fff">
                        <i class="fa fa-balance-scale"></i>
                    </div>
                    <h6 class="text-muted fw-bold text-uppercase small tracking-wider mb-2">Total Stok Emas</h6>
                    <h2 class="display-6 fw-bold mb-0">{{ number_format($totalWeight, 2, ',', '.') }} <span class="fs-4 fw-normal text-muted">gr</span></h2>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card shadow-sm p-4 h-100 border-start border-4 border-primary">
                    <div class="stat-icon shadow-sm" style="background: var(--gold-gradient)">
                        <i class="fa fa-chart-line"></i>
                    </div>
                    <h6 class="text-muted fw-bold text-uppercase small tracking-wider mb-2">Hari Ini</h6>
                    <h2 class="display-6 fw-bold mb-0">{{ $Mutasi }} <span class="fs-4 fw-normal text-muted">Trx</span></h2>
                </div>
            </div>
        </div>

        <!-- Performance Chart -->
        <div class="row px-2">
            <div class="col-12">
                <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-1" style="color: #0f172a;"><i class="fa fa-chart-area text-warning me-2"></i> Aktivitas Performa</h5>
                            <p class="text-muted small mb-0">Visualisasi data penjualan dan pembelian 6 bulan terakhir.</p>
                        </div>
                    </div>
                    <div class="card-body p-4 bg-light">
                        <div id="performanceChart" style="min-height: 350px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Modal -->
    <div class="modal fade" id="exampleModalAbsen" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-header border-0 bg-light p-4" style="border-radius: 20px 20px 0 0;">
                    <h5 class="modal-title fw-bold"><i class="fa fa-map-marker-alt text-warning me-2"></i> Verifikasi Lokasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-5 text-center">
                    <form action="{{ route('absen.check-in') }}" method="post">
                        @csrf
                        <input type="hidden" id="lat" name="lat" value="">
                        <input type="hidden" id="lng" name="lng" value="">
                        <div class="mb-4">
                            <i class="fa fa-street-view fa-4x text-muted opacity-50 mb-3"></i>
                            <p class="text-muted">Pastikan GPS Anda aktif untuk mencatat kehadiran dengan akurat.</p>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 shadow">Konfirmasi Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var options = {
                series: [{
                    name: 'Penjualan',
                    data: {!! json_encode($chartData['sales']) !!}
                }, {
                    name: 'Pembelian',
                    data: {!! json_encode($chartData['purchases']) !!}
                }],
                chart: {
                    type: 'area',
                    height: 350,
                    toolbar: { show: false },
                    zoom: { enabled: false }
                },
                colors: ['#10b981', '#ef4444'],
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 3 },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.45,
                        opacityTo: 0.05,
                        stops: [20, 100, 100, 100]
                    }
                },
                xaxis: {
                    categories: {!! json_encode($chartData['labels']) !!},
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: {
                        formatter: function(val) {
                            return val.toLocaleString();
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return "Rp " + val.toLocaleString();
                        }
                    }
                },
                grid: { borderColor: '#f1f5f9' },
                legend: { position: 'top', horizontalAlign: 'right' }
            };

            var chart = new ApexCharts(document.querySelector("#performanceChart"), options);
            chart.render();
        });

        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        document.getElementById("lat").value = position.coords.latitude;
                        document.getElementById("lng").value = position.coords.longitude;
                    },
                    (error) => {
                        console.error("Error getting location: ", error);
                    }
                );
            }
        }
    </script>
@endsection
