@extends('layouts.app')

@section('style')
<style>
    .mutasi-card {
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
    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.65rem;
        letter-spacing: 0.5px;
    }
    .status-ada { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
    .status-terjual { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

    .search-section {
        background: #fff;
        border-radius: 20px;
        padding: 1.5rem;
        border-bottom: 3px solid var(--gold-primary);
    }
    .btn-gold-sm {
        background: var(--gold-gradient);
        border: none;
        color: #fff !important;
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    .image-thumb {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 12px;
        cursor: pointer;
        transition: transform 0.2s;
        border: 2px solid #f1f5f9;
    }
    .image-thumb:hover {
        transform: scale(1.1);
        border-color: var(--gold-primary);
    }
    .image-modal {
        position: fixed;
        z-index: 9999;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.8);
        display: flex;
        justify-content: center;
        align-items: center;
        backdrop-filter: blur(5px);
    }
    .image-modal img {
        max-width: 90%;
        max-height: 90%;
        border-radius: 10px;
        box-shadow: 0 0 30px rgba(0,0,0,0.5);
    }
</style>
@endsection

@section('content')
<div class="container-fluid pb-5 mt-5 pt-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--dark-bg)">Inventory <span style="color:var(--gold-primary)">Mutasi</span></h2>
            <p class="text-muted mb-0">Kelola stok perhiasan, pantau status ketersediaan, dan update data barang.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @role('admin')
            <a href="{{ route('mutasi2') }}" class="btn btn-dark btn-sm rounded-pill px-3">
                <i class="fa fa-database me-1"></i> Pusat Data
            </a>
            @endrole
            <button class="btn btn-gold-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="fa fa-plus-circle me-2"></i> Tambah Koleksi
            </button>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="search-section shadow-sm mb-4">
        <form action="{{ route('mutasi') }}" method="get">
            <div class="row g-3">
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">KODE BARANG</label>
                    <input type="text" name="code" class="form-control border-0 bg-light rounded-3" placeholder="Cari Kode..." value="{{ request('code') }}">
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">BERAT</label>
                    <input type="text" name="berat" class="form-control border-0 bg-light rounded-3" placeholder="Berat..." value="{{ request('berat') }}">
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">KADAR (KARAT)</label>
                    <input type="text" name="karat" class="form-control border-0 bg-light rounded-3" placeholder="Karat..." value="{{ request('karat') }}">
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">TIPE</label>
                    <select name="type_id" class="form-select border-0 bg-light rounded-3">
                        <option value="">Semua Tipe</option>
                        @foreach ($Type as $value)
                        <option value="{{ $value->id }}" {{ request('type_id') == $value->id ? 'selected' : '' }}>{{ $value->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">STATUS</label>
                    <select name="status" class="form-select border-0 bg-light rounded-3">
                        <option value="">ADA</option>
                        <option value="TERJUAL" {{ request('status') == 'TERJUAL' ? 'selected' : '' }}>TERJUAL</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-dark w-100 rounded-3 fw-bold py-2" type="submit"><i class="fa fa-search me-2"></i> FILTER</button>
                    <a href="{{ route('mutasi') }}" class="btn btn-outline-secondary ms-2 rounded-3 py-2 px-3"><i class="fa fa-sync"></i></a>
                </div>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="mutasi-card shadow-lg">
        <div class="table-responsive">
            <table class="table table-gold mb-0">
                <thead>
                    <tr>
                        <th width="50">ID</th>
                        <th>Koleksi Emas</th>
                        <th>Spesifikasi</th>
                        <th>Vendor & Rak</th>
                        <th>Barcode</th>
                        <th class="text-center">Gambar</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($Category as $value)
                    <tr>
                        <td class="fw-bold text-muted small">{{ $value->id }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $value->name }}</div>
                            <div class="small text-muted">{{ $value->type->name ?? '-' }} | {{ $value->pattern->name ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="small"><span class="fw-bold">Berat:</span> {{ $value->berat ?? '-' }}g</div>
                            <div class="small"><span class="fw-bold">Kadar:</span> {{ $value->karat ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="small text-dark fw-bold">{{ $value->vendor ?? '-' }}</div>
                            <div class="small text-muted">{{ $value->rak ?? 'Tanpa Rak' }}</div>
                        </td>
                        <td>
                            <code>{{ $value->code ?? '-' }}</code>
                            @if($value->codebaru) <br><code class="text-primary">{{ $value->codebaru }}</code> @endif
                        </td>
                        <td class="text-center">
                            @if($value->image)
                            <img src="{{ asset('img/' . $value->image) }}" class="image-thumb" onclick="enlargeImage('{{ $value->image }}')">
                            @else
                            <div class="bg-light rounded-3 p-3 small text-muted">No Image</div>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="status-badge status-{{ strtolower($value->status) }}">{{ $value->status }}</span>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-light btn-sm rounded-3 shadow-sm border" data-bs-toggle="modal" data-bs-target="#editCategoryModal-{{ $value->id }}">
                                <i class="fa fa-edit text-warning"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <div class="small text-muted fw-bold order-2 order-md-1">Menampilkan {{ $Category->count() }} dari {{ $Jumlah }} data koleksi</div>
            <div class="order-1 order-md-2">
                {{ $Category->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Edit Modals (Moved out of loop for mobile compatibility) -->
@foreach ($Category as $value)
<div class="modal fade" id="editCategoryModal-{{ $value->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 bg-light p-4" style="border-radius: 20px 20px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fa fa-edit text-warning me-2"></i> Edit Koleksi Emas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('category.update', $value->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4 text-start">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">NAMA BARANG</label>
                            <input required type="text" id="edit-name-{{ $value->id }}" name="name" class="form-control rounded-3 border-0 bg-light" value="{{ $value->name }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small">BERAT (g)</label>
                            <input required type="text" id="edit-berat-{{ $value->id }}" name="berat" class="form-control rounded-3 border-0 bg-light" value="{{ $value->berat }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small">KADAR / KARAT</label>
                            <input required type="text" id="edit-karat-{{ $value->id }}" name="karat" class="form-control rounded-3 border-0 bg-light" value="{{ $value->karat }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">TIPE</label>
                            <select name="type_id" class="form-select rounded-3 border-0 bg-light">
                                @foreach ($Type as $t)
                                <option value="{{ $t->id }}" {{ $t->id == $value->type_id ? 'selected' : '' }}>{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">KATEGORI (PATTERN)</label>
                            <select name="pattern_id" class="form-select rounded-3 border-0 bg-light">
                                @foreach ($Pattern as $p)
                                <option value="{{ $p->id }}" {{ $p->id == $value->pattern_id ? 'selected' : '' }}>{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold small">BARCODE / KODE</label>
                            <div class="input-group">
                                <input required type="text" id="code-{{ $value->id }}" name="code" class="form-control rounded-start-3 border-0 bg-light" value="{{ $value->code }}">
                                <button type="button" class="btn btn-dark btn-sm rounded-end-3" onclick="generateCode('{{ $value->id }}')">Auto Generate</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">PABRIK / VENDOR</label>
                            <input type="text" name="vendor" class="form-control rounded-3 border-0 bg-light" value="{{ $value->vendor }}">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold small">UPDATE GAMBAR (OPTIONAL)</label>
                            <input type="file" name="image" class="form-control rounded-3 border-0 bg-light">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gold-sm px-4 shadow">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Add Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 bg-light p-4" style="border-radius: 20px 20px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fa fa-plus-circle text-success me-2"></i> Tambah Koleksi Emas Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('category.create') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">NAMA BARANG</label>
                            <input required type="text" id="add-name" name="name" placeholder="Misal: Cincin Polos..." class="form-control rounded-3 border-0 bg-light">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small">BERAT (g)</label>
                            <input required type="text" id="add-berat" name="berat" placeholder="0.00" class="form-control rounded-3 border-0 bg-light">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small">KADAR (KARAT)</label>
                            <input required type="text" id="add-karat" name="karat" placeholder="Misal: 17K" class="form-control rounded-3 border-0 bg-light">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">TIPE PERHIASAN</label>
                            <select name="type_id" class="form-select rounded-3 border-0 bg-light" required>
                                <option value="">Pilih Tipe...</option>
                                @foreach ($Type as $value)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">KATEGORI (PATTERN)</label>
                            <select name="pattern_id" class="form-select rounded-3 border-0 bg-light" required>
                                <option value="">Pilih Kategori...</option>
                                @foreach ($Pattern as $value)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold small">BARCODE / KODE</label>
                            <div class="input-group">
                                <input type="text" id="add-code" name="code" placeholder="Scan atau Generate..." class="form-control rounded-start-3 border-0 bg-light">
                                <button type="button" onclick="generateCode('add')" class="btn btn-dark btn-sm rounded-end-3">Generate Code</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">PABRIK / VENDOR</label>
                            <input type="text" name="vendor" placeholder="Nama Pabrik..." class="form-control rounded-3 border-0 bg-light">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold small">UPLOAD FOTO BARANG</label>
                            <input type="file" name="image" class="form-control rounded-3 border-0 bg-light">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gold-sm px-4 shadow">Daftarkan Barang</button>
                </div>
            </form>
        </div>
    </div>
</div>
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
        imageModal.addEventListener('click', function() {
            imageModal.remove();
        });
    }

    function generateCode(id) {
        var nameInput, beratInput, karatInput, codeInput;
        
        if (id === 'add') {
            nameInput = document.getElementById("add-name");
            beratInput = document.getElementById("add-berat");
            karatInput = document.getElementById("add-karat");
            codeInput = document.getElementById("add-code");
        } else {
            nameInput = document.getElementById("edit-name-" + id);
            beratInput = document.getElementById("edit-berat-" + id);
            karatInput = document.getElementById("edit-karat-" + id);
            codeInput = document.getElementById("code-" + id);
        }

        var name = nameInput.value;
        var berat = beratInput.value.toString().replace(".", "").replace(",", "");
        var karat = karatInput.value;
        var namePrefix = name ? name.charAt(0).toUpperCase() : 'E';
        var randomChars = Math.random().toString(36).substring(2, 4).toUpperCase();
        
        codeInput.value = namePrefix + berat + karat + randomChars;
    }
</script>
@endsection
