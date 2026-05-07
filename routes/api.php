<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

//Route::post('/posts', [App\Http\Controllers\PostController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/posts', [App\Http\Controllers\PostController::class, 'store']);
});
