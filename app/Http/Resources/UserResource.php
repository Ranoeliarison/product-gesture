<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'name'      => $this->name,
            'firstname' => $this->firstname,
            'email'     => $this->email,
            'adress'    => $this->adress,
            'phone'     => $this->phone,
            'type'      => $this->type,
        ];
    }
}
