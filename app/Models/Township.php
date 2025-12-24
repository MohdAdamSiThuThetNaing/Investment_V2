<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Township extends Model
{
    use HasFactory;

    public function region()
    {
        return $this->belongsTo(Region::class)->withTrashed();
    }

    public function deliveryAddress(){
        return $this->hasMany(DeliveryAddress::class);
    }

    public function getFeesAttribute($value)
    {
        if (!Auth::user()->mainWallet){
            return $value;
        }
        $currency = Auth::user()->mainWallet->currency;
        if($currency->type == 'MMK'){
            return $value;
        }else{
            $rate = $currency->sell_rate;
            return  $value / $rate;
        }
    }
}
