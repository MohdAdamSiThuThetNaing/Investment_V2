<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderProductDetailResource extends JsonResource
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
            'name' => $this->product->name,
            'price' => $this->product_price ,
            'discount' => $this->product_discount,
            'discountPrice' => $this->DiscountPrice,
            'quantity' => $this->quantity,
            'photo' => $this->product->OnePhoto->name,
            'category_name' => $this->product->category->name,
            'brand_name' => $this->product->brand->name,
        ];
    }
}
