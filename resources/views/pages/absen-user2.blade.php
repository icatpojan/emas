
@extends('layouts.app')

@section('style')
<style>
    .search-card {
        border: none;
        border-radius: 15px;
        background: #fff;
        border-bottom: 3px solid var(--gold-primary);
    }
    .absen-card {
        border: none;
        border-radius: 20px;
        background: #fff;
        overflow: hidden;
    }
    .table-gold thead {
        background: var(--dark-bg);
        color: var(--gold-primary);
    }
    .table-gold th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        padding: 1rem !important;
        border: none;
    }
    .table-gold td {
        padding: 1rem !important;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    .btn-gold-sm {
        background: var(--gold-gradient);
        border: none;
        color: #fff !important;
        font-weight: 600;
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }
</style>
@endsection

@section('content')
    <div class="container-fluid pb-5 mt-5 pt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1" style="color: var(--dark-bg)">Log <span style="color:var(--gold-primary)">Kehadiran</span></h2>
                <p class="text-muted mb-0">Hasil pencarian riwayat absensi harian petugas.</p>
            </div>
            <a href="{{ route('absen') }}" class="btn btn-dark btn-sm rounded-pill px-4">
                <i class="fa fa-arrow-left me-2"></i> Kembali
            </a>
        </div>

        <div class="row g-4">
            <div class="col-md-12">
                <!-- Search Card -->
                <div class="card search-card shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-3"><i class="fa fa-search text-warning me-2"></i> Filter Kehadiran</h5>
                    <form action="{{ route('absen.search') }}" method="post">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="small fw-bold text-muted mb-1">DARI TANGGAL</label>
                                <input type="date" name="awal" value="{{ request('awal') }}" class="form-control border-0 bg-light rounded-3">
                            </div>
                            <div class="col-md-5">
                                <label class="small fw-bold text-muted mb-1">SAMPAI TANGGAL</label>
                                <input type="date" name="akhir" value="{{ request('akhir') }}" class="form-control border-0 bg-light rounded-3">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-dark w-100 rounded-3 fw-bold" type="submit" style="height: 38px;">CARI</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Stats Summary -->
                <div class="card absen-card shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-3">
                        <h6 class="fw-bold mb-0" style="color: var(--dark-bg)"><i class="fa fa-chart-pie text-warning me-2"></i> Ringkasan Kehadiran</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-gold mb-0">
                            <thead>
                                <tr>
                                    <th>Nama Petugas</th>
                                    <th class="text-center">Total Kehadiran (Periode Ini)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($Absen2 as $key => $absen)
                                    <tr>
                                        <td class="fw-bold text-dark">{{ $key ?? 'User' }}</td>
                                        <td class="text-center"><span class="badge bg-soft-success text-success px-3 py-2 rounded-pill fw-bold">{{ $absen->count() }} Kali</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Detailed Table Card -->
                <div class="card absen-card shadow-lg">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="fw-bold mb-0" style="color: var(--dark-bg)"><i class="fa fa-history text-warning me-2"></i> Detail Log Filter</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-gold mb-0">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Tanggal</th>
                                    <th>Masuk</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($Absen as $absen)
                                    <tr>
                                        <td class="fw-bold text-dark">{{ $absen->user->username ?? 'User' }}</td>
                                        <td class="text-muted">{{ \Carbon\Carbon::parse($absen->tanggal)->format('d M Y') }}</td>
                                        <td class="font-monospace fw-semibold">{{ $absen->jam_masuk ?? '--:--' }}</td>
                                        <td class="text-center">
                                            @if ($absen->lat)
                                                <a href="{{ route('absen.location', $absen->id) }}"
                                                    class="btn btn-gold-sm shadow-sm"><i class="fa fa-map-marker-alt"></i></a>
                                            @else
                                                <i class="fa fa-times-circle text-muted" title="Tidak ada lokasi"></i>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
