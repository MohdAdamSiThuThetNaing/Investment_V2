<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class OrderProduct extends Model
{
    use HasFactory;
    protected $appends = ['DiscountPrice'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function mainWalletType()
    {
        return MainWallet::where('user_id',$this->order->user_id)->first()->type;
    }

    public function getDiscountPriceAttribute()
    {

        $wallet = $this->mainWalletType();

        $UserCurrency = $this->product_price;

        if($this->product_discount != 0 && $this->product_discount != null){
            return $this->product_price - ($UserCurrency * $this->product_discount) / 100  ;
        }

        return $UserCurrency ;
    }









}
