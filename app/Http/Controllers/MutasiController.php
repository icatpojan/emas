<?php

namespace App\Http\Controllers;

use App\Category;
use App\Pattern;
use App\Type;
use Illuminate\Http\Request;

class MutasiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $Pattern = Pattern::get();
        $Type = Type::get();
        $Pattern = Pattern::get();
        $Code = '';
        if ($request->status) {
            $Category = Category::orderBy('created_at', 'DESC')->where('status', 'TERJUAL');
        } else {
            $Category = Category::orderBy('created_at', 'DESC')->where('status', 'ADA');
        }
        if ($request->code) {
            $Category->where('code', 'LIKE' , '%' .  $request->code . '%');
            $Category->orwhere('codebaru', 'LIKE' , '%' .  $request->code . '%');
            $Code = $request->code;
        }
        if ($request->berat) {
            $Category->where('berat', 'LIKE', '%' .  $request->berat . '%');
            $berat = $request->berat;
        }
        if ($request->karat) {
            $Category->where('karat', 'LIKE', '%' .  $request->karat . '%');
            $karat = $request->karat;
        }

        if ($request->type_id) {
            $Category->where('type_id', $request->type_id);
            $type_id = $request->type_id;
        }
        if ($request->rak) {
            $Category->where('rak', 'LIKE','%'. $request->code .'%');
        }

        $Jumlah = $Category->count();
        $Category = $Category->paginate(7);
        $Ready = Category::where('code', '!=', null)->where('status', 'ADA')->where('absen_at', 'LIKE', '%' . date('Y-m-d') . '%')->count();
        $NotReady = Category::where('code', '!=', null)->where('status', 'ADA')->where('absen_at', null)->count();

        return view('pages.mutasi4', compact('Pattern', 'Category', 'Type', 'Jumlah', 'Pattern', 'Ready', 'NotReady','Code'));
    }

    public function index2(Request $request)
    {
        $Pattern = Pattern::get();
        $Type = Type::get();
        $Pattern = Pattern::get();
        $Code = '';
        if ($request->status) {
            $Category = Category::orderBy('created_at', 'DESC')->where('status', 'TERJUAL');
        } else {
            $Category = Category::orderBy('created_at', 'DESC')->where('status', 'ADA');
        }
        if ($request->code) {
            $Category->where('code', 'LIKE', '%' .  $request->code . '%');
            $Code = $request->code;
        }
        if ($request->rak) {
            $Category->where('rak', 'LIKE', '%' . $request->code . '%');
        }

        $Jumlah = $Category->count();
        $Category = $Category->get();
        $Ready = Category::where('code', '!=', null)->where('status', 'ADA')->where('absen_at', 'LIKE', '%' . date('Y-m-d') . '%')->count();
        $NotReady = Category::where('code', '!=', null)->where('status', 'ADA')->where('absen_at', null)->count();

        return view('pages.mutasi2', compact('Pattern', 'Category', 'Type', 'Jumlah', 'Pattern', 'Ready', 'NotReady', 'Code'));
    }

    public function index3(Request $request)
    {
        $Pattern = Pattern::get();
        $Type = Type::get();
        $Pattern = Pattern::get();
        $Code = '';
        if ($request->status) {
            $Category = Category::orderBy('created_at', 'DESC')->where('status', 'TERJUAL');
        } else {
            $Category = Category::orderBy('created_at', 'DESC')->where('status', 'ADA');
        }
        if ($request->code) {
            $Category->where('code', 'LIKE', '%' .  $request->code . '%');
            $Code = $request->code;
        }
        if ($request->rak) {
            $Category->where('rak', 'LIKE', '%' . $request->code . '%');
        }

        $Jumlah = $Category->count();
        $Category = $Category->get();
        $Ready = Category::where('code', '!=', null)->where('status', 'ADA')->where('absen_at', 'LIKE', '%' . date('Y-m-d') . '%')->count();
        $NotReady = Category::where('code', '!=', null)->where('status', 'ADA')->where('absen_at', null)->count();

        return view('pages.mutasi3', compact('Pattern', 'Category', 'Type', 'Jumlah', 'Pattern', 'Ready', 'NotReady', 'Code'));
    }


    public function index4(Request $request)
    {
        $Pattern = Pattern::get();
        $Type = Type::get();
        $Pattern = Pattern::get();
        $Code = '';
        if ($request->status) {
            $Category = Category::orderBy('created_at', 'DESC')->where('status', 'TERJUAL');
        } else {
            $Category = Category::orderBy('created_at', 'DESC')->where('status', 'ADA');
        }
        if ($request->code) {
            $Category->where('code', 'LIKE', '%' .  $request->code . '%');
            $Category->orwhere('codebaru', 'LIKE', '%' .  $request->code . '%');
            $Code = $request->code;
        }
        if ($request->berat) {
            $Category->where('berat', 'LIKE', '%' .  $request->berat . '%');
            $berat = $request->berat;
        }
        if ($request->rak) {
            $Category->where('rak', 'LIKE', '%' . $request->code . '%');
        }

        $Jumlah = $Category->count();
        $Category = $Category->paginate(7);
        $Ready = Category::where('code', '!=', null)->where('status', 'ADA')->where('absen_at', 'LIKE', '%' . date('Y-m-d') . '%')->count();
        $NotReady = Category::where('code', '!=', null)->where('status', 'ADA')->where('absen_at', null)->count();

        return view('pages.mutasi4', compact('Pattern', 'Category', 'Type', 'Jumlah', 'Pattern', 'Ready', 'NotReady', 'Code'));
    }

    public function absen(Request $request)
    {
        $Ready = Category::where('code', '!=', null)->where('status', 'ADA')->where('absen_at', 'LIKE', '%' . date('Y-m-d') . '%')->paginate(10);
        $NotReady = Category::where('code', '!=', null)->where('status', 'ADA')->where('absen_at', null)->paginate(10);
        return view('pages.absen', compact('Ready', 'NotReady'));
    }
}
