<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\AdminWalletController;

// Routes publiques (sans token)
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Routes protégées (avec token JWT)
Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    // Wallet user
    Route::get('wallet', [WalletController::class, 'solde']);
    Route::post('wallet/spend', [WalletController::class, 'spend']);

    // Admin wallet
    Route::middleware('checkrole:admin')->group(function () {
        Route::post('admin/wallet/{user}/credit', [AdminWalletController::class, 'credit']);
        Route::post('admin/wallet/{user}/debit', [AdminWalletController::class, 'debit']);
    });
});