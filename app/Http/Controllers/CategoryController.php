<?php

namespace App\Http\Controllers;

use App\Category;
use App\Order;
use App\Pattern;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Response;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function getData(Request $request)
    {
        $query = Category::query();

        if ($request->input('search')) {
            $query->where('code', 'like', '%' . $request->input('search') . '%');
        }
        if ($request->input('search2')) {
            $query->where('codebaru', 'like', '%' . $request->input('search2') . '%');
        }
        if ($request->input('name')) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }
        if ($request->input('berat')) {
            $query->where('berat', 'like', '%' . $request->input('berat') . '%');
        }
        if ($request->input('level')) {
            $query->where('level', 'like', '%' . $request->input('level') . '%');
        }
        $categories = $query->get();
        $ada = $categories->where('status', 'ADA')->count();
        $disimpan = $categories->where('status', 'DISIMPAN')->count();
        $terjual = $categories->where('status', 'TERJUAL')->count();

        return Response::json(compact(['categories', 'ada', 'disimpan', 'terjual']));
    }

    public function getData2(Request $request)
    {
        $query = Order::query();

        if ($request->input('search')) {
            $query->where('name_user', 'like', '%' . $request->input('search') . '%');
        }
        $orders = $query->with(['detail.category'])->orderBy('id', 'DESC')->whereDate('created_at', 'LIKE', '%' . date("Y-m-d") . '%')->get();
        $total = $orders->sum('total');

        return Response::json(compact(['orders', 'total']));
    }
    public function data($id)
    {
        $Category = Category::with(['pattern', 'type'])->where('codebaru', $id)->where('status', 'ADA')->first();
        if (!$Category) {
            $Category = Category::with(['pattern', 'type'])->where('code', $id)->where('status', 'ADA')->first();
        }
        if ($Category) {
            $data = [
                'message' => 200,
                'data' => $Category
            ];
        } else {
            $data = [
                'message' => 400,
                'data' => null
            ];
        }
        return response()->json($data);
    }

    public function data2($id)
    {
        $Category = Category::with(['pattern', 'type'])->where('codebaru', $id)->where('status', 'TERJUAL')->first();
        if (!$Category) {
            $Category = Category::with(['pattern', 'type'])->where('code', $id)->where('status', 'TERJUAL')->first();
        }
        if ($Category) {
            $data = [
                'message' => 200,
                'data' => $Category
            ];
        } else {
            $data = [
                'message' => 400,
                'data' => null
            ];
        }
        return response()->json($data);
    }

    public function absen($Code)
    {
        $Category = Category::with(['type'])->where('code', $Code)->first();
        if ($Category) {
            $Category->absen_at = now();
            $Category->update();
            $Ready = Category::where('code', '!=', null)->where('status', 'ADA')->where('absen_at', 'LIKE', '%' . date('Y-m-d') . '%')->count();
            $NotReady = Category::where('code', '!=', null)->where('status', 'ADA')->where('absen_at', null)->count();
            $data = [
                'message' => 200,
                'status' => 'berhasil',
                'data' => $Category,
                'ready' => $Ready,
                'notready' => $NotReady,
            ];
        } else {
            $data = [
                'message' => 400,
                'status' => 'barcode tidak ada',
                'data' => null
            ];
        }
        return response()->json($data);
    }

    public function create(Request $request)
    {
        $filename = '';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path() . '/img/', $filename);
        }
        $Category = Category::create([
            'name' => $request->name,
            'berat' => $request->berat,
            'type_id' => $request->type_id,
            'pattern_id' => $request->pattern_id,
            'karat' => $request->karat,
            'code' => $request->code,
            'vendor' => $request->vendor,
            'image' => $filename,
        ]);
        Alert::toast('Berhasil menambah emas', 'success');
        return back();
    }

    public function delete($Id)
    {
        $Category = Category::find($Id);
        $Category->delete();
        Alert::toast('Berhasil menghapus emas', 'success');
        return back();
    }


    public function update($Id, Request $request)
    {
        $Category = Category::find($Id);
        $Category->name = $request->name;
        $Category->type_id = $request->type_id;
        $Category->pattern_id = $request->pattern_id;
        $Category->karat = $request->karat;
        $Category->berat = $request->berat;
        $Category->code = $request->code;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path() . '/img/', $filename);
            $Category->image = $filename;
        }
        $Category->vendor = $request->vendor;
        $Category->update();
        Alert::toast('Berhasil update category', 'success');
        return back();
    }

    public function update2(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->name = $request->name;
        $category->berat = $request->berat;
        $category->karat = $request->karat;
        $category->level = $request->level;
        $category->persen = $request->persen;
        $category->produk = $request->produk;
        $category->harga_ct = $request->harga_ct;
        $category->gw = $request->gw;
        $category->harga_jt = $request->harga_jt;
        $category->harga_ck = $request->harga_ck;
        $category->harga_jk = $request->harga_jk;
        $category->code = $request->code;
        $category->codebaru = $request->codebaru;

        $category->save();

        return response()->json(['message' => 'Data berhasil diperbarui']);
    }

    public function update3(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->name = $request->name;
        $category->berat = $request->berat;
        $category->karat = $request->karat;
        $category->tgl_beli = $request->tgl_beli;
        $category->harga_cucian = $request->harga_cucian;
        $category->level = $request->level;
        $category->grosir = $request->grosir;
        $category->tukaran = $request->tukaran;
        $category->vendor = $request->vendor;
        $category->code = $request->code;
        $category->warna = $request->warna;
        $category->persen = $request->persen;
        $category->produk = $request->produk;
        $category->codebaru = $request->codebaru;

        $category->save();

        return response()->json(['message' => 'Data berhasil diperbarui']);
    }
}
