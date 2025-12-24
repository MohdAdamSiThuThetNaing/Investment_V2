<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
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
            'cartId' => $this->id,
            'productQuality' => $this->quantity,
            'productId' => $this->product->id,
            'productName' => $this->product->name,
            'productPrice' => $this->product->price,
            'discountPrice' => (float)$this->product->discountPrice,
            'productDiscount' => $this->product->discount,
            'productImage' => $this->product->Photos->first()!=null?$this->product->Photos->first()->name:"https://i.imgur.com/6gvd4Ph.jpg",
            'hearts' => $this->product->hearts->count(),
            'categoryName' => $this->product->category->name,
            'brandName' => $this->product->brand->name,
            'productSubTotal'=>$this->product->discountPrice*$this->quantity,
        ];
    }
}
