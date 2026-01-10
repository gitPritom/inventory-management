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

    public function logout()
    {
        $user = auth('api')->user();
        $token = request()->bearerToken();

        Redis::del("user:{$user->id}:token");
        auth('api')->logout();

        return true;
    }

    public function me()
    {
        $user = auth('api')->user();
        
        if(!$user) {
            return response()->json(["Not Found"], 404);
        }

        $token = request()->bearerToken();

        $redisToken = Redis::get("user:{$user->id}:token");

        if ($token !== $redisToken) return response()->json(['error' => 'Token not found'], 404);

        return $user;
    }

    public function registration(array $data)
    {
        $password =  Hash::make($data["password"], [
            'memory' => 65536,
            'time' => 3,
            'threads' => 4,
        ]);

        $user = User::create([
            "name" => $data["name"],
            "email" => $data["email"],
            "password" => $password,
            "role" => $data["role"] ?? "Clerk",
            'active' => "Yes"
        ]);

        $token = auth('api')->login($user);

        Redis::set("user:{$user->id}:token", $token);

        return [
            'token' => $token,
            'user'  => $user
        ];
    }
}
