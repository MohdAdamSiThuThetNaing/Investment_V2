<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MoneyTransfer extends Model
{
    protected $with = ['receiveUser','sendUser','currency'];
    use HasFactory;

    public function receiveUser()
    {
        return $this->belongsTo(User::class,'receiver_id','id');
    }

    public function sendUser()
    {
        return $this->belongsTo(User::class,'sender_id','id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}


