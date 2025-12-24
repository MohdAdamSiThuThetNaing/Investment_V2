<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Brand extends Model
{
    use HasFactory,SoftDeletes;

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class)->withTrashed();
    }

//    public function getPhotoAttribute($photo)
//    {
//        if($photo == null){
//            $photo = asset('assets/images/brands/cat.png');
//        }else{
//            $photo = asset(Storage::url('brand_photo/'.$photo));
//        }
//        return $photo;
//    }
}
