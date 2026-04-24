@extends('layouts.app')
@section('style')
<link href="{{ asset('dist/css/select2.min.css') }}" rel="stylesheet" />
    <style>
        .report-card { border: none; border-radius: 20px; background: #fff; overflow: hidden; margin-bottom: 1.5rem; }
        .table-gold thead { background: var(--dark-bg); color: var(--gold-primary); }
        .table-gold th { font-weight: 600; text-transform: uppercase; font-size: 0.70rem; letter-spacing: 0.5px; padding: 1rem !important; border: none; white-space: nowrap; }
        .table-gold td { padding: 1rem !important; vertical-align: middle; border-bottom: 1px solid #f1f5f9; font-size: 0.8rem; color: #334155; }
        
        .card-header-premium { background: white; padding: 1.25rem 1.5rem; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; gap: 1rem; }
        .icon-box { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .bg-light-success { background: rgba(16, 185, 129, 0.1); color: #10b981; }
        .bg-light-gold { background: rgba(212, 175, 55, 0.1); color: #D4AF37; }
        
        .total-display { background: #1e293b; color: #D4AF37; padding: 1.5rem; border-radius: 15px; text-align: right; margin-bottom: 1.5rem; border: 2px solid #D4AF37; }
        .total-label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8; margin-bottom: 5px; }
        .total-amount { font-size: 2.5rem; font-weight: 800; font-family: 'Monaco', 'Consolas', monospace; line-height: 1; }
        
        .form-control-premium { border-radius: 10px; border: 1px solid #e2e8f0; padding: 0.6rem 1rem; transition: all 0.2s; font-size: 0.85rem; }
        .form-control-premium:focus { border-color: #D4AF37; box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1); outline: none; }
        
        .btn-gold { background: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%); border: none; color: white; transition: all 0.3s ease; }
        .btn-gold:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(184, 134, 11, 0.3); color: white; }
        
        .input-group-header { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; }
        .header-column { border-right: 1px solid #e2e8f0; padding: 8px; font-size: 0.65rem; font-weight: 700; color: #64748b; text-transform: uppercase; text-align: center; background: #f1f5f9; }
        .header-column:last-child { border-right: none; }
        
        .order-row-premium { background: #fff; margin-bottom: 8px; border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0; transition: all 0.2s; }
        .order-row-premium:hover { border-color: #D4AF37; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .order-row-premium .form-control { border-right: 1px solid #f1f5f9 !important; border-radius: 0; }
        .order-row-premium .form-control:last-child { border-right: none !important; }
        .order-row-premium .input-group-sm > .form-control { border-radius: 0; }
        
        /* Fix Layout Shift from Validation Icons */
        .order-row-premium .is-valid, .order-row-premium .is-invalid {
            padding-right: 0.75rem !important;
            background-image: none !important;
            border-color: #e2e8f0 !important;
        }
        .status-indicator { width: 35px; height: 100%; display: flex; align-items: center; justify-content: center; border-right: 1px solid #f1f5f9; background: #fafafa; }
    </style>
@endsection
@section('content')
<div class="container-fluid pb-5 mt-5 pt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div style="border-left: 5px solid #D4AF37; padding-left: 1rem;">
            <h2 class="fw-bold mb-1" style="color: #1e293b">Kasir <span style="color:#D4AF37">Penjualan</span></h2>
            <p class="text-muted mb-0">Input transaksi baru dan manajemen invoice hari ini</p>
        </div>
        <a class="btn btn-outline-dark rounded-pill px-4 shadow-sm btn-sm" href="{{ route('report.day') }}">
            <i class="fa fa-chart-bar me-2"></i> Laporan Harian
        </a>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="report-card shadow-lg">
                <div class="card-header-premium">
                    <div class="icon-box bg-light-success"><i class="fa fa-shopping-cart"></i></div>
                    <h6 class="fw-bold mb-0" style="color:#334155">Entry Transaksi Baru</h6>
                </div>
                <form action="{{ route('cashier.create') }}" method="post">
                    @csrf
                    <input type="hidden" name="type" value="penjualan">
                    <div class="card-body p-4">
                        <div class="total-display shadow-sm">
                            <div class="total-label">Grand Total Pembayaran</div>
                            <div class="total-amount" id="harga">Rp 0</div>
                            <input type="hidden" id="total" name="total">
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0 text-muted small text-uppercase"><i class="fa fa-list me-2"></i>Daftar Belanja</h6>
                            <button type="button" onclick="addOrder()" class="btn btn-gold btn-sm rounded-pill px-4 shadow-sm">
                                <i class="fa fa-plus me-2"></i> Tambah Item
                            </button>
                        </div>

                        <div class="input-group-header d-flex mb-2">
                            <div class="header-column" style="width: 35px; flex: 0 0 auto;"><i class="fa fa-info-circle"></i></div>
                            <div class="header-column" style="flex: 1.5;">Barcode</div>
                            <div class="header-column" style="flex: 1;">Jenis</div>
                            <div class="header-column" style="flex: 1;">Kategori</div>
                            <div class="header-column" style="flex: 0.8;">Kadar</div>
                            <div class="header-column" style="flex: 0.8;">Berat</div>
                            <div class="header-column" style="flex: 1.2;">Pasar / gr</div>
                            <div class="header-column" style="flex: 1;">Ongkos / gr</div>
                            <div class="header-column" style="flex: 1;">Ongk Putih</div>
                            <div class="header-column" style="flex: 0.8;">Batu</div>
                            <div class="header-column" style="flex: 0.8;">Keramik</div>
                            <div class="header-column" style="flex: 1;">Seri Antam</div>
                            <div class="header-column" style="flex: 1.5;">Harga Akhir</div>
                        </div>

                        <div id="rowOrder">
                            <!-- Rows via JS -->
                        </div>

                        <div class="row mt-4 mb-4">
                            <div class="col-md-3">
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted small fw-bold">DISKON</span>
                                    <input type="number" class="form-control form-control-premium" onkeyup="cekTotal(1)" id="diskon" name="diskon" value="0">
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="small fw-bold text-muted mb-1">ID MEMBER</label>
                                <input type="text" id="searchMember" onkeyup="getDataMember()" placeholder="Scan/Ketik ID" name="id_member" class="form-control form-control-premium fw-bold text-primary">
                            </div>
                            <div class="col-md-3">
                                <label class="small fw-bold text-muted mb-1">NAMA PEMBELI</label>
                                <input type="text" placeholder="Nama Lengkap" name="name_user" class="form-control form-control-premium" id="name_user">
                            </div>
                            <div class="col-md-3">
                                <label class="small fw-bold text-muted mb-1">ALAMAT</label>
                                <input type="text" placeholder="Alamat Kota" name="alamat" class="form-control form-control-premium" id="alamat_user">
                            </div>
                            <div class="col-md-3">
                                <label class="small fw-bold text-muted mb-1">TELPON</label>
                                <input type="text" placeholder="08xxx" name="telp" class="form-control form-control-premium" id="telp_user">
                            </div>
                            <div class="col-md-3">
                                <label class="small fw-bold text-muted mb-1">NO. KTP</label>
                                <input type="text" placeholder="No. KTP" name="ktp" class="form-control form-control-premium" id="ktp_user">
                            </div>
                            <div class="col-md-9">
                                <label class="small fw-bold text-muted mb-1">METODE PEMBAYARAN</label>
                                <select name="method_payment" required class="form-select form-control-premium py-2">
                                    <option value="">Pilih Metode Pembayaran...</option>
                                    <option value="cash">💵 Tunai (Cash)</option>
                                    <option value="debit">💳 Kartu Debit</option>
                                    <option value="transfer">🏦 Transfer Bank</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-dark w-100 py-3 rounded-pill shadow-lg mt-4">
                            <i class="fa fa-check-circle me-2 text-warning"></i> <b>PROSES TRANSAKSI & CETAK NOTA</b>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="report-card shadow-lg">
                <div class="card-header-premium justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box bg-light-gold"><i class="fa fa-history"></i></div>
                        <h6 class="fw-bold mb-0" style="color:#334155">Riwayat Transaksi Hari Ini</h6>
                    </div>
                    <div class="d-flex gap-2">
                        <input class="form-control form-control-premium form-control-sm" style="width: 250px" type="text" id="searchInput" onkeyup="getData()" placeholder="Cari nama pembeli...">
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-gold mb-0">
                            <thead>
                                <tr>
                                    <th width="50" class="text-center">NO</th>
                                    <th>INVOICE ID</th>
                                    <th class="text-end">TOTAL BAYAR</th>
                                    <th>NAMA PEMBELI</th>
                                    <th class="text-center">METODE</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody id="categoryTableBody">
                                <!-- Data from AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('dist/js/select2.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('.js-example-basic-multiple').select2();
    });

    function ubah() {
        let pembelian = $('#pembelian').val();
        let diskon = $('#diskon').val();
        let data = [];
        let harga = 0;
        pembelian.forEach((value) => {
            let value2 = JSON.parse(value);
            harga = parseInt(harga) + parseInt(value2['harga'])
            data.push(value2);
        });
        console.log(harga);
        console.log('haha');
        $('#total').val(harga - parseInt(diskon))
        $('#harga').text('Total : Rp.' + parseInt(harga) - parseInt(diskon))
    }
    var products = [];

    function addOrder() {
        products.push({
            category_id: ''
            , jenis: ''
            , category: ''
            , value: ''
            , percent: 0
            , origin_price: 0
            , karat: 0
            , berat: 0
            , harga_pasar: 0
            , ongkos: 0
            , ongkos_putih: 0
            , batu: 0
            , keramik: 0
            , seri_antam: '' // Added seri_antam
            , harga_akhir: 0
        });
        let htmlOrder = '';

        products.forEach((product, indexOrder) => {
            htmlOrder += `<div class="order-row-premium d-flex align-items-center shadow-sm">
                                  <div class="status-indicator text-muted" id="status_icon_${indexOrder}">
                                      <i class="fa fa-barcode small opacity-50"></i>
                                  </div>
                                  <div class="input-group input-group-sm">
                                    <input type="text" name="gold[${indexOrder}][category_id]" class="form-control border-0" style="flex: 1.5 0 0%;" placeholder="Barcode" id="val_cek${indexOrder}" value="${product['category_id']}" onkeyup="saveProductData1(${indexOrder}, 'category_id', this.value)" required>
                                    <input type="text" class="form-control border-0 bg-light-gold fw-bold" style="flex: 1 0 0%;" placeholder="Jenis" id="val_jenis${indexOrder}" readonly value="${product['jenis']}">
                                    <input type="text" class="form-control border-0 bg-light" style="flex: 1 0 0%;" placeholder="Kategori" id="val_category${indexOrder}" readonly value="${product['category']}">
                                    <input type="text" name="gold[${indexOrder}][karat]" class="form-control border-0 text-center fw-bold" style="flex: 0.8 0 0%;" placeholder="K" id="val_karat${indexOrder}" value="${product['karat']}" required onkeyup="saveProductData(${indexOrder}, 'karat', this.value)">
                                    <input type="hidden" name="gold[${indexOrder}][percent]" id="val_percent${indexOrder}" value="${product['percent']}">
                                    <input type="hidden" name="gold[${indexOrder}][origin_price]" id="val_origin_price${indexOrder}" value="${product['origin_price']}">
                                    <input type="text" name="gold[${indexOrder}][berat]" class="form-control border-0 text-center fw-bold" style="flex: 0.8 0 0%;" placeholder="Gr" id="val_berat${indexOrder}" value="${product['berat']}" onkeyup="saveProductData(${indexOrder}, 'berat', this.value)">
                                    <input type="number" name="gold[${indexOrder}][harga_pasar]" class="form-control border-0" style="flex: 1.2 0 0%;" placeholder="Pasar" id="val_harga_pasar${indexOrder}" value="${product['harga_pasar']}" onkeyup="saveProductData(${indexOrder}, 'harga_pasar', this.value)">
                                    <input type="number" name="gold[${indexOrder}][ongkos]" class="form-control border-0" style="flex: 1 0 0%;" placeholder="Ongkos" id="val_ongkos${indexOrder}" value="${product['ongkos']}" onkeyup="saveProductData(${indexOrder}, 'ongkos', this.value)">
                                    <input type="number" name="gold[${indexOrder}][ongkos_putih]" class="form-control border-0" style="flex: 1 0 0%;" placeholder="Putih" id="val_ongkos_putih${indexOrder}" value="${product['ongkos_putih']}" onkeyup="saveProductData(${indexOrder}, 'ongkos_putih', this.value)">
                                    <input type="number" name="gold[${indexOrder}][batu]" class="form-control border-0" style="flex: 0.8 0 0%;" placeholder="Batu" id="val_batu${indexOrder}" value="${product['batu']}" onkeyup="saveProductData(${indexOrder}, 'batu', this.value)">
                                    <input type="number" name="gold[${indexOrder}][keramik]" class="form-control border-0" style="flex: 0.8 0 0%;" placeholder="Kera" id="val_keramik${indexOrder}" value="${product['keramik']}" onkeyup="saveProductData(${indexOrder}, 'keramik', this.value)">
                                    <input type="text" name="gold[${indexOrder}][seri_antam]" class="form-control border-0" style="flex: 1 0 0%;" placeholder="Seri" id="val_seri_antam${indexOrder}" value="${product['seri_antam']}" onkeyup="saveProductData(${indexOrder}, 'seri_antam', this.value)">
                                    <input type="number" name="gold[${indexOrder}][harga_akhir]" class="form-control border-0 bg-dark text-warning fw-bold harga_akhir text-end" style="flex: 1.5 0 0%;" placeholder="Akhir" id="val_harga_akhir${indexOrder}" value="${product['harga_akhir']}" readonly>
                                  </div>
                                </div>`;
        });
        $('#rowOrder').html(htmlOrder);
    }

    function removeRow(index) {
        products.splice(index, 1);
        addOrder();
        cekTotal(0);
    }


    function saveProductData1(indexOrder, key, value) {
        products[indexOrder][key] = value;
        cek(indexOrder);
        cekTotal(indexOrder);
        console.log(products);
    }

    function saveProductData(indexOrder, key, value) {
        products[indexOrder][key] = value;
        console.log(products);
        // cek(indexOrder);
        cekTotal(indexOrder);
        console.log(products);
    }

    function setVal(indexOrder) {
        products[indexOrder]['jenis'] = $('#val_jenis' + indexOrder).val();
        products[indexOrder]['category'] = $('#val_category' + indexOrder).val();
        products[indexOrder]['karat'] = $('#val_karat' + indexOrder).val();
        products[indexOrder]['berat'] = $('#val_berat' + indexOrder).val();
        // products[indexOrder]['batu'] = $('#val_batu' + indexOrder).val();
        products[indexOrder]['keramik'] = $('#val_keramik' + indexOrder).val();
        products[indexOrder]['percent'] = $('#val_percent' + indexOrder).val();
        products[indexOrder]['origin_price'] = $('#val_origin_price' + indexOrder).val();
        products[indexOrder]['harga_akhir'] = $('#val_harga_akhir' + indexOrder).val();
    }

    function cek(indexOrder) {
        let valCek = $('#val_cek' + indexOrder).val();
        $.ajax({
                url: '/data/' + valCek
                , type: 'GET'
                , success: function(response) {
                    console.log(response);
                    if (response.message == 200) {
                        $('#val_jenis' + indexOrder).val(response.data.type.name);
                        $('#val_berat' + indexOrder).val(response.data.berat);
                        $('#val_karat' + indexOrder).val(response.data.karat);
                        $('#val_jenis' + indexOrder).val(response.data.type.name);
                        $('#val_category' + indexOrder).val(response.data.pattern.name);
                        $('#val_percent' + indexOrder).val(response.data.pattern.percent);
                        $('#val_origin_price' + indexOrder).val(response.data.pattern.price);
                        // $('#val_harga_pasar' + indexOrder).val(response.data.pattern.price * response.data
                        //     .pattern.percent / 100);
                        $('#val_cek' + indexOrder).addClass('border-success').css('border-left', '2px solid #10b981');
                        $('#status_icon_' + indexOrder).html('<i class="fa fa-check-circle text-success animated pulse"></i>').removeClass('text-muted');
                        setVal(indexOrder)
                    } else {
                        $('#val_jenis' + indexOrder).val('');
                        $('#val_category' + indexOrder).val('');
                        $('#val_karat' + indexOrder).val('');
                        $('#val_berat' + indexOrder).val('');
                        $('#val_percent' + indexOrder).val('');
                        $('#val_batu' + indexOrder).val(0);
                        $('#val_keramik' + indexOrder).val(0);
                        $('#val_origin_price' + indexOrder).val('');
                        // $('#val_harga_pasar' + indexOrder).val('');
                        $('#val_cek' + indexOrder).addClass('border-danger').css('border-left', '2px solid #ef4444');
                        $('#status_icon_' + indexOrder).html('<i class="fa fa-times-circle text-danger"></i>').removeClass('text-muted');
                    }
                }
            })
            .fail(function(jqXHR, textStatus, errorThrown) {
                $('#val_cek').addClass('is-invalid');
                $('#val_cek').removeClass('is-valid');
                $('#val_jenis').val('');
            });
    }

    function cekTotal(indexOrder) {
        let valBerat = $('#val_berat' + indexOrder).val();
        let valHargaPasar = $('#val_harga_pasar' + indexOrder).val();
        let valOngkos = $('#val_ongkos' + indexOrder).val();
        let valOngkosPutih = $('#val_ongkos_putih' + indexOrder).val();
        let valBatu = $('#val_batu' + indexOrder).val();
        let valKeramik = $('#val_keramik' + indexOrder).val();
        let valPercent = $('#val_percent' + indexOrder).val();
        let diskon = $('#diskon').val();
        if (valBerat && valHargaPasar && valOngkos && valOngkosPutih && valPercent && valKeramik) {
            let hargaAkhir = (parseFloat(valBerat) * (parseInt(valHargaPasar) + parseInt(valOngkos) + parseInt(valOngkosPutih))) + parseInt(valKeramik) + parseInt(valBatu);
            let valHargaAkhir = $('#val_harga_akhir' + indexOrder).val(hargaAkhir);
        }
        let harga_akhir_values = 0;

        $('.harga_akhir').each(function() {
            harga_akhir_values = harga_akhir_values + parseInt($(this).val());
        });

        console.log(harga_akhir_values);
        $('#total').val(parseInt(harga_akhir_values) - parseInt(diskon));
        $('#harga').text('Rp ' + number_format(parseInt(harga_akhir_values) - parseInt(diskon), 0, ',', '.'));
        setVal(indexOrder)
    }

    function number_format(number, decimals, dec_point, thousands_sep) {
        decimals = decimals !== undefined ? decimals : 0;
        dec_point = dec_point || '.';
        thousands_sep = thousands_sep || ',';
        var formatted_number = Number.parseFloat(number).toLocaleString(undefined, {
            minimumFractionDigits: decimals
            , maximumFractionDigits: decimals
        });
        if (dec_point !== '.') {
            formatted_number = formatted_number.replace('.', dec_point);
        }
        if (thousands_sep !== ',') {
            formatted_number = formatted_number.replace(',', thousands_sep);
        }
        return formatted_number;
    }
    getData();

    function getData() {

        var searchValue = $('#searchInput').val();
        // Mendapatkan CSRF token dari meta tag
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
            , data: {
                search: searchValue
            , }
            , url: '/get-data-order'
            , type: 'GET'
            , dataType: 'json'
            , success: function(response) {
                var tbody = '';
                $('#adaaja').html(response.ada)
                $('#disimpan').html(response.disimpan)
                $('#terjual').html(response.terjual)
                $.each(response.orders, function(index, value) {

                    tbody += `
                        <tr>
                            <td class="text-center text-muted small">${ index + 1}</td>
                            <td class="fw-bold text-dark">#${ value.id}</td>
                            <td class="text-end font-monospace fw-bold text-dark">Rp ${ number_format(value.total)}</td>
                            <td>${ value.name_user ?? '-'}</td>
                            <td class="text-center"><span class="badge bg-light text-dark shadow-sm border px-3 mt-1">${ value.method_payment ?? '-'}</span></td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <button type="button" class="btn btn-dark btn-sm rounded-circle shadow-sm" style="width: 28px; height: 28px; padding:0" data-bs-toggle="modal" data-bs-target="#OrderDetail-${ value.id}">
                                        <i class="fa fa-eye text-warning" style="font-size: 0.75rem"></i>
                                    </button>
                                    <a class="btn btn-light btn-sm rounded-circle shadow-sm border" style="width: 28px; height: 28px; padding:0" href="/nota/${value.id}" target="_blank">
                                        <i class="fa fa-print text-dark" style="font-size: 0.75rem"></i>
                                    </a>
                                    <a href="/cashier/delete/${value.id}" class="btn btn-light btn-sm rounded-circle shadow-sm border" style="width: 28px; height: 28px; padding:0" onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
                                        <i class="fa fa-trash text-danger" style="font-size: 0.75rem"></i>
                                    </a>
                                </div>
                                <div class="modal fade" id="OrderDetail-${ value.id}"
                                                    tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 20px">
                                                            <div class="modal-header bg-dark text-white border-0 py-3">
                                                                <h6 class="modal-title fw-bold"><i class="fa fa-info-circle text-warning me-2"></i>Detail Transaksi #${ value.id}</h6>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body p-0">
                                                                <table class="table table-gold mb-0">
                                                                    <thead class="bg-light">
                                                                        <tr>
                                                                            <th width="60">IMG</th>
                                                                            <th>Item Name</th>
                                                                            <th class="text-end">Price</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>`;
                    // Iterate over value.detail using JavaScript
                    value.detail.forEach(function(value2) {
                        tbody += `
                                                            <tr>
                                                                <td class="p-1 text-center">
                                                                    <img src="${value2.category && value2.category.image ? '/img/' + value2.category.image : '/dist/img/no-image.png'}" 
                                                                         class="rounded shadow-sm" 
                                                                         style="width: 40px; height: 40px; object-fit: cover; border: 1px solid #eee;">
                                                                </td>
                                                                <td class="small align-middle">${value2.name}</td>
                                                                <td class="text-end font-monospace small align-middle">Rp ${number_format(value2.price)}</td>
                                                            </tr>`;
                    });

                    tbody += `
                                                                    </tbody>
                                                                    <tfoot>
                                                                        <tr class="bg-light">
                                                                            <td colspan="2" class="fw-bold">Total Terbayar</td>
                                                                            <td class="text-end fw-bold font-monospace text-dark">Rp ${ number_format(value.total)}</td>
                                                                        </tr>
                                                                    </tfoot>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                        `;
                });
                tbody +=
                    `<tr class="table-dark"><td colspan="2" class="text-center fw-bold text-white">RINGKASAN HARIAN</td><td class="text-end fw-bold text-white">Rp ${number_format(response.total)}</td><td colspan="3"></td></tr>`
                // Memasukkan tbody yang dibangun ke dalam elemen dengan ID "categoryTableBody"
                $('#categoryTableBody').html(tbody);
            }
            , error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }


    getDataMember();

    function getDataMember() {
        var searchValue = $('#searchMember').val();

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
            , url: '/get-data-member'
            , type: 'GET'
            , data: {
                search: searchValue
            }
            , dataType: 'json'
            , success: function(response) {
                if (response.status) {
                    $('#name_user').val(response.data.name);
                    $('#alamat_user').val(response.data.alamat);
                    $('#telp_user').val(response.data.telp);
                } else {
                    $('#name_user').val('');
                    $('#alamat_user').val('');
                    $('#telp_user').val('');
                }
            }
            , error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    }

</script>
@endsection
