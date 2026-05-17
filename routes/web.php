<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;

/*
|--------------------------------------------------------------------------
| مسارات واجهة زبائن متجر مدى الرئيسي (متاحة للجميع فوراً)
|--------------------------------------------------------------------------
*/

// مسار الصفحة الرئيسية للمتجر للزبائن (يعرض المعروضات والأقسام)
Route::get('/', function () {
    return view('index', [
        'products' => \App\Models\Product::latest()->get(),
        'categories' => \App\Models\Category::all()
    ]);
})->name('index');

// مسار صفحة حسابي الشاملة بنظام ترينديول النظيف والجديد
Route::get('/account', function () {
    return view('account');
})->name('account');


/*
|--------------------------------------------------------------------------
| مسارات نظام المصادقة والـ Auth
|--------------------------------------------------------------------------
*/
Route::get('login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::get('register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);

// تم توجيه الـ /home هنا ليقرأ مباشرة من الواجهة الجديدة بدلاً من القوالب القديمة الزرقاء
Route::get('/home', function() {
    return redirect()->route('account');
});


/*
|--------------------------------------------------------------------------
| مسارات بوابة التاجر ولوحة التحكم المحمية (Admin Panel)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // مسار تحديث كميات المخزون السريع عبر الـ Ajax للتاجر
    Route::post('admin/products/{id}/update-quantity', [ProductController::class, 'updateQuantity'])->name('admin.products.updateQuantity');
    
    // مسارات الموارد الكاملة لجدول إدارة المنتجات (عرض، إضافة، تعديل، حذف)
    Route::resource('admin/products', ProductController::class)->names([
        'index'   => 'admin.products.index',
        'create'  => 'admin.products.create',
        'store'   => 'admin.products.store',
        'edit'    => 'admin.products.edit',
        'update'  => 'admin.products.update',
        'destroy' => 'admin.products.destroy',
    ]);
});