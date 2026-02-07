<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


Route::post('register', [App\Http\Controllers\Api\AuthApiController::class, 'register']);
Route::post('/login', [App\Http\Controllers\Api\AuthApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/posts', [App\Http\Controllers\Api\PostApiController::class, 'index']);
    Route::get('/posts/{id}', [App\Http\Controllers\Api\PostApiController::class, 'show']);
    Route::post('/logout', [App\Http\Controllers\Api\AuthApiController::class, 'logout']);
});


