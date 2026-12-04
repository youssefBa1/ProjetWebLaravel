<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])
    ->name('page.home');

Route::get('/movies', [MediaController::class, 'movies'])->name('media.movie.index');
Route::get('/tv-shows', [MediaController::class, 'tvShows'])->name('media.tv.index');
Route::get('/albums', [MediaController::class, 'albums'])->name('media.album.index');
Route::get('/media/search', [MediaController::class, 'search'])->name('media.search');
Route::get('/media/{type}/{externalId}', [MediaController::class, 'show'])
    ->whereIn('type', ['movie', 'tv_show', 'album'])->name('media.show');

Route::middleware(['auth', 'not-banned'])->group(function () {
    Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'not-banned', 'permission:admin.access'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
});
