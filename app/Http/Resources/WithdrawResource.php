<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WithdrawResource extends JsonResource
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
            'amount' => (string)$this->amount,
            'currency'=>$this->payment->currency->type,
            'account_name' => $this->account_name,
            'account_number' => $this->account_number,
            'payment_method_name' => $this->payment->name,
            'payment_method_icon' => env("DO_STORAGE_URL").$this->payment->image_location,
            'status' => (int)$this->status,
            'created_at' => $this->created_at->format('M d, Y'),
        ];
    }
}
