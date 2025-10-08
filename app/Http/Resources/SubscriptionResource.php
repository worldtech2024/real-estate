<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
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
           'default' => new DefaultSubscriptionResource($this->whenLoaded('default')),
           'user' => new CustomerResource($this->whenLoaded('user')),
           'date_subscribe' => Carbon::parse($this->date_subscribe)->format('Y-m-d'),
        ];
    }
}
