@extends('layouts.app')

@section('style')
<style>
    .config-card {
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
        padding: 1.25rem !important;
        border: none;
    }
    .table-gold td {
        padding: 1.25rem !important;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }
    .btn-gold-sm {
        background: var(--gold-gradient);
        border: none;
        color: #fff !important;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 12px;
        font-size: 0.75rem;
        transition: all 0.3s ease;
    }
    .btn-gold-sm:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
    }
    .config-header {
        background: linear-gradient(135deg, var(--dark-bg) 0%, #1e293b 100%);
        color: #fff;
        padding: 3rem 2rem;
        border-radius: 24px;
        border-bottom: 4px solid var(--gold-primary);
        margin-bottom: 2.5rem;
    }
    .section-title {
        border-left: 5px solid var(--gold-primary);
        padding-left: 1rem;
        margin-bottom: 1.5rem;
        color: var(--dark-bg);
        font-weight: 700;
    }
</style>
@endsection

@section('content')
<div class="container-fluid pb-5 mt-5 pt-5">
    <div class="config-header shadow-lg mb-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-2">Konfigurasi <span style="color:var(--gold-primary)">Sistem</span></h1>
                <p class="lead opacity-75 mb-0">Kelola tipe perhiasan dan daftar harga emas secara terpusat.</p>
            </div>
            <div class="col-md-4 text-end d-none d-md-block">
                <i class="fa fa-cogs fa-4x opacity-25" style="color:var(--gold-primary)"></i>
            </div>
        </div>
    </div>

    <div class="row g-5">
        <!-- Type Management -->
        <div class="col-lg-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="section-title mb-0">Tipe Perhiasan</h4>
                <button class="btn btn-gold-sm" data-bs-toggle="modal" data-bs-target="#addTypeModal">
                    <i class="fa fa-plus me-1"></i> Tambah Tipe
                </button>
            </div>
            <div class="config-card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-gold mb-0">
                        <thead>
                            <tr>
                                <th width="80">No</th>
                                <th>Nama Tipe</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Type as $value)
                            <tr>
                                <td class="fw-bold text-muted">{{ $loop->iteration }}</td>
                                <td class="fw-semibold text-dark">{{ $value->name }}</td>
                                <td class="text-end">
                                    <button class="btn btn-light btn-sm rounded-3 shadow-sm border" data-bs-toggle="modal" data-bs-target="#editTypeModal-{{ $value->id }}">
                                        <i class="fa fa-edit text-warning"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pattern/Price Management -->
        <div class="col-lg-7">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="section-title mb-0">Daftar Harga Emas</h4>
                <button class="btn btn-gold-sm" data-bs-toggle="modal" data-bs-target="#addPatternModal">
                    <i class="fa fa-plus me-1"></i> Tambah Harga
                </button>
            </div>
            <div class="config-card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-gold mb-0">
                        <thead>
                            <tr>
                                <th>Deskripsi</th>
                                <th>Kadar</th>
                                <th>Harga Dasar</th>
                                <th>Jual (/gr)</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Pattern as $value)
                            <tr>
                                <td class="fw-bold text-dark">{{ $value->name }}</td>
                                <td><span class="badge bg-light text-dark border px-3 py-2 rounded-pill">{{ $value->kadar }}</span></td>
                                <td class="font-monospace">Rp{{ number_format($value->price) }}</td>
                                <td class="fw-bold text-success font-monospace">Rp{{ number_format(($value->price * $value->percent) / 100) }}</td>
                                <td class="text-end">
                                    <button class="btn btn-light btn-sm rounded-3 shadow-sm border" data-bs-toggle="modal" data-bs-target="#editPatternModal-{{ $value->id }}">
                                        <i class="fa fa-edit text-warning"></i>
                                    </button>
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

<!-- Modals for Type and Pattern will be integrated here -->
@include('pages.modals.config-modals')

@endsection
