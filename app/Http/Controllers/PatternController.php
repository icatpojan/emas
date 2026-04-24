<?php

namespace App\Http\Controllers;

use App\Pattern;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PatternController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $Pattern = Pattern::get();
        return view('pages.type', compact('Pattern'));
    }

    public function create(Request $request)
    {
        $Pattern = Pattern::create([
            'name' => $request->name,
            'price' => $request->price,
            'kadar' => $request->kadar,
            'percent' => $request->percent,
        ]);
        Alert::toast('Berhasil menambah type', 'success');
        return back();
    }

    public function delete($Id)
    {
        $Pattern = Pattern::find($Id);
        $Pattern->delete();
        Alert::toast('Berhasil menghapus type', 'success');
        return back();
    }

    public function update($Id, Request $request)
    {
        $Pattern = Pattern::all();
        Pattern::where('id', $Id)->update([
            'name' => $request->name,
            'price' => $request->price,
            'kadar' => $request->kadar,
            'percent' => $request->percent,
        ]);
        foreach ($Pattern as $key => $value) {
            Pattern::where('id', $value->id)->update([
                'price' => $request->price,
            ]);
        }
        Alert::toast('Berhasil update kategori ' . $request->name, 'success');
        return back();
    }
}
