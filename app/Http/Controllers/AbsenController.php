<?php

namespace App\Http\Controllers;

use App\AbsenUser;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsenController extends Controller
{
    public function index()
    {
        $Absen = AbsenUser::latest()->paginate(10);
        return view('pages.absen-user', compact('Absen'));
    }

    public function checkin(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');
        try {
            if (!$request->lat || !$request->lng) {
                $request->lat = '-6.3431748';
                $request->lng = '106.7191453';
                // alert()->error('izinkan lokasi', 'tolong izinkan lokasi untuk absen');
                // return back();
            }
            $Absen = AbsenUser::where('user_id', Auth::id())->where('tanggal', date('Y-m-d'))->first();
            if (!$Absen) {
                $Absen = AbsenUser::create([
                    'status'    => '0',
                    'tanggal'   => date('Y-m-d'),
                    'user_id'   => Auth::id()
                ]);

                $data['jam_masuk']  = date('H:i:s');
                $data['tanggal']    = date('Y-m-d');
                $data['lat']    = $request->lat;
                $data['lng']    = $request->lng;
                $data['user_id']    = Auth::id();
                $data['status'] = 1;
                $Absen->update($data);
                alert()->success('Terima kasih', 'sudah berhasil absen');
                return back();
            } else {
                alert()->error('sudahlah', 'anda sudah absen hey');
                return back();
            }
        } catch (\Throwable $th) {
            alert()->error('Gagal', 'anda tidak bisa absen');
            return back();
        }
    }

    public function checkout(Request $request)
    {
        $kehadiran = AbsenUser::where('user_id', Auth::id())->where('tanggal', date('Y-m-d'))->first();
        if ($kehadiran == null || $kehadiran->jam_masuk == null) {
            alert()->error('ErrorAlert', 'masuk dulu baru absen pulang bos');
            return back();
        }
        if ($kehadiran->jam_keluar != null) {
            alert()->error('ErrorAlert', 'absen pulang sekali aja kali');
            return back();
        }

        $data['jam_keluar'] = date('H:i:s');
        $kehadiran->update($data);
        alert()->success('SuccessAlert', 'silakan pulang hey');
        return back();
    }

    public function location($id)
    {
        $Absen = AbsenUser::where('id', $id)->first();
        $lat = $Absen->lat;
        $lng = $Absen->lng;
        $lat1 = -6.3429218845921636;
        $lon1 = 106.71925371688451;
        $lat2 = $lat;
        $lon2 = $lng;
        $theta = $lon1 - $lon2;
        $miles = (sin(deg2rad($lat1)) * sin(deg2rad($lat2))) + (cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta)));
        $miles = acos($miles);
        $miles = rad2deg($miles);
        $miles = $miles * 60 * 1.1515;
        $feet = $miles * 5280;
        $yards = $feet / 3;
        $kilometers = $miles * 1.609344;
        $meters = round($kilometers * 1000);

        return view('location', compact('lat', 'lng', 'meters'));
    }

    public function search(Request $request)
    {
        if ($request->awal && $request->akhir && $request->awal != $request->akhir) {
            $tanggal_akhir = date('Y-m-d', strtotime("+1 day", strtotime($request->akhir)));
            $Absen = AbsenUser::whereBetween('created_at', [$request->awal, $tanggal_akhir])->get();
            $Absen2 = AbsenUser::whereBetween('created_at', [$request->awal, $tanggal_akhir])->get()->groupBy(function ($item) {
                return $item->user->username;
            });
        } else {
            $Absen = AbsenUser::where('created_at', 'LIKE', '%' . $request->awal . '%')->get();
            $Absen2 = AbsenUser::with(['user'])->where('created_at', 'LIKE', '%' . $request->awal . '%')->get()->groupBy(function ($item) {
                return $item->user->username;
            });
        }

        return view('pages.absen-user2', compact('Absen','Absen2'));
    }
}
