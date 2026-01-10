<?php

namespace App\Http\Controllers\Inventory\Login;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegistrationRequest;
use App\Http\Resources\Auth\UserResource;
use App\Services\Auth\AuthService;
use Illuminate\Support\Facades\Redis;

class AuthController extends Controller
{
    public function register(RegistrationRequest $request, AuthService $service)
    {
        $result = $service->registration($request->validated());

        if (!$result) {
            return response()->json(["message" => "Authorization Failed"], 401);
        }

        return response()->json([
            "success" => true,
            "message" => "New User created succesfully!!!",
            "user"  => new UserResource($result["user"]),
        ], 201);
    }

    public function login(LoginRequest $request, AuthService $service)
    {
        $result = $service->login($request->validated());

        if (!$result) {
            return response()->json([
                "message" => "Invalid credentials",
            ], 401);
        }

        return response()->json([
            'token' => $result['token'],
            'user'  => new UserResource($result['user'])
        ]);
    }

    public function dashboard(AuthService $service)
    {
        // Log::info('9999');
        $user = $service->me();

        return response()->json($user);
    }

    public function logout(AuthService $service)
    {
        if($service->logout())
        return response()->json(['message' => 'Logged out successfully'], 200);
    }
}
