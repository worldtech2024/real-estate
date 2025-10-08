<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Http\Resources\RealEstateResource;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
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
            'name' => $this->name,
            'realEstate' => RealEstateResource::collection($this->whenLoaded('realEstates')),
            'deal' => DealResource::collection($this->whenLoaded('deals')),
        ];
    }
}
