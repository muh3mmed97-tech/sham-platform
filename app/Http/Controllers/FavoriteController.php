<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * 1️⃣ دالة عرض صفحة المنتجات المفضلة للمستخدم (حل مشكلة الخطأ الحالي)
     */
    public function index()
    {
        // جلب المنتجات المفضلة الخاصة بالمستخدم الحالي فقط مع بيانات المنتج المرتبط بها
        $favorites = Favorite::where('user_id', Auth::id())->with('product')->get();

        // إرسال البيانات إلى واجهة المفضلة
        return view('favorites', compact('favorites'));
    }

    /**
     * 2️⃣ دالة تفعيل أو إلغاء المنتج من المفضلة بشكل آمن ومحمي مية بالمية
     */
    public function toggle(Request $request, $id = null)
    {
        // سحب الـ ID الخاص بالمنتج سواء من الرابط أو الفورم
        $productId = $id ?? $request->input('product_id');

        // التأكد من وجود المنتج في قاعدة البيانات
        $product = Product::findOrFail($productId);

        // التحقق إن كان المنتج مضافاً مسبقاً
        $favorite = Favorite::where('user_id', Auth::id())
                            ->where('product_id', $product->id)
                            ->first();

        if ($favorite) {
            // إذا كان موجوداً، قم بإلغائه
            $favorite->delete();
            return redirect()->back()->with('success', 'تم إزالة المنتج من قائمة المفضلة بنجاح.');
        } else {
            // إذا لم يكن موجوداً، قم بإنشائه بشكل صريح لمنع خطأ الـ Integrity constraint
            $newFavorite = new Favorite();
            $newFavorite->user_id = Auth::id();
            $newFavorite->product_id = $product->id;
            $newFavorite->save();

            return redirect()->back()->with('success', 'تم إضافة المنتج إلى قائمة المفضلة بنجاح.');
        }
    }
}