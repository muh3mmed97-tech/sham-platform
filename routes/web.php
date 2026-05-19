<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| مسارات واجهة زبائن متجر مدى الرئيسي مع التصفية الديناميكية
|--------------------------------------------------------------------------
*/

Route::get('/', function (Request $request) {
    $query = \App\Models\Product::latest();

    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    $products = $query->get();
    $categories = \App\Models\Category::all();

    return view('index', compact('products', 'categories'));
})->name('index');

Route::get('/account', function () {
    return view('account');
})->name('account');

/*
|--------------------------------------------------------------------------
| نظام المصادقة السريع (Auth)
|--------------------------------------------------------------------------
*/
Route::get('login', function() {
    $user = \App\Models\User::first();
    if ($user) {
        Auth::login($user);
        return redirect()->route('account');
    }
    return "لا يوجد مستخدمين في قاعدة البيانات، يرجى إنشاء مستخدم أولاً.";
})->name('login');

Route::get('logout', function() {
    Auth::logout();
    return redirect()->route('index');
})->name('logout');

/*
|--------------------------------------------------------------------------
| مسارات السلة والمشتريات المحمية بالـ Auth
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // واجهة عرض السلة
    Route::get('/cart', function() {
        return view('cart');
    })->name('cart.index');
    
    // العمليات داخل السلة
    Route::get('/cart/add/{id}', [OrderController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update/{id}', [OrderController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/remove/{id}', [OrderController::class, 'removeCart'])->name('cart.remove');
    Route::post('/cart/checkout', [OrderController::class, 'checkout'])->name('cart.checkout');
    
    // شحن رصيد المحفظة الشخصية
    Route::post('/account/deposit', [OrderController::class, 'deposit'])->name('account.deposit');
    
    // سجل الطلبات وإلغاء الطلب
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.index');
    Route::post('/orders/cancel/{id}', [OrderController::class, 'cancelOrder'])->name('orders.cancel');

    /*
    |--------------------------------------------------------------------------
    | بوابة التاجر ولوحة التحكم
    |--------------------------------------------------------------------------
    */
    Route::post('admin/products/{id}/update-quantity', [ProductController::class, 'updateQuantity'])->name('admin.products.updateQuantity');
    
    Route::resource('admin/products', ProductController::class)->names([
        'index'   => 'admin.products.index',
        'create'  => 'admin.products.create',
        'store'   => 'admin.products.store',
        'edit'    => 'admin.products.edit',
        'update'  => 'admin.products.update',
        'destroy' => 'admin.products.destroy',
    ]);
});