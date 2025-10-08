<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Http\Resources\BankResource;
use App\Http\Resources\DealResource;
use App\Http\Resources\RealEstateResource;
use App\Http\Resources\SubscriptionResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'phone'        => $this->phone,
            'email'        => $this->email,
            // 'image'      => $this->image == null ? asset('storage/user.png') : asset('storage/' . $this->image),
            'image'        => $this->image
                ? asset('storage/'. $this->image)
                : asset('storage/user.png'),

            // 'otp'          => $this->otp,
            'role'         => $this->role,
            // 'address'      => $this->address,
            'city'         => $this->city,
            'region'       => $this->region,
            'neighborhood' => $this->neighborhood,
            'crNumber'     => $this->crNumber,
            'valNumber'    => $this->valNumber,
            'nafazeNumber' => $this->nafazeNumber,

            // 'status'       => $this->status,
            // 'fcm_token'    => $this->fcm_token,
            'token'        => $this->token,
            $this->mergeWhen(
                in_array($this->role, ['bankEmployee']),
                [
                    'bank' => new BankResource($this->whenLoaded('bank'))
                ]
            ),
            'subscription' => SubscriptionResource::collection($this->whenLoaded('subscription')),
            'deals'        => DealResource::collection($this->whenLoaded('deals')),
            'realEstates' => RealEstateResource::collection($this->whenLoaded('realEstates')),
        ];
    }
}
