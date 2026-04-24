<?php

namespace App\Http\Controllers;

use App\Category;
use App\Finance;
use App\Loan;
use App\Mutasi;
use App\Order;
use App\Struk;
use App\Type;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (Auth::user()->role !== 'member') {
            $User = User::count();
            $CategoryCount = Category::count();
            $totalWeight = Category::where('status', 'ADA')->sum('berat');
            $Mutasi = Order::whereDate('created_at', 'LIKE', '%' . date('Y-m-d') . '%')->count();
            $Type = Type::count();

            // Fetch data for Charts (Last 6 Months)
            $chartData = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = date('Y-m', strtotime("-$i month"));
                $sales = Order::where('type', 'penjualan')->where('created_at', 'LIKE', "$month%")->sum('total');
                $purchases = Order::where('type', 'pembelian')->where('created_at', 'LIKE', "$month%")->sum('total');
                
                $chartData['labels'][] = date('M Y', strtotime("-$i month"));
                $chartData['sales'][] = (int)$sales;
                $chartData['purchases'][] = (int)$purchases;
            }

            return view('pages.dashboard-admin', compact('User', 'CategoryCount', 'totalWeight', 'Mutasi', 'Type', 'chartData'));
        } else {
            $orders = Order::where('member_id', auth()->user()->id_member)->latest()->get();

            return view('pages.member', compact('orders'));
        }
        // if (Auth::user()->hasRole(['user'])) {
        //     return view('pages.dashboard-user',compact('Loan','Struk'));
        // }
    }
}
