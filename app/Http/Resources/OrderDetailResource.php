<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderDetailResource extends JsonResource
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
            'id' => $this->id,
            'order_id' => $this->order_id,
            'status' => config('status.status.'.$this->status),
            'address' => $this->address,
            'townshiop_id' => $this->township->name,
            'delivery_fees' => $this->township->fees,
            'products' => OrderProductDetailResource::collection($this->OrderProducts)
        ];
    }
}
