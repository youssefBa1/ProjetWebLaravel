<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])
    ->name('page.home');

Route::get('/movies', [MediaController::class, 'movies'])->name('media.movie.index');
Route::get('/tv-shows', [MediaController::class, 'tvShows'])->name('media.tv.index');
Route::get('/albums', [MediaController::class, 'albums'])->name('media.album.index');
Route::get('/media/search', [MediaController::class, 'search'])->name('media.search');
Route::get('/media/{type}/{externalId}', [MediaController::class, 'show'])
    ->whereIn('type', ['movie', 'tv_show', 'album'])->name('media.show');
Route::get('/shop', [ProductController::class, 'index'])->name('shop.index');
Route::get('/shop/products/{product}', [ProductController::class, 'show'])->name('shop.products.show');

Route::middleware(['auth', 'not-banned'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
    Route::post('/cart/products/{product}', [CartController::class, 'store'])->name('cart.items.store');
    Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.items.update');
    Route::delete('/cart/items/{item}', [CartController::class, 'destroy'])->name('cart.items.destroy');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/orders/{order}', [CheckoutController::class, 'show'])->name('orders.show');
    Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');
    Route::post('/media/{type}/{externalId}/reviews', [ReviewController::class, 'store'])
        ->whereIn('type', ['movie', 'tv_show', 'album'])->name('reviews.store');
    Route::patch('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::post('/reviews/{review}/likes', [ReviewController::class, 'like'])->name('reviews.likes.store');
    Route::delete('/reviews/{review}/likes', [ReviewController::class, 'unlike'])->name('reviews.likes.destroy');
    Route::post('/reviews/{review}/reports', [ReviewController::class, 'report'])->name('reviews.reports.store');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'not-banned', 'permission:admin.access'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::patch('/reports/{report}/status', [ReportController::class, 'update'])->name('reports.update');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/ban', [UserController::class, 'ban'])->name('users.ban');
    Route::patch('/users/{user}/unban', [UserController::class, 'unban'])->name('users.unban');
    Route::resource('products', AdminProductController::class)->except('show')->names('products');
});
