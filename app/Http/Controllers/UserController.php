<?php

namespace App\Http\Controllers;

use App\Category;
use App\Loan;
use App\Mutasi;
use App\Pattern;
use App\Type;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = User::query();

        if ($request->username) {
            $query->where('username', 'like', '%' . $request->username . '%');
        }

        if ($request->role) {
            $query->where('role', $request->role);
        }

        $User = $query->latest()->with(['order.detail'])->paginate(10);
        return view('pages.user', compact('User'));
    }

    public function getDataMember(Request $request)
    {
        $search = $request->search;

        $user = User::where('id_member',  $search)->first();

        if ($user) {
            return response()->json([
                'status' => true,
                'id' => $user,
                'data' => [
                    'name'   => $user->username,
                    'alamat' => $user->alamat,
                    'telp'   => $user->telp,
                ]
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }
    }


    public function create(Request $request)
    {
        $User = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'role' => $request->role,
            'telp' => $request->telp,
            'alamat' => $request->alamat,
            'id_member' => $request->telp,
            'password' => bcrypt('password'),
        ]);
        $User->assignRole($request->role);
        Alert::toast('Berhasil menambah user', 'success');
        return back();
    }

    public function Membercreate(Request $request)
    {
        $User = User::create([
            'name' => $request->name,
            'username' => $request->telp,
            'role' => 'member',
            'telp' => $request->telp,
            // 'alamat' => $request->alamat,
            'id_member' => $request->telp,
            'password' => $request->password
        ]);
        $User->assignRole('member');
        Alert::toast('silakan login menggunakan nomer telpon dan password', 'success');
        return back();
    }

    public function delete($Id)
    {
        $User = User::find($Id);
        $User->delete();
        Alert::toast('Berhasil menghapus user', 'success');
        return back();
    }

    public function change(Request $request)
    {
        $User = User::find(Auth::user()->id);
        $User->password = bcrypt($request->password);
        $User->update();
        Alert::toast('Berhasil update password user', 'success');
        return back();
    }

    public function update($Id, Request $request)
    {
        $User = User::find($Id);
        $User->username = $request->username;
        $User->role = $request->role;
        $User->telp = $request->telp;
        $User->id_member = $request->telp;
        $User->assignRole($request->role);
        $User->update();
        Alert::toast('Berhasil update user', 'success');
        return back();
    }
}
