<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrizeWinner extends Model
{
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function prizeDetail()
    {
        return $this->belongsTo(PrizeDetail::class,'prize_detail_id','id')->with('prize');
    }

    public function prize(){
        return $this->belongsTo(Prize::class,'prize_id');
    }
}
