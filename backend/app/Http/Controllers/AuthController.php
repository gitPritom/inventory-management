<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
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

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Redis::set('test', 'hello');
        // return Redis::get('test');


        if (!$token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        $user = auth()->user();

        Redis::set("user:{$user->id}:token", $token);

        return response()->json(['token' => $token]);
    }

    public function me()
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
