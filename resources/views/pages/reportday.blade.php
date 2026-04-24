@extends('layouts.app')

@section('style')
<style>
    .report-card {
        border: none;
        border-radius: 20px;
        background: #fff;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .table-gold thead {
        background: var(--dark-bg);
        color: var(--gold-primary);
    }
    .table-gold th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1px;
        padding: 0.8rem !important;
        border: none;
    }
    .table-gold td {
        padding: 0.8rem !important;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.8rem;
    }
    .header-info {
        border-left: 5px solid var(--gold-primary);
        padding-left: 1rem;
    }
    .badge-status {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
    }
    .bg-soft-success { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
    .bg-soft-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .bg-soft-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }

    /* Premium Header Styles */
    .card-header-premium { background: white; padding: 1.25rem 1.5rem; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; gap: 1rem; }
    .icon-box { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
    .bg-light-success { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .bg-light-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .bg-light-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .bg-light-primary { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
</style>
@endsection

@section('content')
<div class="container-fluid pb-5 mt-5 pt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="header-info">
            <h2 class="fw-bold mb-1" style="color: var(--dark-bg)">Laporan <span style="color:var(--gold-primary)">Harian</span></h2>
            <p class="text-muted mb-0">Rincian aktivitas transaksi dan mutasi barang hari ini: {{ date('d M Y') }}</p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn btn-outline-dark btn-sm rounded-pill px-4">
                <i class="fa fa-arrow-left me-2"></i> Kembali ke Rekap
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Main Activity Column -->
        <div class="col-lg-8">
            <!-- Penjualan (Order) -->
            <div class="report-card shadow-lg">
                <div class="card-header-premium justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box bg-light-success"><i class="fa fa-receipt"></i></div>
                        <h6 class="fw-bold mb-0" style="color:#334155">Transaksi Penjualan</h6>
                    </div>
                    <span class="badge bg-soft-success rounded-pill px-3">{{ $Order->count() }} Invoice</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-gold mb-0">
                        <thead>
                            <tr>
                                <th width="50">NO</th>
                                <th>ID</th>
                                <th class="text-end">TOTAL</th>
                                <th>CUSTOMER</th>
                                <th>METODE</th>
                                <th class="text-center">DETAIL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Order as $value)
                            <tr>
                                <td class="text-muted">{{ $loop->iteration }}</td>
                                <td class="fw-bold">#{{ $value->id }}</td>
                                <td class="text-end font-monospace fw-bold">{{ number_format($value->total) }}</td>
                                <td class="text-dark">{{ $value->name_user ?? '-' }}</td>
                                <td><span class="badge bg-light text-dark small">{{ $value->method_payment ?? '-' }}</span></td>
                                <td class="text-center">
                                    <button class="btn btn-dark btn-sm rounded-circle shadow-sm" style="width: 32px; height: 32px; padding:0" data-bs-toggle="modal" data-bs-target="#OrderDetail-{{ $value->id }}">
                                        <i class="fa fa-eye text-warning" style="font-size: 0.8rem"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- Detail Modal -->
                            <div class="modal fade" id="OrderDetail-{{ $value->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 20px">
                                        <div class="modal-header bg-dark text-white border-0 py-3">
                                            <h6 class="modal-title fw-bold"><i class="fa fa-info-circle text-warning me-2"></i>Order #{{ $value->id }}</h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-0">
                                            <table class="table table-gold mb-0">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th>Item Name</th>
                                                        <th class="text-end">Price</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($value->detail as $value2)
                                                    <tr>
                                                        <td class="small">{{ $value2->name }}</td>
                                                        <td class="text-end font-monospace small">{{ number_format($value2->price) }}</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr class="bg-soft-warning">
                                                        <td class="fw-bold">Total Transaksi</td>
                                                        <td class="text-end fw-bold font-monospace">Rp. {{ number_format($value->total) }}</td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <!-- Daftar In -->
                    <div class="report-card shadow-lg">
                        <div class="card-header-premium">
                            <div class="icon-box bg-light-primary"><i class="fa fa-arrow-right"></i></div>
                            <h6 class="fw-bold mb-0" style="color:#334155">Barang Masuk (In)</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-gold mb-0">
                                <thead>
                                    <tr>
                                        <th>BAKI/JENIS</th>
                                        <th>SPEK</th>
                                        <th>BARCODE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($In as $value)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark small">{{ $value->name }}</div>
                                            <div class="small text-muted">{{ $value->type->name ?? '-' }}</div>
                                        </td>
                                        <td>
                                            <div class="small">Karat: {{ $value->karat ?? '-' }}</div>
                                            <div class="small">B: {{ $value->berat ?? '0' }}g</div>
                                        </td>
                                        <td><code class="text-primary small">{{ $value->code ?? '-' }}</code></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- Daftar Out -->
                    <div class="report-card shadow-lg">
                        <div class="card-header-premium">
                            <div class="icon-box bg-light-danger"><i class="fa fa-arrow-left"></i></div>
                            <h6 class="fw-bold mb-0" style="color:#334155">Barang Keluar (Out)</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-gold mb-0">
                                <thead>
                                    <tr>
                                        <th>BAKI/JENIS</th>
                                        <th>SPEK</th>
                                        <th>BARCODE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($Out as $value)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark small">{{ $value->name }}</div>
                                            <div class="small text-muted">{{ $value->type->name ?? '-' }}</div>
                                        </td>
                                        <td>
                                            <div class="small">Karat: {{ $value->karat ?? '-' }}</div>
                                            <div class="small">B: {{ $value->berat ?? '0' }}g</div>
                                        </td>
                                        <td><code class="text-danger small">{{ $value->codebaru ?? $value->code ?? '-' }}</code></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Summary -->
        <div class="col-lg-4">
            <div class="report-card shadow-lg h-100">
                <div class="card-header-premium">
                    <div class="icon-box bg-light-warning"><i class="fa fa-boxes"></i></div>
                    <h6 class="fw-bold mb-0" style="color:#334155">Total Stok Saat Ini</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-gold mb-0">
                        <thead>
                            <tr>
                                <th>KATEGORI</th>
                                <th class="text-center">QTY</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Sisa as $key => $value)
                            <tr>
                                <td class="fw-bold text-dark small">{{ $value->first()->type ? $value->first()->type->name : 'N/A' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-soft-warning text-warning px-3 rounded-pill fw-bold">{{ $value->count() }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-4 bg-light">
                    <div class="small text-muted mb-1 text-center font-monospace">SISTEM MONITORING MUMTAZA EMAS</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
