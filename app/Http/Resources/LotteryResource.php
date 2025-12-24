<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LotteryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            "id" =>  $this->id,
            "name" =>  $this->name,
            "max_ticket" =>  $this->max_ticket,
            "price" => $this->price,
            "open_date" => $this->open_date,
            "is_opened" => $this->is_opened,
            'into' => $this->rules,
            "poster" => env("DO_STORAGE_URL").$this->photo,
            "prizes" => LotteryPrizesResource::collection($this->detail)
        ];
    }
}
