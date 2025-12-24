<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProductPhoto extends Model
{
    use HasFactory;
    public function getNameAttribute($val)
    {
        if($val == null){
            $photo = asset('images/products/img-'.random_int(1,10).'.jpg') ;
        }else{
            $photo = env("DO_STORAGE_URL").$val;
        }

        return $photo;
    }


}
