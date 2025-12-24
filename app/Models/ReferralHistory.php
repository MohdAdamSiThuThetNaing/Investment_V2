<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferralHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'parent_id'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function parrent(){
        return $this->belongsTo(User::class,'parent_id');
    }
}
