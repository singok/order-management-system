<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function() {

    // Auth Controller
    Route::controller(AuthController::class)->group(function () {
        Route::get('/logout', 'logout');
        Route::get('/user', 'listUsers');
    });

    // Order Controller
    Route::controller(OrderController::class)->group(function () {
        Route::get('/orders', 'list');
        Route::get('/orders/{id}', 'show');
        Route::post('/orders', 'store');
        Route::put('/orders/{id}', 'update');
        Route::delete('/orders/{id}', 'destroy');
        Route::patch('/orders/{id}/status', 'updateStatus');
    });
});
