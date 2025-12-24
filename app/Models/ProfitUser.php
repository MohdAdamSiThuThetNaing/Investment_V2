<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfitUser extends Model
{
    use HasFactory;
    protected $with = ['planName'];

    public function planName()
    {
        return $this->belongsTo(Plan::class,'plan_id','id');
    }

    public function planUser(){
        return $this->belongsTo(PlanUser::class);
    }
}
