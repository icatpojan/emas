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
        font-size: 0.7rem;
        letter-spacing: 1px;
        padding: 0.75rem !important;
        border: none;
    }
    .table-gold td {
        padding: 0.5rem !important;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        font-size: 0.8rem;
    }
    .summary-card {
        border-radius: 15px;
        border: none;
        padding: 1.5rem;
        transition: transform 0.3s ease;
    }
    .summary-card:hover { transform: translateY(-5px); }
    .bg-soft-success { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
    .bg-soft-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .bg-soft-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

    .search-bar {
        background: #fff;
        border-radius: 20px;
        padding: 1rem;
        border-bottom: 3px solid var(--gold-primary);
    }
    .edit-field {
        font-size: 0.8rem !important;
        padding: 4px 8px !important;
        border-radius: 6px !important;
        border: 1px solid transparent !important;
        background: rgba(0,0,0,0.02) !important;
    }
    .edit-field:focus {
        border-color: var(--gold-primary) !important;
        background: #fff !important;
        box-shadow: none !important;
    }
    .table-wrapper {
        max-height: 600px;
        overflow-y: auto;
    }
    .table-wrapper thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: var(--dark-bg);
    }
    .btn-update {
        padding: 4px 12px;
        font-size: 0.7rem;
        font-weight: bold;
        border-radius: 8px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid pb-5 mt-5 pt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--dark-bg)"><i class="fa fa-database text-warning me-2"></i>Pusat Data <span style="color:var(--gold-primary)">Emas</span></h2>
            <p class="text-muted mb-0">Manajemen data inventory terpusat dengan fitur pembaruan cepat (Quick Edit).</p>
        </div>
        <div>
            <a href="{{ route('mutasi') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                <i class="fa fa-arrow-left me-1"></i> Kembali ke Mutasi
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="summary-card bg-soft-success shadow-sm">
                <div class="small fw-bold text-uppercase opacity-75">Stok Tersedia (ADA)</div>
                <div id="adaaja" class="h2 fw-bold mb-0">0</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-card bg-soft-warning shadow-sm">
                <div class="small fw-bold text-uppercase opacity-75">Barang DISIMPAN</div>
                <div id="disimpan" class="h2 fw-bold mb-0">0</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-card bg-soft-danger shadow-sm">
                <div class="small fw-bold text-uppercase opacity-75">Barang TERJUAL</div>
                <div id="terjual" class="h2 fw-bold mb-0">0</div>
            </div>
        </div>
    </div>

    <!-- Quick Search Section -->
    <div class="search-bar shadow-sm mb-4">
        <div class="row g-2">
            <div class="col-md-2">
                <input class="form-control border-0 bg-light rounded-3 small" type="text" id="searchInput" onkeyup="getData()" placeholder="Cari Kode Lama...">
            </div>
            <div class="col-md-2">
                <input class="form-control border-0 bg-light rounded-3 small" type="text" id="searchInput2" onkeyup="getData()" placeholder="Cari Kode Baru...">
            </div>
            <div class="col-md-2">
                <input class="form-control border-0 bg-light rounded-3 small" type="text" id="searchName" onkeyup="getData()" placeholder="Cari Jenis...">
            </div>
            <div class="col-md-2">
                <input class="form-control border-0 bg-light rounded-3 small" type="text" id="searchBerat" onkeyup="getData()" placeholder="Cari Berat...">
            </div>
            <div class="col-md-2">
                <input class="form-control border-0 bg-light rounded-3 small" type="text" id="searchLevel" onkeyup="getData()" placeholder="Cari Level...">
            </div>
            <div class="col-md-2">
                <button class="btn btn-dark w-100 rounded-3 small fw-bold" onclick="getData()"><i class="fa fa-sync me-1"></i> REFRESH DATA</button>
            </div>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="mutasi-card shadow-lg">
        <div class="table-responsive table-wrapper">
            <table class="table table-gold mb-0">
                <thead>
                    <tr>
                        <th width="40">NO</th>
                        <th>TGL BELI</th>
                        <th>JENIS</th>
                        <th>PABRIK</th>
                        <th>BERAT</th>
                        <th>KARAT</th>
                        <th>LEVEL</th>
                        <th>%</th>
                        <th>PRODUK</th>
                        <th width="100">GW</th>
                        <th>KODE LAMA</th>
                        <th>KODE BARU</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody id="categoryTableBody">
                    <tr>
                        <td colspan="13" class="text-center py-5">
                            <div class="spinner-border text-warning spinner-border-sm me-2"></div>
                            <span class="text-muted fw-bold">Memuat data inventory...</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).on('click', '.update-button', function() {
        var row = $(this).closest('tr');
        var id = $(this).data('id');
        var btn = $(this);
        var originalText = btn.html();

        btn.html('<i class="fa fa-spinner fa-spin"></i>').prop('disabled', true);

        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url: '/update/' + id,
            method: 'POST',
            data: row.find('input.edit-field').serialize(),
            success: function(response) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Update Berhasil',
                    showConfirmButton: false,
                    timer: 1500
                });
                btn.html(originalText).prop('disabled', false);
            },
            error: function() {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Update Gagal',
                    showConfirmButton: false,
                    timer: 1500
                });
                btn.html(originalText).prop('disabled', false);
            }
        });
    });

    getData();

    function getData() {
        var searchValue = $('#searchInput').val();
        var searchValue2 = $('#searchName').val();
        var searchValue3 = $('#searchBerat').val();
        var searchValue4 = $('#searchInput2').val();
        var searchValue5 = $('#searchLevel').val();

        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: {
                search: searchValue,
                name: searchValue2,
                berat: searchValue3,
                level: searchValue5,
                search2: searchValue4
            },
            url: '/get-data-emas',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                $('#adaaja').html(response.ada);
                $('#disimpan').html(response.disimpan);
                $('#terjual').html(response.terjual);
                
                var tbody = '';
                $.each(response.categories, function(index, value) {
                    var statusStyle = '';
                    if (value.status == 'ADA') statusStyle = 'background: rgba(34, 197, 94, 0.05)';
                    else if (value.status == 'DISIMPAN') statusStyle = 'background: rgba(245, 158, 11, 0.05)';
                    else statusStyle = 'background: rgba(239, 68, 68, 0.05)';

                    tbody += `<tr style="${statusStyle}">` +
                        `<td class="fw-bold text-muted">${index + 1}</td>` +
                        `<td><input class="form-control edit-field" name="tgl_beli" value="${value.tgl_beli || ''}"></td>` +
                        `<td><input class="form-control edit-field fw-bold" name="name" value="${value.name || ''}"></td>` +
                        `<td><input class="form-control edit-field" name="vendor" value="${value.vendor || ''}"></td>` +
                        `<td><input class="form-control edit-field" name="berat" value="${value.berat || '0'}"></td>` +
                        `<td><input class="form-control edit-field font-monospace" name="karat" value="${value.karat || ''}"></td>` +
                        `<td><input class="form-control edit-field" name="level" value="${value.level || '0'}"></td>` +
                        `<td><input class="form-control edit-field" name="persen" value="${value.persen || '0'}"></td>` +
                        `<td><input class="form-control edit-field" name="produk" value="${value.produk || ''}"></td>` +
                        `<td><input class="form-control edit-field" name="harga_ct" value="${value.harga_ct || '0'}"></td>` +
                        `<td><input class="form-control edit-field text-primary fw-bold" name="code" value="${value.code || ''}"></td>` +
                        `<td><input class="form-control edit-field text-success fw-bold" name="codebaru" value="${value.codebaru || ''}"></td>` +
                        `<td><button class="btn btn-dark btn-update update-button w-100" data-id="${value.id}">UPDATE</button></td>` +
                    '</tr>';
                });
                $('#categoryTableBody').html(tbody || '<tr><td colspan="13" class="text-center p-4">Tidak ada data ditemukan</td></tr>');
            }
        });
    }
</script>
@endsection
