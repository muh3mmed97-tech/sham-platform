<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket; // تأكد أن اسم الموديل مطابق لجداول الداتابيز عندك
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    /**
     * عرض صفحة الدعم الفني وتذاكر المستخدم
     */
    public function index()
    {
        // جلب التذاكر الخاصة بالخدمات الشخصية للمستخدم الحالي
        $tickets = Ticket::where('user_id', Auth::id())
                         ->orderBy('created_at', 'desc')
                         ->get();

        // إرسال المتغيرات كاملة إلى الواجهة الفخمة لمنصة شام
        return view('support.index', compact('tickets'));
    }

    /**
     * استقبال وحفظ تذكرة دعم فني جديدة بالملي
     */
    public function store(Request $request)
    {
        // التحقق الصارم من مدخلات تذكرة الدعم
        $request->validate([
            'subject'    => 'required|string|max:255',
            'department' => 'required|string',
            'message'    => 'required|string',
        ]);

        // إنشاء وتخزين التذكرة بنظام أمان منصة شام
        Ticket::create([
            'user_id'    => Auth::id(),
            'subject'    => $request->subject,
            'department' => $request->department,
            'message'    => $request->message,
            'status'     => 'open', // الحالة الافتراضية قيد الانتظار
        ]);

        // العودة مع رسالة نجاح منبثقة فخمة
        return redirect()->back()->with('success', 'تم إرسال تذكرتك الفورية بنجاح. فريق دعم منصة شام سيقوم بالرد عليك قريبا.');
    }
}