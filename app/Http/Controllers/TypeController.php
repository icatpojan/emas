<?php

namespace App\Http\Controllers;

use App\Type;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class TypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $Type = Type::get();
        return view('pages.type', compact('Type'));
    }

    public function create(Request $request)
    {
        $Type = Type::create([
            'name' => $request->name,
        ]);
        Alert::toast('Berhasil menambah type', 'success');
        return back();
    }

    public function delete($Id)
    {
        $Type = Type::find($Id);
        $Type->delete();
        Alert::toast('Berhasil menghapus type', 'success');
        return back();
    }


    public function update($Id, Request $request)
    {
        $Type = Type::find($Id);
        $Type->name = $request->name;
        $Type->update();
        Alert::toast('Berhasil update type', 'success');
        return back();
    }
}
