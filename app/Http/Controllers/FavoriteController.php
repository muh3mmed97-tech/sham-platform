<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    // 1. عرض صفحة المنتجات المفضلة للزبون الحالي
    public function index()
    {
        $favorites = Favorite::where('user_id', auth()->id())->with('product')->latest()->get();
        return view('favorites.index', compact('favorites'));
    }

    // 2. إضافة أو إزالة المنتج من المفضلة تلقائياً (Toggle)
    public function toggle(Product $product)
    {
        $userId = auth()->id();

        // فحص هل المستخدم معجب بالمنتج مسبقاً؟
        $favorite = Favorite::where('user_id', $userId)->where('product_id', $product->id)->first();

        if ($favorite) {
            $favorite->delete();
            return back()->with('success', 'تم إزالة المنتج من قائمة الإعجابات.');
        } else {
            Favorite::create([
                'user_id' => $userId,
                'product_id' => $product->id
            ]);
            return back()->with('success', 'تم إضافة المنتج إلى قائمة الإعجابات الخاص بك 🤍');
        }
    }
}