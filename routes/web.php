<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Customer\AccountController;
use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Products
Route::get('/collection', [ProductController::class, 'index'])->name('products.index');
Route::get('/fragrance/{slug}', [ProductController::class, 'show'])->name('products.show');

// Shopping Cart
Route::get('/bag', [CartController::class, 'index'])->name('cart.index');
Route::post('/bag/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/bag/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/bag/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/bag/mini', [CartController::class, 'getMiniCart'])->name('cart.mini');

// Checkout Flow (Guest & Customer)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// Payment & Orders
Route::get('/payment/{order_number}', [PaymentController::class, 'show'])->name('payment.show');
Route::post('/payment/{order_number}/simulate', [PaymentController::class, 'simulatePay'])->name('payment.simulate');
Route::post('/payment/{order_number}/proof', [PaymentController::class, 'uploadProof'])->name('payment.proof');
Route::get('/order/{order_number}/invoice', [PaymentController::class, 'invoice'])->name('order.invoice');

// ===== ORDER TRACKING (Public / Guest) =====
Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');
Route::get('/tracking/{order_number}', [TrackingController::class, 'show'])->name('tracking.show');

// ===== CUSTOMER AUTHENTICATION =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('customer.login.submit');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('customer.register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('customer.register.submit');
});
Route::post('/logout', [CustomerAuthController::class, 'logout'])->middleware('auth')->name('customer.logout');

// ===== CUSTOMER ACCOUNT AREA =====
Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [AccountController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{order_number}', [AccountController::class, 'showOrder'])->name('orders.show');
    Route::post('/orders/{order_number}/review', [AccountController::class, 'storeReview'])->name('orders.review');
    Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
    Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password', [AccountController::class, 'updatePassword'])->name('password.update');
});

// Editorial / Brand Pages
Route::view('/atelier', 'pages.atelier')->name('atelier');
Route::view('/contact', 'pages.contact')->name('contact');

// Admin Panel & Content Management
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [\App\Http\Controllers\Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Admin\AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [\App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // Products Catalog Management
        Route::resource('products', \App\Http\Controllers\Admin\ProductController::class)->except(['show']);

        // Olfactory Categories Management
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except(['show', 'create', 'edit']);

        // Orders & Transactions Management
        Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::patch('/orders/{order}/tracking', [\App\Http\Controllers\Admin\OrderController::class, 'updateOrderStatus'])->name('orders.updateOrderStatus');
    });
});
