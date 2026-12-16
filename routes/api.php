<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::post('/signIn', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protegees par Sanctum
Route::group(['middleware' => ['auth:sanctum']], function()
{
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::delete('/categories/bulk-delete', [CategoryController::class, 'destroyMultiple']);
    Route::apiResource('categories', CategoryController::class);
    
    Route::get('/tasks/daily-load', [TaskController::class, 'dailyLoad']);
    Route::apiResource('/tasks', TaskController::class);
});