@extends('layouts.app')

@section('style')
<style>
    :root {
        --premium-success: #10b981;
        --premium-danger: #ef4444;
        --premium-primary: #3b82f6;
        --premium-warning: #f59e0b;
        --soft-bg: #f8fafc;
    }

    .report-card {
        border: none;
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }

    .report-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    .card-accent-green { border-top: 5px solid var(--premium-success); }
    .card-accent-red { border-top: 5px solid var(--premium-danger); }
    .card-accent-blue { border-top: 5px solid var(--premium-primary); }
    .card-accent-gold { border-top: 5px solid var(--gold-primary); }

    .table-gold {
        margin-bottom: 0;
    }

    .table-gold thead th {
        background: #1e293b;
        color: var(--gold-primary);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.65rem;
        letter-spacing: 1.5px;
        padding: 1.2rem 1rem !important;
        border: none;
    }

    .table-gold tbody td {
        padding: 1.2rem 1rem !important;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.85rem;
        color: #475569;
    }

    .table-gold tbody tr:last-child td {
        border-bottom: none;
    }

    .val-text {
        font-weight: 800;
        font-family: 'JetBrains Mono', 'Courier New', monospace;
    }

    .card-header-premium {
        background: #fff;
        border: none;
        padding: 1.5rem 1.5rem 1rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .icon-box {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .bg-light-success { background: rgba(16, 185, 129, 0.1); color: var(--premium-success); }
    .bg-light-danger { background: rgba(239, 68, 68, 0.1); color: var(--premium-danger); }
    .bg-light-primary { background: rgba(59, 130, 246, 0.1); color: var(--premium-primary); }
    .bg-light-gold { background: rgba(212, 175, 55, 0.1); color: var(--gold-primary); }

    .search-section {
        background: #fff;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }

    .header-title-section {
        border-left: 6px solid var(--gold-primary);
        padding-left: 1.25rem;
        margin-bottom: 2.5rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid pb-5 mt-5 pt-5 px-lg-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div class="header-title-section">
            <h1 class="fw-bold mb-1" style="color: #0f172a; font-size: 1.8rem;">Performance <span style="color:var(--gold-primary)">Analysis</span></h1>
            <p class="text-muted mb-0 fw-semibold" style="font-size: 0.95rem;">Laporan rekapitulasi inventory dan transaksi terkonsolidasi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('report.day') }}" class="btn btn-dark rounded-pill px-4 py-2 fw-bold shadow-sm" style="font-size: 0.85rem;">
                <i class="fa fa-calendar-alt me-2 text-warning"></i> DAILY VIEW
            </a>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="search-section mb-5">
        <form action="{{ route('report.search') }}" method="post">
            @csrf
            <div class="row g-4 align-items-end">
                <div class="col-md-5">
                    <label class="small fw-bold text-muted mb-2 text-uppercase letter-spacing-1">Mulai Dari</label>
                    <div class="input-group">
                        <span class="input-group-text border-0 bg-light rounded-start-3"><i class="fa fa-calendar text-muted"></i></span>
                        <input type="date" name="awal" class="form-control border-0 bg-light rounded-end-3 py-2">
                    </div>
                </div>
                <div class="col-md-5">
                    <label class="small fw-bold text-muted mb-2 text-uppercase letter-spacing-1">Hingga Tanggal</label>
                    <div class="input-group">
                        <span class="input-group-text border-0 bg-light rounded-start-3"><i class="fa fa-calendar-check text-muted"></i></span>
                        <input type="date" name="akhir" class="form-control border-0 bg-light rounded-end-3 py-2">
                    </div>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-gold w-100 rounded-3 fw-bold py-2 shadow" type="submit">
                        <i class="fa fa-search me-1"></i> ANALISIS
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="row g-4">
        <!-- Monthly Sales -->
        <div class="col-xl-3 col-md-6">
            <div class="report-card card-accent-green">
                <div class="card-header-premium">
                    <div class="icon-box bg-light-success"><i class="fa fa-chart-line"></i></div>
                    <h6 class="fw-bold mb-0" style="color:#334155">Penjualan</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-gold">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th class="text-end">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Order as $key => $value)
                            <tr>
                                <td class="fw-bold" style="color:#1e293b">{{ $key }}</td>
                                <td class="text-end val-text" style="color:var(--premium-success)">{{ number_format($value->sum('total')) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Monthly Buys -->
        <div class="col-xl-3 col-md-6">
            <div class="report-card card-accent-red">
                <div class="card-header-premium">
                    <div class="icon-box bg-light-danger"><i class="fa fa-shopping-bag"></i></div>
                    <h6 class="fw-bold mb-0" style="color:#334155">Pembelian</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-gold">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th class="text-end">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Order2 as $key => $value)
                            <tr>
                                <td class="fw-bold" style="color:#1e293b">{{ $key }}</td>
                                <td class="text-end val-text" style="color:var(--premium-danger)">{{ number_format($value->sum('total')) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Inventory Stocks -->
        <div class="col-xl-3 col-md-6">
            <div class="report-card card-accent-blue">
                <div class="card-header-premium">
                    <div class="icon-box bg-light-primary"><i class="fa fa-warehouse"></i></div>
                    <h6 class="fw-bold mb-0" style="color:#334155">Stok Aktif</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-gold">
                        <thead>
                            <tr>
                                <th>Jenis Unit</th>
                                <th class="text-center">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Sisa as $key => $value)
                            <tr>
                                <td class="fw-bold" style="color:#1e293b">{{ $value->first()->type ? $value->first()->type->name : 'N/A' }}</td>
                                <td class="text-center"><span class="badge bg-light-primary text-primary px-3 py-2 rounded-pill fw-bold">{{ $value->count() }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-3 py-2 bg-light border-top border-bottom">
                    <h6 class="fw-bold mb-0 small text-uppercase text-muted" style="letter-spacing: 1px;">Rekap Per Karat</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-gold">
                        <thead>
                            <tr>
                                <th>Karat</th>
                                <th class="text-center">Berat</th>
                                <th class="text-end">Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($KaratSisa as $k_item)
                            <tr>
                                <td class="fw-bold" style="color:#1e293b">{{ $k_item->karat }}</td>
                                <td class="text-center"><span class="fw-bold">{{ number_format($k_item->total_berat, 2) }} g</span></td>
                                <td class="text-end"><span class="badge bg-light-primary text-primary px-2 py-1 rounded-pill fw-bold">{{ $k_item->qty }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sold Items -->
        <div class="col-xl-3 col-md-6">
            <div class="report-card card-accent-gold">
                <div class="card-header-premium">
                    <div class="icon-box bg-light-gold"><i class="fa fa-shopping-cart"></i></div>
                    <h6 class="fw-bold mb-0" style="color:#334155">Item Terjual</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-gold">
                        <thead>
                            <tr>
                                <th>Jenis Unit</th>
                                <th class="text-center">Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Terjual as $key => $value)
                            <tr>
                                <td class="fw-bold" style="color:#1e293b">{{ $value->first()->type ? $value->first()->type->name : 'N/A' }}</td>
                                <td class="text-center"><span class="badge bg-light-gold text-warning px-3 py-2 rounded-pill fw-bold">{{ $value->count() }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-3 py-2 bg-light border-top border-bottom">
                    <h6 class="fw-bold mb-0 small text-uppercase text-muted" style="letter-spacing: 1px;">Rekap Per Karat</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-gold">
                        <thead>
                            <tr>
                                <th>Karat</th>
                                <th class="text-center">Berat</th>
                                <th class="text-end">Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($KaratTerjual as $k_item)
                            <tr>
                                <td class="fw-bold" style="color:#1e293b">{{ $k_item->karat }}</td>
                                <td class="text-center"><span class="fw-bold">{{ number_format($k_item->total_berat, 2) }} g</span></td>
                                <td class="text-end"><span class="badge bg-light-gold text-warning px-2 py-1 rounded-pill fw-bold">{{ $k_item->qty }}</span></td>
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
