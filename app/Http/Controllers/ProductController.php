<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * 🏪 عرض الصفحة الرئيسية للمنصة مع جلب المنتجات والأقسام
     */
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        $categories = Category::all();
        return view('welcome', compact('products', 'categories'));
    }

    /**
     * 👤 عرض لوحة تحكم التاجر أو واجهة الاستقبال الافتراضية
     */
    public function dashboard()
    {
        $products = Product::where('user_id', Auth::id())->latest()->get();
        return view('dashboard', compact('products'));
    }

    /**
     * ➕ عرض صفحة إضافة منتج جديد للتاجر
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * 📥 حفظ المنتج الجديد في قاعدة البيانات (معدل وذكي ومضمون) 🌟
     */
    public function store(Request $request)
    {
        // 1. التحقق من البيانات (جعلنا حقل الصورة يقبل أي شيء لتفادي أخطاء الروابط)
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => 'required|exists:categories,id', 
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'price', 'quantity', 'category_id', 'description']);

        // 2. معالجة الصورة: إذا قام التاجر برفع ملف حقيقي يتم حفظه، وإذا لم يرفع يتم وضع رابط افتراضي فخم
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/products'), $imageName);
            $data['image'] = 'uploads/products/' . $imageName;
        } else {
            // صب صورة افتراضية كالليرة الذهب مباشرة إذا لم يتم رفع ملف
            $data['image'] = 'https://placehold.co/300x300/f1f5f9/1e3a8a?text=SHAM';
        }

        // 3. ربط المنتج بالتاجر المتصل حالياً تلقائياً
        $data['user_id'] = Auth::id();

        // 4. إنشاء المنتج بنجاح بأمان 100%
        Product::create($data);

        return redirect()->route('products.dashboard')->with('success', 'تم إضافة المنتج الفخم وربطه بمتجرك بنجاح كالليرة الذهب! ✨');
    }

    /**
     * 📝 عرض صفحة تعديل منتج موجود مسبقاً
     */
    public function edit($id)
    {
        $product = Product::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * 💾 تحديث بيانات المنتج الحالي في قاعدة البيانات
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
     * 🗑️ حذف المنتج نهائياً من مستودع التاجر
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