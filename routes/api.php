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
        Route::get('/{user}/products', [UserProductController::class, 'index'])->middleware('permission:users.products.view');
    });

    Route::prefix("profile")->group(function () {
        Route::get('/', [ProfileController::class, 'show']);
        Route::put('/', [ProfileController::class, 'update']);
        Route::put('/password', [ProfileController::class, 'changePassword']);
    });

    Route::prefix("user-products")->group(function () {
        Route::post('/assign', [UserProductController::class, 'assign'])->middleware('permission:products.assign');
        Route::get('/mine', [UserProductController::class, 'mine']);
    });

    Route::prefix("products")->group(function () {
        Route::get('/', [ProductController::class, 'index'])->middleware('permission:products.list');
        Route::post('/', [ProductController::class, 'store'])->middleware('permission:products.create');
        Route::put('/{product}', [ProductController::class, 'update'])->middleware('permission:products.update');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->middleware('permission:products.delete');

        Route::get('/{product}', [ProductController::class, 'show']);
    });
});
