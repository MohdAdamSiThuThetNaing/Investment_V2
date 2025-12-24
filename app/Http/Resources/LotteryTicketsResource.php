<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LotteryTicketsResource extends JsonResource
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
            'ticket_no' => $this->ticket_no,
            'prize_name' => $this->prize->name,
            'open_date' => $this->prize->open_date->format('d M Y'),
            'is_opened' => $this->prize->is_opened ,
            'buy_date' => $this->created_at->format('d M Y'),
        ];
    }
}
