<?php

namespace App\Services\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;

class AuthService
{
    public function login(array $credentials)
    {
        if (! $token = auth('api')->attempt($credentials)) {
            return null;
        }

        $user = auth('api')->user();

        Redis::set("user:{$user->id}:token", $token);

        return [
            'token' => $token,
            'user'  => $user
        ];
    }
}
