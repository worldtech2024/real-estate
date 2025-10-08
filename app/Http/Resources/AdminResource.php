<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminResource extends JsonResource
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
           'image'        => $this->image
                ? asset('storage/' . $this->image)
                : asset('storage/user.png'),
            'role' => $this->role,
            'status' => $this->status,
            'token' => $this->token,
        ];
    }
}
