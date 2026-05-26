<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * عرض سجل الطلبات الخاص بالمستخدم الحالي ديناميكياً
     */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())->latest()->get();
        return view('my-orders', compact('orders'));
    }
}