<?php

namespace App\Http\Controllers;

use App\Category;
use App\Order;
use App\Kulakan;
use App\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class CashierController extends Controller
{
    public function index()
    {
        $Category = Category::where('name', '!=', null)->where('status', 'ADA')->get();
        $Order = Order::with(['detail'])->orderBy('id', 'DESC')->whereDate('created_at', 'LIKE', '%' . date("Y-m-d") . '%')->get();

        return view('pages.cashier', compact('Category', 'Order'));
    }

    public function kulakan()
    {
        $Kulakan = Kulakan::get();

        return view('pages.kulakan', compact('Kulakan'));
    }

    public function kulakancreate(Request $request)
    {

        Kulakan::create([
            'jenis' => $request->jenis,
            'kadar' => $request->kadar,
            'pabrik' => $request->pabrik,
            'gro_1' => $request->gro_1,
            'qty' => $request->qty,
            'gw' => $request->gw,
            'persen_gro' => $request->persen_gro,
            'berat_bersih_nw' => $request->berat_bersih_nw,
            'ld_ct' => $request->ld_ct,
            'gro_2' => $request->gro_2,
        ]);

        return redirect()->back();
    }

    public function kulakanupdate(Request $request, $id)
    {
        $kulakan = Kulakan::findOrFail($id);

        // Perbarui data kulakan
        $kulakan->update([
            'jenis' => $request->jenis,
            'kadar' => $request->kadar,
            'pabrik' => $request->pabrik,
            'gro_1' => $request->gro_1,
            'qty' => $request->qty,
            'gw' => $request->gw,
            'persen_gro' => $request->persen_gro,
            'berat_bersih_nw' => $request->berat_bersih_nw,
            'ld_ct' => $request->ld_ct,
            'gro_2' => $request->gro_2,
        ]);

        return redirect()->back();
    }

    public function kulakandelete(Request $request, $id)
    {
        $kulakan = Kulakan::findOrFail($id);

        // Perbarui data kulakan
        $kulakan->delete();

        return redirect()->back();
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
                'method_payment' => $request->method_payment,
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
                        'ongkos_putih' => $value['ongkos_putih'] ?? 0,
                        'batu' => $value['batu'] ?? 0,
                        'keramik' => $value['keramik'] ?? 0,
                        'ongkos' => $value['ongkos'] ?? 0,
                        'lain' => $value['lain'] ?? 0,
                        'percent' => $value['percent'],
                        'berat' => $value['berat'],
                        'origin_price' => $value['origin_price'],
                        'harga_pasar' => $value['harga_pasar'],
                        'seri_antam' => $value['seri_antam'] ?? null,
                    ]);
                    if ($request->type == 'penjualan') {
                        $Category->status = 'TERJUAL';
                    }else{
                        $Category->status = 'ADA';
                    }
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
            if ($Order->type = 'penjualan') {
                $Category->status = 'ADA';
            }else{
                $Category->status = 'TERJUAL';
            }
            $Category->update();
            $value->delete();
        }
        $Order->delete();
        Alert::toast('Berhasil Hapus Transaksi', 'success');
        return back();
    }
}
