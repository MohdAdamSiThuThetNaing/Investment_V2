<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProfitUserResource extends JsonResource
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
            'invest_amount' => (string)$this->invest_money,
            "is_yearly"=> $this->planUser != null ? (int)$this->planUser->autoInvest : 0,
            'profit_percent' => (string)$this->percent,
            'profit_amount' => (string)$this->profit,
            'created_at' => $this->created_at->format('M d, Y'),
        ];
    }
}
