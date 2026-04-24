<!-- Add Type Modal -->
<div class="modal fade" id="addTypeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 bg-light p-4" style="border-radius: 20px 20px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fa fa-plus text-warning me-2"></i> Tambah Tipe Emas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('type.create') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Tipe</label>
                        <input required type="text" name="name" placeholder="Contoh: Kalung, Cincin..." class="form-control rounded-3 border-0 bg-light">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gold-sm px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Type Modals -->
@foreach ($Type as $value)
<div class="modal fade" id="editTypeModal-{{ $value->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 bg-light p-4" style="border-radius: 20px 20px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fa fa-edit text-warning me-2"></i> Update Tipe Emas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('type.update', $value->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Tipe</label>
                        <input required type="text" name="name" class="form-control rounded-3 border-0 bg-light" value="{{ $value->name }}">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gold-sm px-4">Simpan Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Add Pattern Modal -->
<div class="modal fade" id="addPatternModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 bg-light p-4" style="border-radius: 20px 20px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fa fa-plus text-warning me-2"></i> Tambah Daftar Harga</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pattern.create') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Nama/Deskripsi</label>
                            <input required type="text" name="name" placeholder="Contoh: Emas Muda DA" class="form-control rounded-3 border-0 bg-light">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kadar (%)</label>
                            <input required type="text" name="kadar" placeholder="Contoh: 375" class="form-control rounded-3 border-0 bg-light">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Persen Jual</label>
                            <input required type="number" name="percent" placeholder="Contoh: 110" class="form-control rounded-3 border-0 bg-light">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Harga Dasar</label>
                            <input required type="number" name="price" placeholder="Harga beli dari supplier..." class="form-control rounded-3 border-0 bg-light">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gold-sm px-4">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Pattern Modals -->
@foreach ($Pattern as $value)
<div class="modal fade" id="editPatternModal-{{ $value->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 bg-light p-4" style="border-radius: 20px 20px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fa fa-edit text-warning me-2"></i> Update Harga Emas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pattern.update', $value->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Nama/Deskripsi</label>
                            <input required type="text" name="name" class="form-control rounded-3 border-0 bg-light" value="{{ $value->name }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kadar (%)</label>
                            <input required type="text" name="kadar" class="form-control rounded-3 border-0 bg-light" value="{{ $value->kadar }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Persen Jual</label>
                            <input required type="number" name="percent" class="form-control rounded-3 border-0 bg-light" value="{{ $value->percent }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Harga Dasar Baru</label>
                            <input required type="number" name="price" class="form-control rounded-3 border-0 bg-light" value="{{ $value->price }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gold-sm px-4">Update Semua</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
