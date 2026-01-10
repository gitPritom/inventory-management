<?php

namespace App\Http\Resources\Inventory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BrandResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'photo'      => asset('storage/' . $this->logo),
            'active'     => $this->active,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
