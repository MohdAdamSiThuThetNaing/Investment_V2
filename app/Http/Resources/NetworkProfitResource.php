<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NetworkProfitResource extends JsonResource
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
            'from_user_name' => $this->getUser->name,
            'amount' => (string)$this->total_amount,
            'seventy_percent_amount' => (string)$this->seventy_percent_amount,
            'thirty_percent_amount' => (string)$this->thirty_percent_amount,
            'created_at' => $this->created_at->format('M d, Y'),
        ];
    }
}
