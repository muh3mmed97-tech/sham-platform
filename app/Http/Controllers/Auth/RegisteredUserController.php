<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * عرض صفحة تسجيل العميل العادي (الافتراضية بالسيستم)
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * حفظ حساب العميل العادي (الافتراضية بالسيستم)
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // عميل عادي
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect(route('products.index', absolute: false));
    }

    /**
     * 🏪 التاجر: عرض صفحة إنشاء حساب التاجر بمتطلباته الزائدة
     */
    public function createVendor(): View
    {
        return view('auth.register-vendor');
    }

    /**
     * 🏪 التاجر: استقبال متطلبات التاجر الزائدة وحفظه بالسيستم
     */
    public function storeVendor(Request $request): RedirectResponse
    {
        // التحقق من متطلبات التاجر الزائدة بالملي حماية للسيستم
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'store_name' => ['required', 'string', 'max:255'],
            'commercial_register' => ['required', 'string', 'max:255'], // رقم السجل أو الهوية
            'phone_number' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'vendor', // 🌟 وسم الحساب كـ تاجر معتمد
            'store_name' => $request->store_name,
            'commercial_register' => $request->commercial_register,
            'phone_number' => $request->phone_number,
        ]);

        event(new Registered($user));
        Auth::login($user);

        // توجيهه مباشرة للوحة التحكم الخاصة بالتجار لإضافة منتجاته الحين
        return redirect()->route('products.dashboard')->with('success', 'أهلاً بك يا أبا شام في منصة التجار! تم إنشاء متجرك بنجاح كالليرة الذهب.');
    }
}