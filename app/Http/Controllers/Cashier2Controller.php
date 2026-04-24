<?php

namespace App\Http\Controllers;

use App\Category;
use App\Order;
use App\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class Cashier2Controller extends Controller
{
    public function index()
    {
        $Category = Category::where('name', '!=', null)->where('status', 'ADA')->get();
        $Order = Order::with(['detail.category'])->orderBy('id', 'DESC')->whereDate('created_at', 'LIKE', '%' . date("Y-m-d") . '%')->get();

        return view('pages.cashier2', compact('Category', 'Order'));
    }

    public function create(Request $request)
    {
        if ($request->total > 0) {
            $order = Order::create([
                'total' => $request->total,
                'name_user' => $request->name_user,
                'member_id' => $request->id_member,
                'alamat' => $request->alamat,
                'telp' => $request->telp,
                'ktp' => $request->ktp,
                'type' => $request->type,
                'diskon' => $request->diskon,
                'created_by' => Auth::id()
            ]);

            foreach ($request->gold as $key => $value) {
                $Category = Category::where('codebaru', $value['category_id'])->first();
                if (!$Category) {
                    $Category = Category::where('code', $value['category_id'])->first();
                }
                if ($Category) {
                    OrderDetail::create([
                        'order_id' => $order->id,
                        'category_id' => $Category->id,
                        'name' => $Category->name,
                        'price' => $value['harga_akhir'],
                        'ongkos' => $value['ongkos'],
                        'percent' => $value['percent'],
                        'berat' => $value['berat'],
                        'origin_price' => $value['origin_price'],
                        'harga_pasar' => $value['harga_pasar'],
                        'harga_jual' => $value['harga_jual'],
                        'seri_antam' => $value['seri_antam'] ?? null,
                    ]);
                    $Category->status = 'TERJUAL';
                    $Category->karat = $value['karat'];
                    $Category->berat = $value['berat'];
                    $Category->sold_date = now();
                    $Category->update();
                }
            }
            Alert::toast('Berhasil Submit', 'success');
            return back();
        } else {
            Alert::toast('Tolong masukan data', 'error');
            return back();
        }
    }

    public function destroy($id)
    {
        $Order = Order::where('id', $id)->first();
        $OrderDetail = OrderDetail::where('order_id', $id)->get();
        foreach ($OrderDetail as $key => $value) {
            $Category = Category::where('id', $value->category_id)->first();
            $Category->status = 'ADA';
            $Category->update();
            $value->delete();
        }
        $Order->delete();
        Alert::toast('Berhasil Hapus Transaksi', 'success');
        return back();
    }
}
