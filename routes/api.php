<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController;

Route::post('/auth/token', [AuthController::class, 'issueToken']);
Route::middleware('auth:sanctum')->delete('/auth/token', [AuthController::class, 'revokeToken']);

Route::middleware('auth:sanctum')->apiResource('tasks', TaskController::class);
