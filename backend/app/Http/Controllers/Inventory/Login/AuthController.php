<?php

namespace App\Http\Controllers\Inventory\Login;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\UserResource;
use App\Services\Auth\AuthService;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique',
            'password' => 'required'
        ]);
        try {
            $user = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
            ]);

            if ($user) {
                return response()->json([
                    'success' => true,
                    'message' => 'User created Successfully!',
                ], 201);
            }

            return response()->json([
                'message' => 'Something Went Wrong!'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error registion'
            ], 503);
        }
    }

    public function login(LoginRequest $request, AuthService $service)
    {
        try {
            $result = $service->login($request->validated());

            if(!$result) {
                return response()->json([
                    "message" => "Invalid credentials",
                ], 401);
            }

           return response()->json([
            'token' => $result['token'],
            'user'  => new UserResource($result['user'])
        ]);

        } catch (\Exception $e) {
            info("Error in user login", ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while processing your request.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function dashboard()
    {
        Log::info('9999');
        $user = auth()->user();
        $token = request()->bearerToken();

        $redisToken = Redis::get("user:{$user->id}:token");

        // Log::info('Token: '. $token);
        // Log::info("Redis Token: ". $redisToken);

        if ($token !== $redisToken) return response()->json(['error' => 'Token expired'], 401);

        return response()->json($user);
    }
}
