<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LevelUserResource extends JsonResource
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
            'id' => $this->child_id,
            'name' => $this->child->name,
            'username' => $this->child->username,
            'phone' => $this->child->phone,
            'image_location' => env('DO_STORAGE_URL').$this->child->image_location,
            'total_invest_amount' => (int)$this->child_plan_user_sum_invest_money

        ];
    }
}
