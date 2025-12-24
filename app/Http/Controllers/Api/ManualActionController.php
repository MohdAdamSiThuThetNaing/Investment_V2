<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ReferralHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ManualActionController extends Controller
{
    public static function manual_ban()
    {      
        $usersWithZeroBalance = User::whereHas('mainWallet', function ($query) {
            $query->where('amount', '=', 0);
        })
        ->whereHas('secondWallet', function ($query) {
            $query->where('amount', '=', 0);
        })
        ->whereHas('investmentWallet', function ($query) {
            $query->where('amount', '=', 0);
        })
        ->get();

        $threeDaysAgo = Carbon::now()->subDays(3);

        foreach($usersWithZeroBalance as $user){
            $creationDate = Carbon::parse($user->created_at);
            // Check if the user was created over 3 days ago
            if ($creationDate->lessThan($threeDaysAgo)) {
                if($user->isBan != "1"){
                    $user->isBan = "1";
                    $user->save();
                }
            }
        }
    }
}
