<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Inventory\Login\AuthController;
use App\Http\Controllers\Inventory\Product\BrandController;

// Route::controller(AuthController::class)

Route::controller(AuthController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
});

Route::middleware(['auth:api'])->group(function () {
    Route::controller(AuthController::class)->group(function() {
       Route::get('/me',  'dashboard');
    }); 

    Route::controller(BrandController::class)->group(function() {
       Route::get('/brands',  'store');
    }); 
});

