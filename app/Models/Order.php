<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $with = ['user'];

    protected $appends = ['ModifiedDeliveryFees'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function township()
    {
        return $this->belongsTo(Township::class);
    }

//    public function orderProduct()
//    {
//        return $this->hasMany(OrderProduct::class)->with('product');
//    }

    public function OrderProducts()
    {
        return $this->hasMany(OrderProduct::class)->with('product');
    }

    public function getModifiedDeliveryFeesAttribute()
    {
        $currency = currency::where('type',$this->currency)->first();

        if($currency->type == 'MMK'){
            return $this->township->fees;
        }

        return $this->township->fees / $currency->sell_rate;
    }

//    public function getCODAttribute()
//    {
//        return $this->township();
//    }


}
