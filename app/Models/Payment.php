<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'currency_id',
        'name',
        'image_name',
        'image_path',
        'image_location',
        'is_bank',
    ];

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

}
