<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'region_id',
        'township_id',
        'address_line',
        'phone',
        'receiver_name',
        'is_home',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function region(){
        return $this->belongsTo(Region::class);
    }

    public function township(){
        return $this->belongsTo(Township::class);
    }
}
