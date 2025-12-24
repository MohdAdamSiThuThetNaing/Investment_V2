<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LevelOne extends Model
{
    use HasFactory;

    public function child()
    {
        return $this->belongsTo(User::class,'child_id','id');
    }

    public function user()
    {
        return $this->belongsTo(User::class,'child_id','id');
    }

    public function childPlanUser()
    {
        return $this->hasMany(PlanUser::class,'user_id','child_id');
    }
}
