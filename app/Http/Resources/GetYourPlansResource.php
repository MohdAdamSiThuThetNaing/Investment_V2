<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GetYourPlansResource extends JsonResource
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
            'user_id' => $this->user_id,
            'plan_id' => $this->plan_id,
            'user_name' => $this->userOnly->name,
            'plan_name' => $this->planName->name,
            'plan_duration' => $this->planName->duration,
            'invest_amount' => $this->invest_money,
            'auto_invest' => $this->autoInvest == '1' ? true : false,
            'invest_date' => $this->created_at->format('d M Y H:i:s'),
            'end_date' => $this->created_at->addMonths($this->planName->duration)->format('d M Y H:i:s'),
        ];
    }
}
