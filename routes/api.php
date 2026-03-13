<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UseController;
use App\Http\Controllers\Api\WalletController;
use Illuminate\Support\Facades\Route;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [UseController::class, 'show']);
    Route::post('/logout', [AuthController::class, 'logout']);

  
    Route::post('/Wallets', [WalletController::class, 'store']);
    Route::get('/Wallets', [WalletController::class, 'index']);
    Route::get('/Wallets/{id}', [WalletController::class, 'show']);
});



