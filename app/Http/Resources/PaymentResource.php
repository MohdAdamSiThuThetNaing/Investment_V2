<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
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
            'currency_name' => $this->currency->name,
            'currency_type' => $this->currency->type,
            'payment_id' => $this->id,
            'payment_name' => $this->name,
            'payment_image' => env("DO_STORAGE_URL").$this->image_location,
            'is_bank'=>$this->is_bank,
        ];
    }
}
