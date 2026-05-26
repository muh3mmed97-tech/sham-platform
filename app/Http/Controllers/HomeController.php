<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    /**
     * عرض الصفحة الرئيسية للمتجر مع المنتجات والأقسام حياً
     */
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Product::query();

        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $products = $query->orderBy('created_at', 'desc')->get();
        return view('welcome', compact('products', 'categories'));
    }

    /**
     * عرض صفحة تعديل إعدادات الحساب الشخصي للعميل
     */
    public function editProfile()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * تحديث بيانات الملف الشخصي الفوري للعميل في قاعدة البيانات
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // التحقق من المدخلات بشكل صارم وآمن
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed', // الحقل اختياري في حال أراد تغيير كلمة المرور فقط
        ]);

        // تحديث الاسم والإيميل
        $user->name = $request->name;
        $user->email = $request->email;

        // إذا قام العميل بكتابة كلمة مرور جديدة يتم تشفيرها وحفظها
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'تم تحديث بيانات حسابك الشخصي بنجاح في منصة شام.');
    }
}