<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PlanUserResource extends JsonResource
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
            'amount' => (string)$this->invest_money,
            "is_yearly"=>(int)$this->autoInvest,
            "invest_date"=>$this->created_at->format('M d'),
            "invest_year"=>$this->created_at->format('Y'),
            "finish_date"=>$this->created_at->format('M d'),
            "finish_year"=>(string)((int)($this->created_at->format('Y'))+1),
        ];
    }
}
