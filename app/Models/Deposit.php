<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{
    use HasFactory;
    protected $with = ['user'];
    public function user()
    {
        return $this->belongsTo(User::class)->with('mainWallet');
    }

    public function account()
    {
        return $this->belongsTo(PaymentAccount::class)->with('payment');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function payment(){
        return $this->belongsTo(Payment::class);
    }
}
