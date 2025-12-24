<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DepositResource extends JsonResource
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
            'id'=>$this->id,
            'amount' => $this->amount,
            'status' => $this->status,
            'country' => $this->currency->name,
            'currency' => $this->currency->type,
            'payment_method' => $this->payment->name,
            'created_at' => $this->created_at->format('M d, Y'),
        ];
    }
}
