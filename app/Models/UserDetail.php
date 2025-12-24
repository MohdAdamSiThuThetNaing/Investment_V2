<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'address_line',
        'city',
        'region',
        'country_id',
        'postal_code',
        'gender',
    ];


    public function country(){
        return $this->belongsTo(Country::class);
    }
}
