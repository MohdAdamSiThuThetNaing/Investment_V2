<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanUser extends Model
{
//    protected $with = ['planName'];
    protected $dates = ['invest_date'];
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class)->with(['secondWallet','investmentWallet']);
    }

    public function userOnly()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function userDistributor()
    {
        return $this->belongsTo(User::class,'user_id','id')->where('role','1');
    }

    public function userCustomer()
    {
        return $this->belongsTo(User::class,'user_id','id')->where('role','0');
    }

    public function planName()
    {
        return $this->belongsTo(Plan::class,'plan_id','id');
    }
}
