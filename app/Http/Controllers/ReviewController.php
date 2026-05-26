<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // عرض صفحة تقييمات المستخدم
    public function index()
    {
        // هنا يمكنك لاحقاً سحب تقييمات المستخدم الحقيقية من الداتابيز
        $reviews = []; 
        return view('reviews.index', compact('reviews'));
    }

    // حفظ تقييم جديد لمنتج
    public function store(Request $request, $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        return back()->with('success', 'شكراً لك! تم تسجيل تقييمك للمنتج بنجاح متاح للمراجعة ⭐️');
    }
}