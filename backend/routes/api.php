<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route::controller(AuthController::class)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware(['auth:api'])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
});

