<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi - Mumtaza Emas</title>
    <style>
        @page { margin: 1cm; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 11pt; color: #333; line-height: 1.4; }
        .kop-surat { width: 100%; border-bottom: 3px double #000; padding-bottom: 20px; margin-bottom: 30px; }
        .kop-surat td { vertical-align: middle; }
        .brand-name { font-size: 22pt; font-weight: bold; color: #000; text-transform: uppercase; letter-spacing: 2px; }
        .brand-sub { font-size: 10pt; color: #666; margin-top: 5px; }
        .report-title { text-align: center; margin-bottom: 30px; }
        .report-title h2 { margin: 0; font-size: 16pt; font-weight: bold; text-decoration: underline; text-transform: uppercase; }
        .report-title p { margin: 5px 0 0; color: #555; font-size: 10pt; }
        
        table.main-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        table.main-table th { background-color: #f8f9fa; border: 1px solid #000; padding: 10px; font-size: 9pt; text-transform: uppercase; text-align: left; }
        table.main-table td { border: 1px solid #000; padding: 8px 10px; vertical-align: middle; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        
        .signature-section { width: 100%; margin-top: 50px; }
        .signature-box { width: 35%; text-align: center; }
        .signature-space { height: 80px; }
        .signature-name { font-weight: bold; text-decoration: underline; }
        
        .footer { position: fixed; bottom: 0; width: 100%; font-size: 8pt; color: #999; text-align: center; border-top: 1px solid #eee; padding-top: 5px; }
    </style>
</head>
<body>
    <!-- Kop Surat Section -->
    <table class="kop-surat">
        <tr>
            <td width="70%">
                <div class="brand-name">MUMTAZA EMAS</div>
                <div class="brand-sub">PUSAT JUAL BELI EMAS BERKUALITAS & TERPERCAYA</div>
                <div class="brand-sub small">Jl. Raya Sukaresmi No. 123, Kel. Sukaresmi, Kec. Tanah Sareal, Kota Bogor</div>
            </td>
            <td width="30%" class="text-right">
                <div style="font-size: 9pt; color: #333;">
                    <strong>Telepon:</strong> (0251) 1234567<br>
                    <strong>Email:</strong> admin@mumtazaemas.com<br>
                    <strong>Website:</strong> www.mumtazaemas.com
                </div>
            </td>
        </tr>
    </table>

    <!-- Report Header -->
    <div class="report-title">
        <h2>LAPORAN REKAPITULASI TRANSAKSI</h2>
        <p>Periode: <strong>{{ date('d F Y', strtotime($Awal)) }}</strong> @if($Akhir != $Awal) s/d <strong>{{ date('d F Y', strtotime($Akhir)) }}</strong> @endif</p>
    </div>

    <!-- Main Data Table -->
    <table class="main-table">
        <thead>
            <tr>
                <th width="40" class="text-center">NO</th>
                <th>TANGGAL TRANSAKSI</th>
                <th class="text-right">TOTAL NOMINAL (IDR)</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach ($row as $value)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $value->tanggal->format('d F Y') }}</td>
                    <td class="text-right fw-bold">{{ number_format($value->total, 0, ',', '.') }}</td>
                </tr>
                @php $grandTotal += $value->total; @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #eee;">
                <td colspan="2" class="text-right fw-bold">TOTAL KESELURUHAN</td>
                <td class="text-right fw-bold" style="font-size: 13pt;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <p style="font-size: 9pt; margin-top: -20px;"><i>* Laporan ini dihasilkan secara otomatis oleh Sistem Manajemen Mumtaza Emas pada {{ date('d/m/Y H:i') }}</i></p>

    <!-- Signatures -->
    <table class="signature-section">
        <tr>
            <td width="10%"></td>
            <td class="signature-box">
                <p>Dicetak Oleh,</p>
                <div class="signature-space"></div>
                <p class="signature-name">( {{ Auth::user()->name }} )</p>
                <p style="font-size: 9pt; margin-top: -10px;">Administrator</p>
            </td>
            <td width="10%"></td>
            <td class="signature-box">
                <p>Mengetahui,</p>
                <div class="signature-space"></div>
                <p class="signature-name">( ........................................ )</p>
                <p style="font-size: 9pt; margin-top: -10px;">Pimpinan Mumtaza Emas</p>
            </td>
            <td width="10%"></td>
        </tr>
    </table>

    <div class="footer">
        Halaman 1 dari 1 - Dokumen Asli Mumtaza Emas
    </div>
</body>
</html>
