<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Region extends Model
{
    use HasFactory,SoftDeletes;


    public function township()
    {
        return $this->hasMany(Township::class);
    }

    public function deliveryAddress(){
        return $this->hasMany(DeliveryAddress::class);
    }
}
