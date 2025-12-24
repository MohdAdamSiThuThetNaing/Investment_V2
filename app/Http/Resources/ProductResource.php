<?php

namespace App\Http\Resources;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Cdontracts\Support\Arrayable|\JsonSerializable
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
            'photo' => $this->Photos->first()!=null?$this->Photos->first()->name:"https://i.imgur.com/6gvd4Ph.jpg",
            'category_id' => $this->category->id,
            'category_name' => $this->category->name,
            'brand_name' => $this->brand->name,
            'brand_id' => $this->brand->id,
            'is_favourite' => count($this->hearts),
            'description' => $this->description,
            'detail' => $this->detail,
        ];
    }
}
