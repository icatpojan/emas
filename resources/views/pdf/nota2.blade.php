<!DOCTYPE html>
<html lang="en">

<head>
    <title>Jual Beli Emas & Perhiasan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
    <style>
        @page {
            margin: 0px;
        }

        p {
            margin: 0px;
        }

        .table-bordered td,
        .table-bordered th {
            border: 1px solid black;
        }

        body {
            font-size: 13px;
        }
    </style>
</head>

<body style="">
    <div class="card" style="border-bottom:0px">
        <div class="card-body pt-0">
            <table style="width: 100%">
                <tbody>
                    <tr>
                        <td class="text-center" style="width: 35%">
                            <div class="d-flex no-wrap">
                                <img src="{{ asset('img/logodimas12.png') }}" alt width="100">
                                <h4 class="pt-25 pb-0 mb-0 mt-0 text-dark" style="color:black">
                                    JUAL BELI EMAS & PERHIASAN
                                </h4>
                            </div>
                            <div class="" style="margin-left:100px;margin-top:-40px;">
                                <h4 class="pt-25 pb-0 mb-0 mt-0 text-dark" style="color:black">
                                    DINAR ACPRIDAN
                                </h4>
                            <p>Ruko Boulevard Villa Dago Blok A-1B
                                Pamulang</p>
                            <p class="mb-0">+6281297162028</p>
                            <hr class="mb-0 mt-0 text-dark" style="color:black">
                            <p>NPWP : 25.429.519.9.-034.000</p>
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
                            <p>Nama :{{$Order->name_user ?? ''}}</p>
                            <p>KTP :{{$Order->ktp ?? ''}}</p>
                            <p>Telpon :{{$Order->telp ?? ''}}</p>
                            <hr class="mb-0 mt-0">
                            <p>Alamat :</p>
                            <br>
                            {{$Order->alamat ?? ''}}
                            <hr>
                        </td>
                        <td class="text-start" style="width: 5%">
                        </td>
                    </tr>
                </tbody>
            </table>
            {{-- <table style="width: 100%" class="mt-5">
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
            </table> --}}

            <div class="table-responsive text-center">
                <table class="table table-bordered rounded table-sm mb-0">
                    <thead class="table-sm">
                        <tr>
                            <td style="border:2px solid black">NO</td>
                            <td style="border:2px solid black">QTY</td>
                            <td style="border:2px solid black">JENIS</td>
                            <td style="border:2px solid black">BARCODE</td>
                            <td style="border:2px solid black">KARAT</td>
                            <td style="border:2px solid black">BERAT</td>
                            <td style="border:2px solid black">HARGA JUAL</td>
                            <td style="border:2px solid black">POTONGAN</td>
                            <td style="border:2px solid black">LAIN-LAIN</td>
                            <td style="border:2px solid black">BUY BACK</td>
                            <td style="border:2px solid black">SERI ANTAM</td>
                            <td style="border:2px solid black">SUBTOTAL</td>
                            <td class="text-start" style="width: 2% ;border-top:0;border-right:0;border-bottom:0;">
                            </td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $ongkos = 0; ?>
                        @foreach ($Detail as $value)
                            <tr>
                                <td style="border:2px solid black">{{ $loop->iteration }}</td>
                                <td style="border:2px solid black">1</td>
                                <td style="border:2px solid black">{{ $value->name }}</td>
                                <td style="border:2px solid black">
                                    <center>
                                        @if ($value->category)
                                            <?php $generator = new Picqer\Barcode\BarcodeGeneratorPNG(); ?>
                                            <img
                                                src="data:image/png;base64,{{ base64_encode($generator->getBarcode($value->category->code, $generator::TYPE_CODE_128, 1, 20)) }}">
                                            {{-- <br><small>{{ $value->category->code }}</small> --}}
                                        @endif
                                        <br>
                                        <small>{{ !$value->category->codebaru || $value->category->codebaru == 0 ? $value->category->code : $value->category->codebaru }}</small>
                                    </center>
                                </td>
                                <td style="border:2px solid black">{{ $value->category->karat }}</td>
                                <td style="border:2px solid black">{{ $value->berat }}</td>
                                <td style="border:2px solid black">{{ $value->harga_jual ?? 0 }}</td>
                                <td style="border:2px solid black">{{ $value->ongkos }}</td>
                                <td style="border:2px solid black">{{ $value->lain }}</td>
                                <td style="border:2px solid black">{{ $value->harga_pasar }}</td>
                                <td style="border:2px solid black">{{ $value->seri_antam ?? '' }}</td>
                                <td style="border:2px solid black">{{ intval($value->price) - intval($value->ongkos) * intval($value->berat) }}</td>
                                <td class="text-start" style="width: 2% ; border-top:0;border-right:0;border-bottom:0;">
                            </tr>
                            <?php $ongkos = intval($ongkos) + intval($value->ongkos); ?>
                        @endforeach
                        <tr>
                            <td class="text-left" colspan="10" style="border-bottom:0;border-left:0;border-top:0">
                            </td>
                            <td style="border:2px solid black">DISKON</td>
                            <td style="border:2px solid black">{{ number_format($Order->diskon) }}</td>
                            <td style="border-top:0;border-right:0;border-bottom:0;"></td>
                        </tr>
                        <tr>
                            <td class="text-left" colspan="10" style="border-bottom:0;border-left:0;border-top:0">
                                keterangan :</td>
                            <td style="border:2px solid black">TOTAL</td>
                            <td style="border:2px solid black">{{ number_format($Order->total) }}</td>
                            <td style="border-top:0;border-right:0;border-bottom:0;"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <table style="width: 100%" class="">
                <tr>
                    <td style="width: 50%" class="">
                        <small class="text-start">
                            <b>
                                <ul>
                                    <li class="text-start">Jual barang harus membawa nota ini dan dibeli sesuai dengan
                                        harga pasar dengan dikurangi ongkos tukang</li>
                                    <li>Barang yang sudah dibeli harap periksa kembali pada toko lain, bila dalam 1 hari
                                        tidak dikembalikan, berarti sudah setuju dengan kadarnya</li>
                                    <li>Berat sudah ditimbang dihadapan pembeli</li>
                                    <li>Terima kasih atas kepercayaan anda pada toko kami</li>
                                </ul>
                            </b>
                        </small>
                        <div class="text-center">
                            <button class="btn btn-secondary mt-2"><b>BERAT SUDAH DIPERIKSA</b></button>
                        </div>
                    </td>
                    <td style="width: 20%"></td>
                    <td style="width: 25%">
                        <small>Printed : 1</small>
                        &nbsp;
                        &nbsp;
                        &nbsp;
                        &nbsp;
                        &nbsp;
                        <small>{{ date('d M Y') }}</small>
                        {!! DNS2D::getBarcodeHTML('https://emas.tokomumtaza.com/nota/' . $Order->id, 'QRCODE', 3, 3) !!}
                        <small>{{ $Order->type }}</small>
                        &nbsp;
                        &nbsp;
                        &nbsp;
                        &nbsp;
                        &nbsp;
                        <small>{{ $Order->created_at->format('d M Y') }}</small>
                    </td>
                    <td style="width: 5%" class="text-end">
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>

</html>
