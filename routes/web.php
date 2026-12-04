<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])
    ->name('page.home');

Route::middleware(['auth', 'not-banned'])->group(function () {
    Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'not-banned', 'permission:admin.access'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
});
