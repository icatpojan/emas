<?php

namespace App\Http\Controllers;

use App\Finance;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class FinanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $Finance = Finance::orderBy('id', 'DESC')->paginate(10);
        return view('pages.finance', compact('Finance'));
    }

    public function create(Request $request)
    {
        $filename = 'null';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path() . '/img/finance/', $filename);
        }
        $latestRecord = Finance::latest()->first();
        if (!$latestRecord) {
            $latestRecordsaldo = 0;
        } else {
            $latestRecordsaldo = $latestRecord->saldo;
        }
        if ($request->type == 'in') {
            $saldo = $request->value + $latestRecordsaldo;
        } else {
            $saldo = $latestRecordsaldo - $request->value;
        }
        $Finance = Finance::create([
            'value' => $request->value,
            'keterangan' => $request->keterangan,
            'type' => $request->type,
            'saldo' => $saldo,
            'image' => $filename,
            'created_at' => now(),
        ]);
        Alert::toast('Berhasil mencatat keuangan', 'success');
        return back();
    }

    public function delete($Id)
    {
        $Finance = Finance::find($Id);
        $Finance->delete();
        Alert::toast('Berhasil menghapus Catatan', 'success');
        return back();
    }
}
