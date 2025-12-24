<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExchangeHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'is_to_main_wallet',
        'from_amount',
        'from_currency_id',
        'to_amount',
        'to_currency_id'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
