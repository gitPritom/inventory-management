<?php

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
       public function toArray($request)
    {
        return [
            'name'  => $this->name,
            'email' => $this->email,
        ];
    }
    
}
