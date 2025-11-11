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
        'password' => $request->input('password'),
       ]);

       if($user){
        return response()->json([
            'success' => true,
            'message' => 'User created Successfully!',
        ], 201);
       }

       return response()->json([
        'message' => 'Something Went Wrong!'
       ], 500);
    } catch (\Exception $e) {
            // Log::error('Error registion: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error registion'
            ], 503);
        }
   }

   public function login(Request $request)
   {
     if(!$token = auth()->attempt($request->only('email', 'password'))) {
        return response()->json(['error' => 'Invaild creadentials'], 401);
     }

     return response()->json(['token' => $token]);

   }

    public function me()
    {
        return response()->json(auth()->user());
    }
}
