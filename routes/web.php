<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\WalletController;

/*
|--------------------------------------------------------------------------
| Web Routes - منصة شام (SHAM) الفخمة المحدثة بالكامل لعام 2026
|--------------------------------------------------------------------------
*/

// 1️⃣ المسارات العامة (متاحة للجميع بدون تسجيل دخول)
Route::get('/', [HomeController::class, 'index'])->name('home');

// مسارات سلة المشتريات الفورية
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/increase/{id}', [CartController::class, 'increase'])->name('cart.increase');
Route::get('/cart/decrease/{id}', [CartController::class, 'decrease'])->name('cart.decrease');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');


// 2️⃣ المسارات المحمية بنظام تسجيل الدخول (يجب أن يكون العميل مسجلاً للدخول)
Route::middleware(['auth'])->group(function () {

    // 👤 إعدادات الحساب والمحفظة الرقمية الفخمة لـ SHAM
    Route::get('/account', [WalletController::class, 'index'])->name('account.wallet');
    Route::post('/wallet/deposit', [WalletController::class, 'deposit'])->name('wallet.deposit');
    
    // ⚙️ مسارات الملف الشخصي (تم التحديث هنا ليدعم POST و PATCH معاً لحل المشكلة جذرياً)
    Route::get('/profile/edit', [HomeController::class, 'editProfile'])->name('profile.edit');
    Route::match(['post', 'patch'], '/profile/update', [HomeController::class, 'updateProfile'])->name('profile.update');

    // 📦 سجل طلباتي الحالية والفواتير
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/place-order', [OrderController::class, 'placeOrder'])->name('order.place');

    // ❤️ المنتجات المفضلة الموحدة
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/toggle/{id}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // ⭐ التقييمات والمراجعات التفاعلية بالنجوم
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/store', [ReviewController::class, 'store'])->name('reviews.store');

    // 🛠️ مركز المساعدة والدعم الفني الفوري
    Route::get('/support', [SupportController::class, 'index'])->name('support.index');
    Route::post('/support/store', [SupportController::class, 'store'])->name('support.store');

});

// 3️⃣ مسارات تسجيل الدخول والخروج الافتراضية للمنصة
Auth::routes(); 
Route::get('/logout', function() {
    Auth::logout();
    return redirect('/');
});