<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
        integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
</head>

<body>
    <style>
        .barcode-container {
            display: inline-block;
            white-space: nowrap;
            margin-right: 10px;
            margin-top: 10px;
        }

        .barcode-container img {
            display: block;
            margin: 0 auto;
            width: 80px;
        }

        .barcode-container span {
            display: block;
            text-align: center;
            font-size: 12px;
        }
    </style>

    <?php $generator = new Picqer\Barcode\BarcodeGeneratorPNG(); ?>
    <?php
    $jenis = ['K', 'C', 'GL', 'L', 'A', 'GB', 'GK'];
    $kadar = ['6', '8', '9', '16', '17'];
    ?>
    <div class="row">
        @foreach ($Category as $key => $value)
            {{-- @for ($i = 1; $i < 50; $i++)
                @foreach ($kadar as $karat)
                    @php
                        $formattedNumber = str_pad($i, 3, '0', STR_PAD_LEFT);
                        $barcodeData = $value . 'K' . $karat . $formattedNumber;
                    @endphp --}}
                    <div class="col-md-3">
                        <div class="barcode-container d-flex justify-content-between"
                            style="background: white;border:green 5px solid;padding:4px;border-bottom:none;">
                            <div>
                                <img class="mt-1"
                                    src="data:image/png;base64,{{ base64_encode($generator->getBarcode($value->codebaru, $generator::TYPE_CODE_128)) }}">
                                <span>{{ $value->codebaru }}</span>
                            </div>
                            <div style="float: right">
                                <span><b>{{$value->karat == "8k" ? '8K': $value->karat}} / {{$value->berat}} gram</b></span>
                                <span><b>{{$value->level ? $value->level : ""}}</b></span>
                            </div>
                        </div>
                        <div class="" style="background: green;margin-right:10px;color:white">
                            <center>
                                <small>
                                    <b>
                                        Dinar &nbsp&nbsp&nbsp&nbsp Acpridan
                                    </b>
                                </small>
                            </center>
                        </div>
                    </div>
                {{-- @endforeach
            @endfor --}}
        @endforeach
    </div>
    <br>
    <br>
    <br>
    <br>
    {{-- @foreach ($jenis as $key => $value)
        @for ($i = 1; $i < 50; $i++)
            @foreach ($kadar as $karat)
                <div class="barcode-container">
                    @php
                        $formattedNumber = str_pad($i, 3, '0', STR_PAD_LEFT);
                        $barcodeData = $value . 'P' . $karat . $formattedNumber;
                    @endphp
                    <img
                        src="data:image/png;base64,{{ base64_encode($generator->getBarcode($barcodeData, $generator::TYPE_CODE_128)) }}">
                    <span>{{ $barcodeData }}</span>
                </div>
            @endforeach
        @endfor
    @endforeach --}}


</body>

</html>
