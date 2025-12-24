<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LotteryPrizeWinnerResource extends JsonResource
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
            'user_name' => $this->user->name,
            'user_email' => $this->user->email,
            'user_phone' => $this->user->phone,
            'user_image' => env("DO_STORAGE_URL").$this->user->image_location,
            'prize_name' => $this->prizeDetail->prize->name,
            'prize' => $this->prizeDetail->name,
            'data' => $this->created_at->format('d M Y')

        ];
    }
}
