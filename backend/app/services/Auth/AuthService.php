<?php

namespace App\Services\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Hash;
use App\Models\{User};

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

    public function registration(array $data)
    {
        $user = User::create([
            "name" => $data["name"],
            "email" => $data["email"],
            "password" => Hash::make($data["password"]),
            "role" => $data["role"] ?? "C"
        ]);

        $token = auth('api')->login($user);
        
        Redis::set("user:{$user->id}:token", $token);

        return [
            'token' => $token,
            'user'  => $user
        ];
    }
}
