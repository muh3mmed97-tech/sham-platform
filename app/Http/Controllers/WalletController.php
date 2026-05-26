<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    /**
     * عرض صفحة المحفظة الرقمية وحساب المستخدم الشخصي
     */
    public function index()
    {
        // جلب بيانات العميل الحالي لمعرفة رصيده
        $user = Auth::user();
        
        // نتحقق إذا كان حقل الرصيد wallet_balance غير موجود في جدول المستخدمين، نعتبره 0 افتراضياً
        $balance = $user->wallet_balance ?? 0;

        // افتراضياً نرسل العميل لواجهة الحساب (إذا كانت متوفرة باسم حسابي أو محفظتي)
        // إذا كان اسم ملف الواجهة عندك مختلف (مثل account أو profile) يمكنك تعديله هنا
        return view('account', compact('user', 'balance'));
    }

    /**
     * معالجة طلبات شحن الرصيد الفورية في المحفظة
     */
    public function deposit(Request $request)
    {
        // التحقق الصارم من قيمة المبلغ المراد شحنه
        $request->validate([
            'amount' => 'required|numeric|min:500',
        ]);

        $user = Auth::user();
        
        // إضافة المبلغ الجديد إلى رصيد المحفظة الحالي
        $user->wallet_balance = ($user->wallet_balance ?? 0) + $request->amount;
        $user->save();

        // العودة مع رسالة نجاح فخمة بروح منصة شام
        return redirect()->back()->with('success', 'تم تحديث رصيد محفظتك الرقمية بنجاح بنظام أمان شام الفوري!');
    }
}