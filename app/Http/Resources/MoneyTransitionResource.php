<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class MoneyTransitionResource extends JsonResource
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
            'is_transfer'=>$this->sender_id==Auth::id()?1:0,
            'sender_name' => $this->sendUser->username,
            'sender_phone' => $this->sendUser->phone,
            'currency'=>$this->currency->type,
            'receiver_name' => $this->receiveUser != null ? $this->receiveUser->username : 'delete user',
            'receiver_phone' =>  $this->receiveUser != null ? $this->receiveUser->phone : 'delete phone',
            'amount' => (string)$this->amount,
            'note' => $this->note ?? '',
            'created_at' => $this->created_at->format('M d, Y'),
        ];
    }
}
