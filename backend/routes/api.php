<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Inventory\Login\AuthController;
use App\Http\Controllers\Inventory\Product\BrandController;
use Illuminate\Support\Facades\DB;

// Route::controller(AuthController::class)

Route::controller(AuthController::class)->group(function () {
    Route::post('/register', 'register')->middleware("throttle:10,1");
    Route::post('/login', 'login');
});

Route::middleware(['auth:api'])->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('/me',  'dashboard');
    });

    Route::controller(BrandController::class)->group(function () {
        Route::get('/brands',  'store');
    });
});

Route::get('/delete-user', function () {
    DB::statement('TRUNCATE TABLE users');
    return response()->json([
        "message" => "All user delete from the database."
    ], 204);
});
