<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ChangeCurrencyTypeResource extends JsonResource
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

            'from_currency_name' => $this->fromCurrency->name,
            'from_currency_type' => $this->fromCurrency->type,
            'from_benefit_wallet_amount' => $this->from_benefit_wallet_amount,

            'to_currency_name' => $this->toCurrency->name,
            'to_currency_type' => $this->toCurrency->type,
            'to_benefit_wallet_amount' => $this->to_benefit_wallet_amount,

            'date' => $this->created_at->format('d M Y H:i:s'),
            'raw_date' => $this->created_at,
        ];
    }
}
