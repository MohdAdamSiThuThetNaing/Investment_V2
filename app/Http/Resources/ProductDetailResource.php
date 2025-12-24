<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductDetailResource extends JsonResource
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
            'product_code' => $this->product_code,
            'id' => $this->id,
            'name' => $this->name,
            'stock' => $this->stock ,
            'price' => $this->price ,
            'discount' => $this->discount,
            'discountPrice' => $this->DiscountPrice,
            'photo' => $this->OnePhoto->name,
            'category_id' => $this->category->id,
            'category_name' => $this->category->name,
            'brand_name' => $this->brand->name,
            'brand_id' => $this->brand->id,
            'detail' => $this->detail,
            'hearts' => count($this->hearts),
        ];
    }
}
