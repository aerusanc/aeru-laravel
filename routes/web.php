<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// Beranda & katalog
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/special', [ShopController::class, 'special'])->name('shop.special');
Route::get('/shop/{category:slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/produk/{product:slug}', [ShopController::class, 'show'])->name('product.show');

// Pencarian
Route::get('/cari', [ShopController::class, 'search'])->name('search');
Route::get('/cari/saran', [ShopController::class, 'suggest'])->name('search.suggest');

// Berita, acara & promosi
Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{post:slug}', [PostController::class, 'show'])->name('posts.show');

// Keranjang
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah/{product:slug}', [CartController::class, 'add'])->name('cart.add');
Route::post('/keranjang/kupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');
Route::delete('/keranjang/kupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::patch('/keranjang/{key}', [CartController::class, 'update'])->where('key', '[0-9]+-[A-Za-z0-9]+')->name('cart.update');
Route::delete('/keranjang/{key}', [CartController::class, 'remove'])->where('key', '[0-9]+-[A-Za-z0-9]+')->name('cart.remove');

// Checkout (tamu boleh checkout) -> lanjut ke WhatsApp
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/checkout/selesai/{order:code}', [CheckoutController::class, 'done'])->name('checkout.done');

// Login & register
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:8,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Akun pelanggan
Route::middleware('auth')->prefix('akun')->name('account.')->group(function () {
    Route::get('/pesanan', [AccountController::class, 'orders'])->name('orders');
    Route::get('/pesanan/{order:code}', [AccountController::class, 'orderShow'])->name('orders.show');
    Route::post('/testimoni', [AccountController::class, 'storeTestimonial'])->name('testimonial');
});

// Panel admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', Admin\ProductController::class)->except('show');
    Route::get('/pesanan', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order:code}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/pesanan/{order:code}', [Admin\OrderController::class, 'update'])->name('orders.update');
    Route::get('/testimoni', [Admin\TestimonialController::class, 'index'])->name('testimonials.index');
    Route::patch('/testimoni/{testimonial}', [Admin\TestimonialController::class, 'toggle'])->name('testimonials.toggle');
    Route::delete('/testimoni/{testimonial}', [Admin\TestimonialController::class, 'destroy'])->name('testimonials.destroy');
});
