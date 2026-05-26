<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    // 1. عرض جدول كافة طلبات المنصة للآدمن
    public function index()
    {
        // جلب الطلبات مع بيانات المستخدم الخاص بها وترتيبها من الأحدث للأقدم
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    // 2. تحديث حالة الطلب (معلق، قيد التجهيز، مشحون، ملغي)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,cancelled'
        ]);

        $order = Order::findOrFail($id);
        
        // منع التعديل إذا كان الطلب ملغياً ومسترد المبالغ سابقاً لعدم تكرار العملية
        if ($order->status === 'cancelled') {
            return redirect()->back()->with('error', 'هذا الطلب ملغي ومسترد الرصيد بالفعل.');
        }

        // السياسة المالية لـ مدى: إذا ألغى الآدمن الطلب، يعود المال فوراً لمحفظة المشتري
        if ($request->status === 'cancelled') {
            $user = User::findOrFail($order->user_id);
            $user->balance += $order->total_price;
            $user->save();
        }

        // حفظ الحالة الجديدة للطلب
        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'تم تحديث حالة الطلب بنجاح في منصة مدى.');
    }
}