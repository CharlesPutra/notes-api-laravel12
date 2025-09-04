<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;


//route register
Route::post('/register', [AuthController::class, 'register']);
//route login
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function() {
    //route logout
    Route::post('/logout', [AuthController::class, 'logout']);
});