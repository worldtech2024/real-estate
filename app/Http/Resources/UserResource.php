<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'image' => $this->image,
            'otp' => $this->otp,
            'role' => $this->role,
            'address' => $this->address,
            'crNumber' => $this->crNumber,
            'valNumber' => $this->valNumber,
            'nafazeNumber' => $this->nafazeNumber,
            'status' => $this->status,
            'fcm_token' => $this->fcm_token,
            'token' => $this->token,
        ];
    }
}