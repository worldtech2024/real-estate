<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\RealEstateResource;
use Illuminate\Http\Resources\Json\JsonResource;

class DealResource extends JsonResource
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
            'category' => new CategoryResource($this->whenLoaded('category')),
            'user' => new CustomerResource($this->whenLoaded('user')),
            'realEstate' => new RealEstateResource($this->whenLoaded('realEstate')),
        ];
    }

}
