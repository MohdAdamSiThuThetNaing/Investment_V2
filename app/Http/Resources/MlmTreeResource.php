<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MlmTreeResource extends JsonResource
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
            'parent_id' => $this->parent_id,
            'levelOne' => [
                [
                    'position' => $this->position,
                    'name' => $this->user->name,
                    'levelTwo' => $this->user->tree
                ]
            ],


        ];
    }
}
