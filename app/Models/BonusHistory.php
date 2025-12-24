<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonusHistory extends Model
{
    use HasFactory;

    public function bonus()
    {
        return $this->belongsTo(Bonus::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
