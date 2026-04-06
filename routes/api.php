<?php

use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth.keycloak'])->group(function () {
    
    Route::get('/tasks', [\App\Http\Controllers\TaskController::class, 'index']);
    
});
Route::apiResource('tasks', TaskController::class);