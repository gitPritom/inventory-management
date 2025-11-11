<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
   public function register(Request $request)
   {
       $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'password' => 'required'
       ]);
       try{
       $user = User::create([
        'name' => $request->input('name'),
        'email' => $request->input('email'),
        'password' => Hash::make($request->input('password')),
       ]);

       if($user){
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

    if (!$token = auth('api')->attempt($credentials)) {  
        return response()->json(['error' => 'Invalid credentials'], 401);
    }

     return response()->json(['token' => $token]);

   }

    public function me()
    {
        Log::info('9999');
        return response()->json(auth()->user());
    }
}
