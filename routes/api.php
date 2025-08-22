<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\KelasController;



// Public route
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);

// Route ini hanya untuk testing token valid atau tidak
Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// Protected routes (wajib login/token)
Route::middleware('auth:api')->group(function () {
    Route::get('/users', [UserController::class, 'index']);         
    Route::get('/users/{id}', [UserController::class, 'show']);     
    Route::post('/users', [UserController::class, 'store']);        
    Route::put('/users/{id}', [UserController::class, 'update']);   
    Route::delete('/users/{id}', [UserController::class, 'destroy']); 
});


Route::middleware('auth:api')->group(function () {
    Route::get('/kelas', [KelasController::class, 'index']);
    Route::get('/kelas/{id}', [KelasController::class, 'show']);
    Route::post('/kelas', [KelasController::class, 'store']);
    Route::put('/kelas/{id}', [KelasController::class, 'update']);
    Route::delete('/kelas/{id}', [KelasController::class, 'destroy']);
});



Route::apiResource('users', UserController::class);

