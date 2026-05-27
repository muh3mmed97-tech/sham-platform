<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * 🏪 عرض الصفحة الرئيسية للمنصة مع تفعيل فلترة الأقسام حياً 🌟
     */
    public function index(Request $request)
    {
        // 1. جلب جميع الأقسام لعرضها بشريط التصفح العلوي
        $categories = Category::all();

        // 2. بناء استعلام جلب المنتجات مع القسم الخاص بها
        $query = Product::with('category');

        // 3. التحقق إذا كان هناك قسم محدد قادم من الرابط لفلترة المنتجات على أساسه
        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        // 4. جلب المنتجات المفلترة مرتبة من الأحدث إلى الأقدم
        $products = $query->latest()->get();

        return view('welcome', compact('products', 'categories'));
    }

    /**
     * 👤 عرض لوحة تحكم التاجر الفعالة
     */
    public function dashboard()
    {
        $products = Product::where('user_id', Auth::id())->latest()->get();
        return view('dashboard', compact('products'));
    }

    /**
     * ➕ عرض صفحة إضافة منتج جديد
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * 📥 حفظ المنتج الجديد في قاعدة البيانات وحسم مشكلة الـ Slug
     */
    public function store(Request $request)
    {
        // 1. التحقق من البيانات
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => 'required|exists:categories,id', 
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'price', 'quantity', 'category_id', 'description']);

        // 2. توليد الـ Slug حياً هنا لتفادي خطأ الداتابيز
        $data['slug'] = Str::slug($request->name) ?: 'product-' . time() . '-' . rand(10, 99);

        // 3. معالجة الصورة
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/products'), $imageName);
            $data['image'] = 'uploads/products/' . $imageName;
        } else {
            $data['image'] = 'https://placehold.co/300x300/f1f5f9/1e3a8a?text=SHAM';
        }

        // 4. ربط المنتج بالتاجر المتصل حالياً تلقائياً
        $data['user_id'] = Auth::id();

        // 5. إنشاء المنتج بأمان 100% 🚀
        Product::create($data);

        return redirect()->route('products.dashboard')->with('success', 'تم إضافة المنتج الفخم وربطه بمتجرك بنجاح كالليرة الذهب! ✨');
    }

    /**
     * 📝 عرض صفحة تعديل منتج
     */
    public function edit($id)
    {
        $product = Product::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * 💾 تحديث بيانات المنتج
     */
    public function update(Request $request, $id)
    {
        $product = Product::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'price', 'quantity', 'category_id', 'description']);
        $data['slug'] = Str::slug($request->name) ?: 'product-' . time() . '-' . rand(10, 99);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($product->image && file_exists(public_path($product->image))) {
                @unlink(public_path($product->image));
            }

            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/products'), $imageName);
            $data['image'] = 'uploads/products/' . $imageName;
        }

        $product->update($data);

        return redirect()->route('products.dashboard')->with('success', 'تم تحديث بيانات المنتج بنجاح! 🔄');
    }

    /**
     * 🗑️ حذف المنتج نهائياً
     */
    public function destroy($id)
    {
        $product = Product::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ($product->image && file_exists(public_path($product->image))) {
            @unlink(public_path($product->image));
        }

        $product->delete();

        return redirect()->route('products.dashboard')->with('success', 'تم حذف المنتج من مستودعك بنجاح.');
    }
}