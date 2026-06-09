<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\UserProductController;
use Illuminate\Support\Facades\Route;

Route::prefix("users")->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth:api')->group(function () {

    Route::prefix("users")->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/{user}/products', [UserProductController::class, 'index']);
    });

    Route::prefix("profile")->group(function () {
        Route::get('/', [ProfileController::class, 'show']);
        Route::put('/', [ProfileController::class, 'update']);
        Route::put('/password', [ProfileController::class, 'changePassword']);
    });

    Route::prefix("user-products")->group(function () {
        Route::post('/assign', [UserProductController::class, 'assign']);
        Route::get('/mine', [UserProductController::class, 'mine']);
    });

    Route::prefix("products")->group(function () {
        Route::get('/', [ProductController::class, 'index']);
        Route::post('/', [ProductController::class, 'store']);
        Route::get('/{product}', [ProductController::class, 'show']);
        Route::put('/{product}', [ProductController::class, 'update']);
        Route::delete('/{product}', [ProductController::class, 'destroy']);
    });
});
