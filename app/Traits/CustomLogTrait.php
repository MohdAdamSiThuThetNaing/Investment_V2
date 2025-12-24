<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait CustomLogTrait
{
    public function write_log($message){
        $contents = $message;
        $path = 'custome_log.txt';
        
        Storage::disk('local')->put($path, $contents);
    }
}
