<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DepositRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminDepositController extends Controller
{
    /**
     * 📥 استلام طلب الشحن من العميل وحفظه في قاعدة البيانات كـ (قيد الانتظار)
     */
    public function store(Request $request)
    {
        // التحقق من صحة البيانات المدخلة ومنع تكرار رقم حركة شام كاش
        $request->validate([
            'amount' => 'required|numeric|min:1000',
            'transaction_number' => 'required|string|unique:deposit_requests,transaction_number',
        ]);

        // إنشاء السجل المالي الجديد لحساب العميل الحالي
        DepositRequest::create([
            'user_id' => Auth::id(),
            'amount' => $request->amount,
            'transaction_number' => $request->transaction_number,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('deposit_success', 'تم إرسال إشعار الحركة بنجاح! سيقوم فريق شام بمطابقة رقم عملية شام كاش وشحن رصيدك فوراً.');
    }

    /**
     * 🛡️ عرض لوحة التحكم الخاصة بالإدارة لمراجعة تذاكر الحوالات الواردة
     */
    public function index()
    {
        // حماية أمنية: نتحقق أن الحساب الذي يحاول الدخول هو الأدمن (عبر الإيميل أو الصلاحية)
        if (!str_contains(Auth::user()->email, 'admin')) {
            return redirect('/')->with('error', 'عذراً، هذه اللوحة مخصصة لإدارة منصة شام فقط!');
        }

        // جلب كافة طلبات الشحن مع بيانات أصحابها من الأحدث للأقدم
        $requests = DepositRequest::with('user')->latest()->get();
        return view('admin.deposits', compact('requests'));
    }

    /**
     * ✅ دالة الموافقة: مطابقة الدفعة بنجاح وضخ الرصيد حياً في محفظة العميل
     */
    public function approve($id)
    {
        $deposit = DepositRequest::findOrFail($id);

        // التأكد من أن الطلب لم يتم التعديل عليه مسبقاً لحماية البيانات
        if ($deposit->status == 'pending') {
            // جلب العميل وزيادة رصيده في جدول المستخدمين مباشرة
            $user = $deposit->user;
            $user->balance += $deposit->amount;
            $user->save();

            // تحويل حالة تذكرة الشحن إلى مقبولة
            $deposit->update(['status' => 'approved']);
        }

        return redirect()->back()->with('success', 'تم اعتماد الحوالة بنجاح وضخ الرصيد في محفظة العميل كالليرة الذهب! 💰');
    }

    /**
     * ❌ دالة الرفض: إلغاء الطلب في حال كانت بيانات التحويل غير مطابقة وتنبيه المستخدم
     */
    public function reject($id)
    {
        $deposit = DepositRequest::findOrFail($id);
        
        if ($deposit->status == 'pending') {
            // تحديث حالة الطلب إلى مرفوض دون المساس برصيد الحساب
            $deposit->update(['status' => 'rejected']);
        }
        
        return redirect()->back()->with('success', 'تم رفض الطلب بنجاح وإغلاق التذكرة المالية.');
    }
}