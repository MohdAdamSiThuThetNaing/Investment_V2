<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrizeDetail extends Model
{
    use HasFactory;

    public function prize(){
        return $this->belongsTo(Prize::class);
    }
}
