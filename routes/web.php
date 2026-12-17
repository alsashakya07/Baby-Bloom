<?php
use App\Http\Controllers\{CartController, CheckoutController, OrderController, ProductController, ShopController, WishlistController};
use App\Http\Controllers\Admin\{BannerController, CategoryController, CouponController, DashboardController, OrderController as AdminOrderController, ProductController as AdminProductController, ReportController};
use Illuminate\Support\Facades\Route;
// Public shop
Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/search', [ShopController::class, 'search'])->name('search');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::post('/track-order', [OrderController::class, 'track'])->name('orders.track');
// Cart (guests via session, users via account)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
// Auth (Laravel Breeze: php artisan breeze:install blade)
require __DIR__.'/auth.php';
Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/payment/callback/{order}', [CheckoutController::class, 'paymentCallback'])->name('payment.callback');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});
// Admin — requires auth + is_admin (see App\Http\Middleware\EnsureIsAdmin)
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', AdminProductController::class)->except('show');
    Route::resource('categories', CategoryController::class)->only(['index','store','update','destroy']);
    Route::resource('orders', AdminOrderController::class)->only(['index','show','update']);
    Route::resource('coupons', CouponController::class)->only(['index','store','destroy']);
    Route::resource('banners', BannerController::class)->only(['index','store','destroy']);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

// Breeze customer area — added after `breeze:install` (Breeze had overwritten
// this file with its stock routes; Baby Bloom's shop routes were restored
// from backup and these were merged back in).
Route::get('/dashboard', function () {
    return auth()->user() && method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('orders.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});
