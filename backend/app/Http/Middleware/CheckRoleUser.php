<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleUser
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        if(!auth()->check()) {
            return response()->json(["message" => 'Unauthorized'], 401);
        }
        if(auth()->user()->role !== $role) {
            return response()->json(["message" => "Not Found"], 404);
        }
        
        return $next($request);
    }
}
