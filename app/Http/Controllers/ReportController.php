<?php

namespace App\Http\Controllers;

use App\Category;
use App\Order;
use App\Sampah;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as PDF;

class ReportController extends Controller
{
    public function index()
    {
        $Category = Category::where('name', '!=', null)->where('status', 'ADA')->get();
        $Order = Order::orderBy('created_at', 'DESC')->where('type','penjualan')->get()->groupBy(function ($item) {
            return $item->created_at->format('F Y');
        });
        $Order2 = Order::orderBy('created_at', 'DESC')->where('type','pembelian')->get()->groupBy(function ($item) {
            return $item->created_at->format('F Y');
        });
        $Sisa = Category::with(['type'])->where('status', 'ADA')->get()->groupBy(function ($item) {
            return $item->type_id;
        });
        $Terjual = Category::with(['type'])->where('status', 'TERJUAL')->get()->groupBy(function ($item) {
            return $item->type_id;
        });

        $KaratSisa = Category::where('status', 'ADA')
            ->selectRaw('karat, SUM(CAST(berat AS DECIMAL(10,2))) as total_berat, COUNT(*) as qty')
            ->groupBy('karat')
            ->get();

        $KaratTerjual = Category::where('status', 'TERJUAL')
            ->selectRaw('karat, SUM(CAST(berat AS DECIMAL(10,2))) as total_berat, COUNT(*) as qty')
            ->groupBy('karat')
            ->get();
        
        return view('pages.report', compact('Terjual','Category', 'Order', 'Order2', 'Sisa', 'KaratSisa', 'KaratTerjual'));
    }

    public function day()
    {
        $Order = Order::with(['detail'])->orderBy('id', 'DESC')->whereDate('created_at', 'LIKE', '%' . date("Y-m-d") . '%')->get();
        $In = Category::whereDate('created_at', 'LIKE', '%' . date("Y-m-d") . '%')->get();
        $Out = Category::whereDate('sold_date', 'LIKE', '%' . date("Y-m-d") . '%')->get();
        $Sisa = Category::with(['type'])->where('status', 'ADA')->get()->groupBy(function ($item) {
            return $item->type_id;
        });
        return view('pages.reportday', compact('Order', 'In', 'Out', 'Sisa'));
    }

    public function search(Request $request)
    {
        if ($request->awal && $request->akhir && $request->awal != $request->akhir) {
            $tanggal_akhir = date('Y-m-d', strtotime("+1 day", strtotime($request->akhir)));
            $Order = Order::where('type','penjualan')->with(['detail'])->whereBetween('created_at', [$request->awal, $tanggal_akhir])->orderBy('created_at', 'DESC')->get();
            $Order2 = Order::where('type', 'pembelian')->with(['detail'])->whereBetween('created_at', [$request->awal, $tanggal_akhir])->orderBy('created_at', 'DESC')->get();
        } else {
            $Order = Order::where('type', 'penjualan')->with(['detail'])->where('created_at', 'LIKE', '%' . $request->awal . '%')->orderBy('created_at', 'DESC')->get();
            $Order2 = Order::where('type', 'pembelian')->with(['detail'])->where('created_at', 'LIKE', '%' . $request->awal . '%')->orderBy('created_at', 'DESC')->get();
        }

        $detail = [];
        foreach ($Order as $key => $value) {
            foreach ($value->detail as  $value2) {
                $detail[] = $value2->category_id;
            }
        }

        $detail2 = [];
        foreach ($Order2 as $key => $value) {
            foreach ($value->detail as  $value2) {
                $detail2[] = $value2->category_id;
            }
        }

        $Category = Category::whereIn('id', $detail)->orderBy('id', 'DESC')->get();
        $Category2 = Category::whereIn('id', $detail2)->orderBy('id', 'DESC')->get();
        $Pemasukan = $Order->sum('total');
        $Pengeluaran = $Order2->sum('total');
        $Awal = $request->awal;
        $Akhir = $request->akhir;
        $no = 0;
        $data = [];
        $debit = 0;
        $total_debit = 0;
        $row = [];
        $row = array();
        while (strtotime($request->awal) <= strtotime($request->akhir)) {
            $tanggal = $request->awal;
            $request->awal = date('Y-m-d', strtotime("+1 day", strtotime($request->awal)));

            $total = Order::where('type','penjualan')->where('created_at', 'LIKE', "$tanggal%")->sum('total');
            $total2 = Order::where('type','pembelian')->where('created_at', 'LIKE', "$tanggal%")->sum('total');


            $row = Sampah::create([
                'tanggal' => $tanggal,
                'total' => $total,
                'total2' => $total2,
            ]);
        }
        $row = Sampah::all();
        foreach ($row as $Data) {
            $del = Sampah::find($Data->id);
            $del->delete();
        }
        return view('pages.searchreport', compact('Pengeluaran','row', 'Order', 'Order2',  'Awal', 'Akhir', 'Pemasukan','Category', 'Category2'));
    }

    public function print(Request $request)
    {
        if ($request->awal && $request->akhir && $request->awal != $request->akhir) {
            $tanggal_akhir = date('Y-m-d', strtotime("+1 day", strtotime($request->akhir)));
            $Order = Order::whereBetween('created_at', [$request->awal, $tanggal_akhir])->orderBy('created_at', 'DESC')->get();
        } else {
            $Order = Order::where('created_at', 'LIKE', '%' . $request->awal . '%')->orderBy('created_at', 'DESC')->get();
        }
        $Pemasukan = $Order->sum('total');
        $Awal = $request->awal;
        $Akhir = $request->akhir;
        $no = 0;
        $data = [];
        $debit = 0;
        $total_debit = 0;
        $row = [];
        $row = array();
        while (strtotime($request->awal) <= strtotime($request->akhir)) {
            $tanggal = $request->awal;
            $request->awal = date('Y-m-d', strtotime("+1 day", strtotime($request->awal)));

            $total = Order::where('created_at', 'LIKE', "$tanggal%")->sum('total');


            $row = Sampah::create([
                'tanggal' => $tanggal,
                'total' => $total,
            ]);
        }
        $row = Sampah::all();
        foreach ($row as $Data) {
            $del = Sampah::find($Data->id);
            $del->delete();
        }
        $customPaper = array(0, 0, 950, 500);
        return view('pdf.income', compact('row', 'Order',  'Awal', 'Akhir', 'Pemasukan'));
        $pdf = PDF::loadview('pdf.income', compact('row', 'Order',  'Awal', 'Akhir', 'Pemasukan'))->setPaper($customPaper);
        return $pdf->stream();
    }
}
