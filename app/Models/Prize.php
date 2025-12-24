<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class Prize extends Model
{
    use HasFactory,SoftDeletes;

    protected $dates = ['open_date'];

    public function CountTicket(){
        return $this->hasMany(PrizeMember::class,'prize_id','id');
    }

    public function detail(){
        return $this->hasMany(PrizeDetail::class,'prize_id','id');
    }
    public function prizeDetail(){
        return $this->hasMany(PrizeDetail::class,'prize_id','id');
    }

    public function getPriceAttribute($price)
    {
        if (!$currency = Auth::user()->mainWallet){
            return $price;

        }
        if(Auth::check()){
            $currency = Auth::user()->mainWallet->currency;
            if($currency->type == 'MMK'){
                return  $price;
            }
            return $price / $currency->sell_rate;
        }


    }

//    public function getOpenDateAttribute($value)
//    {
//        return (new Carbon($value))->format('d M Y');
//    }


}
