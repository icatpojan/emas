@extends('layouts.app')
@section('content')
    <style>
        .report-card { border: none; border-radius: 20px; background: #fff; overflow: hidden; margin-bottom: 1.5rem; }
        .table-gold thead { background: var(--dark-bg); color: var(--gold-primary); }
        .table-gold th { font-weight: 600; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 1px; padding: 1rem !important; border: none; }
        .table-gold td { padding: 1rem !important; vertical-align: middle; border-bottom: 1px solid #f1f5f9; font-size: 0.8rem; color: #334155; }
        
        .card-header-premium { background: white; padding: 1.25rem 1.5rem; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; gap: 1rem; }
        .icon-box { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .bg-light-gold { background: rgba(212, 175, 55, 0.1); color: #D4AF37; }
        .bg-light-primary { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
        
        .btn-gold { background: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%); border: none; color: white; transition: all 0.3s ease; }
        .btn-gold:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(184, 134, 11, 0.3); color: white; }
        
        .form-control-premium { border-radius: 10px; border: 1px solid #e2e8f0; padding: 0.6rem 1rem; transition: all 0.2s; }
        .form-control-premium:focus { border-color: #D4AF37; box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1); outline: none; }
    </style>
    <div class="container-fluid pb-5 mt-5 pt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div style="border-left: 5px solid #D4AF37; padding-left: 1rem;">
                <h2 class="fw-bold mb-1" style="color: #1e293b">Pusat <span style="color:#D4AF37">Kulakan</span></h2>
                <p class="text-muted mb-0">Manajemen data stok masuk dan inventarisasi grosir</p>
            </div>
            <button class="btn btn-gold rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalkulakantambah">
                <i class="fa fa-plus me-2"></i> Tambah Data Kulakan
            </button>
        </div>

        <!-- Modal Tambah -->
        <div class="modal fade" id="modalkulakantambah" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 20px">
                    <div class="modal-header bg-dark text-white border-0 py-3">
                        <h6 class="modal-title fw-bold"><i class="fa fa-plus-circle text-warning me-2"></i>Tambah Kulakan Baru</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <form id="form-tambah-data" action="{{ route('kulakan.create') }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="small fw-bold text-muted mb-1">Jenis</label>
                                    <input type="text" class="form-control form-control-premium" name="jenis" placeholder="Contoh: Kalung" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="small fw-bold text-muted mb-1">Kadar</label>
                                    <input type="text" class="form-control form-control-premium" name="kadar" placeholder="Contoh: 17K" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold text-muted mb-1">Pabrik / Vendor</label>
                                <input type="text" class="form-control form-control-premium" name="pabrik" required>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="small fw-bold text-muted mb-1">Qty</label>
                                    <input type="number" class="form-control form-control-premium" name="qty" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="small fw-bold text-muted mb-1">GW (Kotor)</label>
                                    <input type="number" step="0.01" class="form-control form-control-premium" name="gw" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="small fw-bold text-muted mb-1">% GRO</label>
                                    <input type="number" step="0.01" class="form-control form-control-premium" name="persen_gro" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="small fw-bold text-muted mb-1">NW (Bersih)</label>
                                    <input type="number" step="0.01" class="form-control form-control-premium" name="berat_bersih_nw" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="small fw-bold text-muted mb-1">LD/CT</label>
                                    <input type="number" step="0.01" class="form-control form-control-premium" name="ld_ct" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="small fw-bold text-muted mb-1">GRO 1</label>
                                    <input type="text" class="form-control form-control-premium" name="gro_1" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="small fw-bold text-muted mb-1">GRO 2</label>
                                    <input type="text" class="form-control form-control-premium" name="gro_2" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-gold w-100 py-2 rounded-pill shadow-sm mt-2">
                                <i class="fa fa-save me-2"></i> Simpan Data Kulakan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="report-card shadow-lg">
            <div class="card-header-premium">
                <div class="icon-box bg-light-gold"><i class="fa fa-boxes"></i></div>
                <h6 class="fw-bold mb-0" style="color:#334155">Daftar Inventaris Kulakan</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-gold mb-0">
                    <thead>
                        <tr>
                            <th width="50" class="text-center">ID</th>
                            <th>JENIS / KADAR</th>
                            <th>PABRIK</th>
                            <th class="text-center">QTY</th>
                            <th class="text-center">GW</th>
                            <th class="text-center">% GRO</th>
                            <th class="text-center">NW (Bersih)</th>
                            <th class="text-center">GRO 1/2</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($Kulakan as $key => $value)
                            <tr>
                                <td class="text-center text-muted small">#{{ $value->id }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $value->jenis }}</div>
                                    <div class="small text-muted text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Kadar: {{ $value->kadar }}</div>
                                </td>
                                <td><span class="badge bg-light text-dark shadow-sm border px-2 py-1">{{ $value->pabrik }}</span></td>
                                <td class="text-center fw-bold text-primary">{{ $value->qty }}</td>
                                <td class="text-center font-monospace">{{ $value->gw }}</td>
                                <td class="text-center text-danger fw-bold">{{ $value->persen_gro }}%</td>
                                <td class="text-center fw-bold" style="color: #10b981">{{ $value->berat_bersih_nw }} <span class="small font-weight-normal text-muted">g</span></td>
                                <td class="text-center small">
                                    <div class="text-truncate" style="max-width: 80px;" title="{{ $value->gro_1 }}">{{ $value->gro_1 }}</div>
                                    <div class="text-muted text-truncate" style="max-width: 80px;" title="{{ $value->gro_2 }}">{{ $value->gro_2 }}</div>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button class="btn btn-dark btn-sm rounded-circle shadow-sm" style="width: 32px; height: 32px; padding:0" data-bs-toggle="modal" data-bs-target="#editmodal{{ $value->id }}">
                                            <i class="fa fa-pen text-warning" style="font-size: 0.8rem"></i>
                                        </button>
                                        <form action="{{ route('kulakan.delete', $value->id) }}" method="get" class="d-inline" onsubmit="return confirm('Hapus data kulakan ini?')">
                                            <button type="submit" class="btn btn-light btn-sm rounded-circle shadow-sm border" style="width: 32px; height: 32px; padding:0">
                                                <i class="fa fa-trash text-danger" style="font-size: 0.8rem"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="editmodal{{ $value->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 20px">
                                                <div class="modal-header bg-dark text-white border-0 py-3">
                                                    <h6 class="modal-title fw-bold"><i class="fa fa-pen text-warning me-2"></i>Edit Data Kulakan #{{ $value->id }}</h6>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4 text-start">
                                                    <form id="form-edit-data" action="{{ route('kulakan.update', $value->id) }}" method="post">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label class="small fw-bold text-muted mb-1">Jenis</label>
                                                                <input type="text" class="form-control form-control-premium" name="jenis" value="{{ $value->jenis }}" required>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="small fw-bold text-muted mb-1">Kadar</label>
                                                                <input type="text" class="form-control form-control-premium" name="kadar" value="{{ $value->kadar }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="small fw-bold text-muted mb-1">Pabrik / Vendor</label>
                                                            <input type="text" class="form-control form-control-premium" name="pabrik" value="{{ $value->pabrik }}" required>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-4 mb-3">
                                                                <label class="small fw-bold text-muted mb-1">Qty</label>
                                                                <input type="number" class="form-control form-control-premium" name="qty" value="{{ $value->qty }}" required>
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <label class="small fw-bold text-muted mb-1">GW (Kotor)</label>
                                                                <input type="number" step="0.01" class="form-control form-control-premium" name="gw" value="{{ $value->gw }}" required>
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <label class="small fw-bold text-muted mb-1">% GRO</label>
                                                                <input type="number" step="0.01" class="form-control form-control-premium" name="persen_gro" value="{{ $value->persen_gro }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label class="small fw-bold text-muted mb-1">NW (Bersih)</label>
                                                                <input type="number" step="0.01" class="form-control form-control-premium" name="berat_bersih_nw" value="{{ $value->berat_bersih_nw }}" required>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="small fw-bold text-muted mb-1">LD/CT</label>
                                                                <input type="number" step="0.01" class="form-control form-control-premium" name="ld_ct" value="{{ $value->ld_ct }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label class="small fw-bold text-muted mb-1">GRO 1</label>
                                                                <input type="text" class="form-control form-control-premium" name="gro_1" value="{{ $value->gro_1 }}" required>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="small fw-bold text-muted mb-1">GRO 2</label>
                                                                <input type="text" class="form-control form-control-premium" name="gro_2" value="{{ $value->gro_2 }}" required>
                                                            </div>
                                                        </div>
                                                        <button type="submit" class="btn btn-gold w-100 py-2 rounded-pill shadow-sm mt-2">
                                                            <i class="fa fa-sync me-2"></i> Perbarui Data Kulakan
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
