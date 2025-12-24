<?php

namespace App\Http\Controllers;

use App\Models\NetworkProfit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NetworkProfitController extends Controller
{
    public function index(Request $request)
    {
        $networkProfits = NetworkProfit::when(isset($request->date),function ($q) use ($request){
            return $q->whereDate('created_at',$request->date);
        })->where('user_id',Auth::id())->paginate(10);

        return view('Backend.Network Profit.index',compact('networkProfits'));
    }
}
