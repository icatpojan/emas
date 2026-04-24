<?php

namespace App\Http\Controllers;

use App\Order;
use App\OrderDetail;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\Request;


class NotaController extends Controller
{
    public function generate($id)
    {
        $Order = Order::where('id', $id)->first();
        if (!$Order) {
            return 'data yang anda cari tidak ada';
        }
        $Detail = OrderDetail::with(['category'])->where('order_id', $id)->get();
        if ($Order->type == 'penjualan') {
            return view('pdf.nota', compact('Order', 'Detail'));
        } else {
            return view('pdf.nota2', compact('Order', 'Detail'));
        }
        // $customPaper = array(0, 0, 190, 350);
        $pdf = PDF::loadview('nota', compact('Order', 'Detail'))->setPaper('A4', 'portrait');
        return $pdf->stream();
    }
}
