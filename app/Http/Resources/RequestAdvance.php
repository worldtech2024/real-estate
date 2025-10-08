<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Http\Resources\BankResource;
use App\Http\Resources\CustomerResource;
use Illuminate\Http\Resources\Json\JsonResource;

class RequestAdvance extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'client_id' => new CustomerResource($this->whenLoaded('user')),
            'bank_employee_id' => new CustomerResource($this->whenLoaded('bankEmployee')),
            'bank_id' => new BankResource($this->whenLoaded('bank')),
        ];
    }
}
