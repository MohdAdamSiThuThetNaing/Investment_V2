<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinalReturnMoney extends Model
{
    use HasFactory;

    protected $dates = ['invest_date'];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
