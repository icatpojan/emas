<!DOCTYPE html>
<html lang="en">

<head>
    <title>TOKO EMAS MUMTAZA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
    <style>
        @page {
            margin: 0px;
        }

        p {
            margin: 0px;
        }
    </style>
</head>

<body style="background: rgb(255, 255, 218)">
    <div class="card" style="background: rgb(255, 255, 218);border-bottom:0px">
        <div class="card-body">
            <table style="width: 100%">
                <tbody>
                    <tr>
                        <td class="text-center" style="width: 30%">
                            <h3 class="mb-0">
                                TOKO EMAS
                            </h3>
                            <h1 class="mt-0 text-danger">
                                "MUMTAZA"
                            </h1>
                            <p>Pasar Reni Jaya Baru, Tangerang Selatan</p>
                            <p class="mb-0">+6285600267104 - fax 38129749</p>
                            <hr class="mb-0 mt-0">
                            <p>NPWP : 66.581.757.3-034.000</p>
                        </td>
                        <td class="" style="width: 30%">
                            <h1 class="text-white"></h1>
                        </td>
                        <td class="text-start" style="width: 35%">
                            <div class="row mb-0">
                                <div class="col">
                                    Tangerang selatan
                                </div>
                                <div class="col text-right">
                                    <button class="btn btn-secondary btn-sm"><b>ASLI</b></button>
                                </div>
                            </div>
                            <p>Kepada Yth :</p>
                            <p>Nama :</p>
                            <hr class="mb-0 mt-0">
                            <p>Alamat :</p>
                            <br>
                            <hr>
                        </td>
                        <td class="text-start" style="width: 5%">
                        </td>
                    </tr>
                </tbody>
            </table>
            <table style="width: 100%" class="mt-5">
                <tr>
                    <td class="" style="width: 40%">
                        ***Barang paku dan jarum tidak dapat ditukar atau dijual kembali
                    </td>
                    <td class="" style="width: 20%">

                    </td>
                    <td class="" style="width: 35%">
                        NJ/123/21312142
                    </td>
                    <td class="text-start" style="width: 5%">
                    </td>
                </tr>
            </table>
            <div class="table-responsive text-center">
                <table class="table table-bordered rounded">
                    <thead class="table-sm" style="border-radius: 10px">
                        <tr>
                            <td>NO</td>
                            <td>QTY</td>
                            <td>BARCODE</td>
                            <td>BERAT</td>
                            <td>KARAT</td>
                            <td>HARGA</td>
                            <td>ONGKOS</td>
                            <td>BATU</td>
                            <td>KERAMIK</td>
                            <td>SUBTOTAL</td>
                            <td class="text-start" style="width: 2% ;border-top:0;border-right:0;border-bottom:0;">
                            </td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($Detail as $value)
                            <tr>
                                <td>NO</td>
                                <td>1</td>
                                <td>
                                    <center>
                                        {!! DNS1D::getBarcodeHTML($value->id, 'CODABAR') !!}
                                    </center>
                                </td>
                                <td>{{ number_format($value->berat) }}</td>
                                <td>{{ number_format($value->karat) }}</td>
                                <td>{{ number_format($value->harga_pasar) }}</td>
                                <td>{{ number_format($value->ongkos) }}</td>
                                <td>{{ number_format($value->batu) }}</td>
                                <td>{{ number_format($value->keramik) }}</td>
                                <td>{{ number_format($value->price) }}</td>
                                <td class="text-start" style="width: 2% ; border-top:0;border-right:0;border-bottom:0;">
                            </tr>
                        @endforeach
                        <tr>
                            <td class="text-left" colspan="8" style="border-bottom:0;border-left:0">

                            </td>
                            <td>DISKON</td>
                            <td>{{ number_format($Order->diskon) }}</td>
                            <td style="border-top:0;border-right:0;border-bottom:0;"></td>
                        </tr>
                        <tr>
                            <td class="text-left" colspan="6" style="border-bottom:0;border-left:0">
                                keterangan :</td>
                            <td>TOTAL</td>
                            <td>{{ number_format($Order->total) }}</td>
                            <td style="border-top:0;border-right:0;border-bottom:0;"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <table style="width: 100%" class="">
                <tr>
                    <td style="width: 50%" class="text-center">
                        <small class="text-danger text-start">
                            jual barang harus membawa nota ini dean menurut harga pasar dengan
                            dipotong ongkos tukang barang yang sudah dibeli harap periksa pada toko lain bila dalam1
                            hari tidak dikembalikan berarti sudah setuju dengan berat dan karatnya. terima kasih atas
                            kepercayaan anda pada toko kami
                        </small>
                        <br>
                        <button class="btn btn-secondary mt-2"><b>BERAT SUDAH DIPERIKSA</b></button>
                    </td>
                    <td style="width: 20%"></td>
                    <td style="width: 25%" class="text-end">
                        <small>Printed : 1</small>
                        &nbsp;
                        &nbsp;
                        &nbsp;
                        &nbsp;
                        &nbsp;
                        &nbsp;
                        &nbsp;
                        &nbsp;
                        &nbsp;
                        <small>{{ date('d M Y') }}</small>
                        <center>
                            {!! DNS2D::getBarcodeHTML('https://emas.tokomumtaza.com/nota/' . $Order->id, 'QRCODE', 3, 3) !!}
                        </center>
                    </td>
                    <td style="width: 5%" class="text-end">
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>

</html>
