<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExpiryMonthsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'idExpiryMonths' => $this->id_expiry_month,
            'months' => $this->months,
            'descriptions' => $this->description
        ];
    }
}
