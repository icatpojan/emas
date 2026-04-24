@extends('layouts.app')

@section('style')
<style>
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
        font-size: 0.75rem;
        letter-spacing: 1px;
        padding: 1rem !important;
        border: none;
    }
    .table-gold td {
        padding: 1rem !important;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        font-size: 0.85rem;
    }
    .badge-absensi {
        padding: 6px 15px;
        border-radius: 20px;
        font-weight: 800;
        font-size: 0.7rem;
        text-transform: uppercase;
    }
    .badge-ready { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
    .badge-notready { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

    .header-section {
        border-left: 5px solid var(--gold-primary);
        padding-left: 1rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid pb-5 mt-5 pt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="header-section">
            <h2 class="fw-bold mb-1" style="color: var(--dark-bg)">Absensi <span style="color:var(--gold-primary)">Emas Harian</span></h2>
            <p class="text-muted mb-0">Pemantauan ketersediaan fisik barang berdasarkan absensi harian.</p>
        </div>
        <div>
            <a href="{{ route('mutasi') }}" class="btn btn-dark btn-sm rounded-pill px-4">
                <i class="fa fa-arrow-left me-2"></i> Kembali ke Inventory
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Ready Section -->
        <div class="col-lg-6">
            <div class="absen-card shadow-lg h-100">
                <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-success"><i class="fa fa-check-circle me-2"></i>Sudah Diabsen</h5>
                    <span class="badge badge-absensi badge-ready">{{ $Ready->total() }} BARANG</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-gold mb-0">
                        <thead>
                            <tr>
                                <th width="60">ID</th>
                                <th>Informasi Barang</th>
                                <th>Spek</th>
                                <th>Barcode</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Ready as $value)
                            <tr>
                                <td class="fw-bold text-muted small">#{{ $value->id }}</td>
                                <td>
                                    <div class="fw-bold text-dark small">{{ $value->name }}</div>
                                    <div class="small text-muted">{{ $value->type->name ?? '-' }}</div>
                                </td>
                                <td>
                                    <div class="small"><span class="fw-bold">B:</span> {{ $value->berat ?? '0' }}g</div>
                                    <div class="small"><span class="fw-bold">K:</span> {{ $value->karat ?? '-' }}</div>
                                </td>
                                <td>
                                    <code>{{ $value->code ?? '-' }}</code>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-0 p-4">
                    {{ $Ready->links() }}
                </div>
            </div>
        </div>

        <!-- Not Ready Section -->
        <div class="col-lg-6">
            <div class="absen-card shadow-lg h-100">
                <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-danger"><i class="fa fa-times-circle me-2"></i>Belum Diabsen</h5>
                    <span class="badge badge-absensi badge-notready">{{ $NotReady->total() }} BARANG</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-gold mb-0">
                        <thead>
                            <tr>
                                <th width="60">ID</th>
                                <th>Informasi Barang</th>
                                <th>Spek</th>
                                <th>Barcode</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($NotReady as $value)
                            <tr>
                                <td class="fw-bold text-muted small">#{{ $value->id }}</td>
                                <td>
                                    <div class="fw-bold text-dark small">{{ $value->name }}</div>
                                    <div class="small text-muted">{{ $value->type->name ?? '-' }}</div>
                                </td>
                                <td>
                                    <div class="small"><span class="fw-bold">B:</span> {{ $value->berat ?? '0' }}g</div>
                                    <div class="small"><span class="fw-bold">K:</span> {{ $value->karat ?? '-' }}</div>
                                </td>
                                <td>
                                    <code>{{ $value->code ?? '-' }}</code>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-0 p-4">
                    {{ $NotReady->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
