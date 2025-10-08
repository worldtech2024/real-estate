<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Http\Resources\DealResource;
use App\Http\Resources\GalleryResource;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Resources\Json\JsonResource;

class RealEstateResource extends JsonResource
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
            'buildOfRealEstate' => $this->buildOfRealEstate,
            'title- ' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'city' => $this->city,
            'region' => $this->region,
            'neighborhood' => $this->neighborhood,
            'street' => $this->street,
            'buildingNumber' => $this->buildingNumber,
            'numberOfInquiries' => $this->numberOfInquiries,
            'price' => $this->price,
            'commission' => $this->commission,
            'totalPrice' => $this->totalPrice,
            'area' => $this->area,
            'status' => $this->status,
            'views' => $this->views,
            'siteRequest' => $this->siteRequest,
            'rentType' => $this->rentType,
            'rentPrice' => $this->rentPrice,
            'rentDuration' => $this->rentDuration,
            'electronicPdf' => asset('storage/' . $this->electronicPdf),
            'features' => $this->features,
            'user' => new CustomerResource($this->user),
            'category' => new CategoryResource($this->category),
            'deal' => new DealResource($this->deal),
            'images' => GalleryResource::collection($this->galleries),
        ];
    }
}
