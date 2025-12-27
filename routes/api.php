<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Task\TaskController As TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// ----------- Register --------------

Route::post('/register', [AuthController::class, 'register']);

// ----------- Login --------------
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:2,1');;

// ---------- Logout --------------
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

//  --------------- Task ---------------
    Route::apiResource('tasks', TaskController::class);
  
});





