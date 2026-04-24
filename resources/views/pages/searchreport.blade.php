@extends('layouts.app')

@section('style')
<style>
    .report-card { border: none; border-radius: 20px; background: #fff; overflow: hidden; margin-bottom: 1.5rem; }
    .table-gold thead { background: var(--dark-bg); color: var(--gold-primary); }
    .table-gold th { font-weight: 600; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 1px; padding: 0.8rem !important; border: none; }
    .table-gold td { padding: 0.8rem !important; vertical-align: middle; border-bottom: 1px solid #f1f5f9; font-size: 0.8rem; }
    .header-info { border-left: 5px solid var(--gold-primary); padding-left: 1rem; }
    .table-wrapper { max-height: 450px; overflow-y: auto; }
    .bg-soft-success { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
    .bg-soft-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .bg-soft-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    
    .image-thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 10px; cursor: pointer; transition: transform 0.2s; }
    .image-thumb:hover { transform: scale(1.1); }
    
    .image-modal { position: fixed; z-index: 9999; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); 
                   display: flex; justify-content: center; align-items: center; }
    .image-modal img { max-width: 90%; max-height: 90%; border-radius: 10px; }

    /* Premium Header Styles */
    .card-header-premium { background: white; padding: 1.25rem 1.5rem; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; gap: 1rem; }
    .icon-box { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
    .bg-light-success { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .bg-light-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .bg-light-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
</style>
@endsection

@section('content')
<div class="container-fluid pb-5 mt-5 pt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="header-info">
            <h2 class="fw-bold mb-1" style="color: var(--dark-bg)">Hasil <span style="color:var(--gold-primary)">Pencarian Laporan</span></h2>
            <p class="text-muted mb-0">Periode: <span class="fw-bold">{{ date('d M Y', strtotime($Awal)) }}</span> s/d <span class="fw-bold">{{ date('d M Y', strtotime($Akhir)) }}</span></p>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route('order.print') }}" method="post" target="_blank">
                @csrf
                <input type="hidden" value="{{ $Awal }}" name="awal">
                <input type="hidden" value="{{ $Akhir }}" name="akhir">
                <button type="submit" class="btn btn-gold btn-sm rounded-pill px-4 shadow-sm">
                    <i class="fa fa-print me-2"></i> Cetak Laporan
                </button>
            </form>
            <a href="{{ route('report') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                <i class="fa fa-times me-1"></i> Tutup
            </a>
        </div>
    </div>

    <!-- Summary Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="report-card p-4 shadow-sm border-start border-success border-4 h-100">
                <div class="small fw-bold text-uppercase text-muted opacity-75">Total Penjualan</div>
                <div class="h3 fw-bold mb-0 text-success">Rp {{ number_format($Pemasukan) }}</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="report-card p-4 shadow-sm border-start border-danger border-4 h-100">
                <div class="small fw-bold text-uppercase text-muted opacity-75">Total Pembelian</div>
                <div class="h3 fw-bold mb-0 text-danger">Rp {{ number_format($Pengeluaran) }}</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Daily Transaction Summary -->
        <div class="col-lg-4">
            <div class="report-card shadow-lg">
                <div class="card-header-premium">
                    <div class="icon-box bg-light-warning"><i class="fa fa-calendar-check"></i></div>
                    <h6 class="fw-bold mb-0" style="color:#334155">Ringkasan Harian</h6>
                </div>
                <div class="table-responsive table-wrapper">
                    <table class="table table-gold mb-0">
                        <thead>
                            <tr>
                                <th>TANGGAL</th>
                                <th class="text-end">SALES (JUAL)</th>
                                <th class="text-end">BUYS (BELI)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($row as $value)
                            <tr>
                                <td class="small fw-bold text-muted">{{ $value->tanggal->format('d/m/Y') }}</td>
                                <td class="text-end text-success fw-bold font-monospace">{{ number_format($value->total) }}</td>
                                <td class="text-end text-danger fw-bold font-monospace">{{ number_format($value->total2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Detail Sales -->
        <div class="col-lg-4">
            <div class="report-card shadow-lg">
                <div class="card-header-premium">
                    <div class="icon-box bg-light-success"><i class="fa fa-receipt"></i></div>
                    <h6 class="fw-bold mb-0" style="color:#334155">Detail Penjualan</h6>
                </div>
                <div class="table-responsive table-wrapper">
                    <table class="table table-gold mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th class="text-end">TOTAL</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Order as $value)
                            <tr>
                                <td class="fw-bold">#{{ $value->id }} <br><span class="small text-muted font-weight-normal">{{ $value->created_at->format('d/m') }}</span></td>
                                <td class="text-end font-monospace fw-bold">{{ number_format($value->total) }}</td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <button class="btn btn-dark btn-sm rounded-circle shadow-sm" style="width: 28px; height: 28px; padding:0" data-bs-toggle="modal" data-bs-target="#OrderDetail-{{ $value->id }}">
                                            <i class="fa fa-eye text-warning" style="font-size: 0.7rem"></i>
                                        </button>
                                        <a href="{{ route('nota', $value->id) }}" target="_blank" class="btn btn-light btn-sm rounded-circle shadow-sm border" style="width: 28px; height: 28px; padding:0">
                                            <i class="fa fa-print text-dark" style="font-size: 0.7rem"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Detail Purchases -->
        <div class="col-lg-4">
            <div class="report-card shadow-lg">
                <div class="card-header-premium">
                    <div class="icon-box bg-light-danger"><i class="fa fa-shopping-cart"></i></div>
                    <h6 class="fw-bold mb-0" style="color:#334155">Detail Pembelian</h6>
                </div>
                <div class="table-responsive table-wrapper">
                    <table class="table table-gold mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th class="text-end">TOTAL</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Order2 as $value)
                            <tr>
                                <td class="fw-bold">#{{ $value->id }} <br><span class="small text-muted font-weight-normal">{{ $value->created_at->format('d/m') }}</span></td>
                                <td class="text-end font-monospace fw-bold">{{ number_format($value->total) }}</td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <button class="btn btn-dark btn-sm rounded-circle shadow-sm" style="width: 28px; height: 28px; padding:0" data-bs-toggle="modal" data-bs-target="#OrderDetail-{{ $value->id }}">
                                            <i class="fa fa-eye text-warning" style="font-size: 0.7rem"></i>
                                        </button>
                                        <a href="{{ route('nota', $value->id) }}" target="_blank" class="btn btn-light btn-sm rounded-circle shadow-sm border" style="width: 28px; height: 28px; padding:0">
                                            <i class="fa fa-print text-dark" style="font-size: 0.7rem"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Items Detail Row -->
    <div class="row">
        <div class="col-md-6">
            <div class="report-card shadow-lg">
                <div class="card-header-premium">
                    <div class="icon-box bg-light-success"><i class="fa fa-gem"></i></div>
                    <h6 class="fw-bold mb-0" style="color:#334155">Unit Emas Terjual</h6>
                </div>
                <div class="table-responsive table-wrapper">
                    <table class="table table-gold mb-0">
                        <thead>
                            <tr>
                                <th>INFO</th>
                                <th class="text-center">GAMBAR</th>
                                <th class="text-center">DATA</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Category as $value)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $value->name }}</div>
                                    <div class="small text-muted">{{ $value->vendor }} | {{ $value->berat }}g</div>
                                </td>
                                <td class="text-center">
                                    <img src="{{ asset('img/' . $value->image) }}" class="image-thumb shadow-sm" onclick="enlargeImage('{{ $value->image }}')">
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-dark btn-sm rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#editCategoryModal-{{ $value->id }}">VIEW</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="report-card shadow-lg">
                <div class="card-header-premium">
                    <div class="icon-box bg-light-danger"><i class="fa fa-undo"></i></div>
                    <h6 class="fw-bold mb-0" style="color:#334155">Unit Emas Buy Back</h6>
                </div>
                <div class="table-responsive table-wrapper">
                    <table class="table table-gold mb-0">
                        <thead>
                            <tr>
                                <th>JENIS</th>
                                <th class="text-center">GAMBAR</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Category2 as $value)
                            <tr>
                                <td class="fw-bold text-dark">{{ $value->name }}</td>
                                <td class="text-center">
                                    <img src="{{ asset('img/' . $value->image) }}" class="image-thumb shadow-sm" onclick="enlargeImage('{{ $value->image }}')">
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

<!-- Modals for details -->
@foreach ($Order as $value)
<div class="modal fade" id="OrderDetail-{{ $value->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 20px">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h6 class="modal-title fw-bold">Order #{{ $value->id }} (Sales)</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <table class="table table-gold mb-0">
                    <thead class="bg-light">
                        <tr><th>Item</th><th class="text-end">Price</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($value->detail as $value2)
                        <tr><td>{{ $value2->name }}</td><td class="text-end">{{ number_format($value2->price) }}</td></tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-soft-success">
                        <tr><td class="fw-bold">Total</td><td class="text-end fw-bold">Rp {{ number_format($value->total) }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endforeach

@foreach ($Order2 as $value)
<div class="modal fade" id="OrderDetail-{{ $value->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 20px">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h6 class="modal-title fw-bold">Order #{{ $value->id }} (Purchase)</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <table class="table table-gold mb-0">
                    <thead class="bg-light">
                        <tr><th>Item</th><th class="text-end">Price</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($value->detail as $value2)
                        <tr><td>{{ $value2->name }}</td><td class="text-end">{{ number_format($value2->price) }}</td></tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-soft-danger">
                        <tr><td class="fw-bold">Total</td><td class="text-end fw-bold">Rp {{ number_format($value->total) }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endforeach

@foreach ($Category as $value)
<div class="modal fade" id="editCategoryModal-{{ $value->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h6 class="modal-title fw-bold">Item Detail: {{ $value->name }}</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-6"><label class="small text-muted mb-1">Nama</label><div class="fw-bold">{{ $value->name }}</div></div>
                    <div class="col-6"><label class="small text-muted mb-1">Berat</label><div class="fw-bold">{{ $value->berat }} g</div></div>
                    <div class="col-6"><label class="small text-muted mb-1">Karat</label><div class="fw-bold">{{ $value->karat }}</div></div>
                    <div class="col-6"><label class="small text-muted mb-1">Barcode</label><div class="fw-bold font-monospace">{{ $value->code }}</div></div>
                    <div class="col-12"><label class="small text-muted mb-1">Pabrik / Vendor</label><div class="fw-bold">{{ $value->vendor }}</div></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function enlargeImage(imageUrl) {
        var imageModal = document.createElement('div');
        imageModal.className = 'image-modal';
        var enlargedImg = document.createElement('img');
        enlargedImg.src = '/img/' + imageUrl;
        imageModal.appendChild(enlargedImg);
        document.body.appendChild(imageModal);
        imageModal.addEventListener('click', function() { imageModal.remove(); });
    }
</script>
@endsection