<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\AdminDepositController;
use App\Http\Controllers\ProfileController;

// 1. مسارات الزوار والصفحة الرئيسية
Route::get('/', [ProductController::class, 'index'])->name('products.index');

// 2. مسارات الحسابات المحمية (تتطلب تسجيل الدخول)
Route::middleware(['auth'])->group(function () {

    // الروت الافتراضي للاستقبال لمنع أخطاء حزم الحماية
    Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // 🛒 مسارات نظام سلة المشتريات بالملي
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/decrease/{id}', [CartController::class, 'decrease'])->name('cart.decrease');
    Route::post('/cart/increase/{id}', [CartController::class, 'increase'])->name('cart.increase');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // 💳 مسارات تأكيد الشراء وإصدار الفاتورة الرقمية حياً عبر محفظة شام كاش
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/cart/invoice/{id}', [CartController::class, 'viewInvoice'])->name('cart.invoice');

    // 💖 مسارات نظام المفضلة (القلوب الحية)
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/toggle/{id}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // 🏪 مسارات لوحة تحكم التاجر
    Route::get('/vendor/dashboard', [ProductController::class, 'dashboard'])->name('products.dashboard');
    Route::get('/vendor/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/vendor/products/store', [ProductController::class, 'store'])->name('products.store');
    Route::get('/vendor/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::post('/vendor/products/{id}/update', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/vendor/products/{id}/destroy', [ProductController::class, 'destroy'])->name('products.destroy');

    // 💰 مسارات نظام إيداعات محفظة "شام كاش"
    Route::post('/deposit/store', [AdminDepositController::class, 'store'])->name('deposit.store');
    Route::get('/admin/deposits', [AdminDepositController::class, 'index'])->name('admin.deposits');
    Route::get('/admin/deposits/approve/{id}', [AdminDepositController::class, 'approve'])->name('admin.deposits.approve');
    Route::get('/admin/deposits/reject/{id}', [AdminDepositController::class, 'reject'])->name('admin.deposits.reject');
});

require __DIR__.'/auth.php';