<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NetworkProfit extends Model
{
    protected $with = ['getUser'];
    use HasFactory;

    public function getUser()
    {
        return $this->belongsTo(User::class,'from_user_id','id');
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class,'plan_id','id');
    }
}
