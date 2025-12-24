<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{

    use HasFactory,SoftDeletes;

    protected $fillable = ['name'];

    public function Brand()
    {
        return $this->hasMany(Brand::class);
    }

//    public function getPhotoAttribute($photo)
//    {
//       return env("DO_STORAGE_URL").$photo;
//    }
}
