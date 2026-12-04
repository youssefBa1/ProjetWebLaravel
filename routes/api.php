<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReviewController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('auth.login');
    Route::apiResource('media', MediaController::class)->only(['index', 'show'])->parameters(['media' => 'media']);
    Route::apiResource('product', ProductController::class)->only(['index', 'show']);
    Route::apiResource('review', ReviewController::class)->only(['index', 'show']);

    Route::middleware(['auth:sanctum', 'not-banned'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::get('/me', [AuthController::class, 'me'])->name('auth.me');
        Route::post('/review', [ReviewController::class, 'store'])->name('review.store');
        Route::put('/review/{review}', [ReviewController::class, 'update'])->name('review.update');
    });
});
