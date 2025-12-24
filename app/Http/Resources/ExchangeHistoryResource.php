<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExchangeHistoryResource extends JsonResource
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
            'is_to_main_wallet'=>$this->is_to_main_wallet,
            "from_amount"=>(string)$this->from_amount,
            "from_currency"=>$this->is_to_main_wallet==0?$this->user->mainWallet->currency->type:'USD',
            "to_amount"=>(string)$this->to_amount,
            "to_currency"=>$this->is_to_main_wallet!=0?$this->user->mainWallet->currency->type:'USD',
            'created_at' => $this->created_at->format('M d, Y'),
        ];
    }
}
