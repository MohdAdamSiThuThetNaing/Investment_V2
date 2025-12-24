<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NetworkProfit;
use App\Models\PlanUser;
use App\Models\ProfitUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfitController extends Controller
{
    public function networkProfit()
    {
        $profits = NetworkProfit::where('user_id',Auth::id())->paginate(10);

        return response()->json(['status' => 'success' , 'data' => $profits]);
    }

    public function planProfit()
    {
        $profitsPlans = ProfitUser::where('user_id',Auth::id())->paginate(10);

        return response()->json(['status' => 'success' , 'data' => $profitsPlans]);
    }
}
