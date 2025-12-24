<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
//        $discountPrice = (($this->product_price * $this->quality) / 100 ) * ($this->product->discount == null ? 100 : $this->product->discount);
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
//            'product_name' => $this->product->name,
//            'product_price' => $this->product_price,
//            'discount' => $this->product_discount,
//            'quantity' => $this->quantity,
//            'discount_price' => $this->discountPrice,
//            'currency' => $this->order->currency,
            'status' => config('status.status.'.$this->status),
            'data' => $this->created_at->format('d M Y H:i:s')
        ];
    }
}
