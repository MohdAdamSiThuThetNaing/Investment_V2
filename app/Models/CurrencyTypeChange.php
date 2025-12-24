<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrencyTypeChange extends Model
{
    use HasFactory;

    public function fromCurrency(){
        return $this->belongsTo(currency::class,'from_currency_id','id');
    }

    public function toCurrency(){
        return $this->belongsTo(currency::class,'to_currency_id','id');
    }
}
