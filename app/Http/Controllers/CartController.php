<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * 🛒 عرض صفحة سلة مشتريات منصة شام حياً من الداتابيز
     */
    public function index()
    {
        // جلب سلة المستخدم المتصل الحالية
        $cart = Cart::where('user_id', Auth::id())->first();
        
        // جلب العناصر المرتبطة بالسلة مع تفاصيل المنتجات عبر الـ DB مباشرة لضمان الأمان والتوافق
        $cartItems = $cart 
            ? DB::table('cart_items')
                ->join('products', 'cart_items.product_id', '=', 'products.id')
                ->where('cart_items.cart_id', $cart->id)
                ->select('cart_items.*', 'products.name as product_name', 'products.price as product_price', 'products.image as product_image')
                ->get()
            : collect();

        return view('cart-page', compact('cartItems'));
    }

    /**
     * 📥 إضافة منتج إلى السلة أو زيادة كميته حياً عبر استعلامات الـ DB المباشرة
     */
    public function add($id)
    {
        $product = Product::findOrFail($id);

        // 1. جلب سلة المستخدم أو إنشاؤها فوراً إذا كانت فارغة
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        // 2. التحقق إذا كان المنتج موجوداً مسبقاً داخل عناصر السلة عبر الـ DB
        $cartItem = DB::table('cart_items')
            ->where('cart_id', $cart->id)
            ->where('product_id', $id)
            ->first();

        if ($cartItem) {
            // إذا كان موجوداً، نزود الكمية بمقدار 1
            DB::table('cart_items')
                ->where('id', $cartItem->id)
                ->increment('quantity');
        } else {
            // إذا كان جديداً، ننشئ سجلاً فريش في جدول العناصر
            DB::table('cart_items')->insert([
                'cart_id' => $cart->id,
                'product_id' => $id,
                'quantity' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        return redirect()->back()->with('success', 'تم إضافة ' . $product->name . ' إلى سلتك بنجاح! 🎉🛒');
    }

    /**
     * ➕ زيادة كمية المنتج بمقدار 1 من داخل صفحة السلة (دعم المعرّفين لعدم التعليق)
     */
    public function increase($id)
    {
        $cart = Cart::where('user_id', Auth::id())->firstOrFail();
        
        // البحث عن العنصر سواءً كان المُمرر هو id السجل أو product_id
        DB::table('cart_items')
            ->where('cart_id', $cart->id)
            ->where(function($query) use ($id) {
                $query->where('id', $id)->orWhere('product_id', $id);
            })
            ->increment('quantity');

        return redirect()->back()->with('success', 'تم تحديث الكمية بالزيادة.');
    }

    /**
     * ➖ نقصان كمية المنتج بمقدار 1 من داخل صفحة السلة
     */
    public function decrease($id)
    {
        $cart = Cart::where('user_id', Auth::id())->firstOrFail();
        
        $cartItem = DB::table('cart_items')
            ->where('cart_id', $cart->id)
            ->where(function($query) use ($id) {
                $query->where('id', $id)->orWhere('product_id', $id);
            })
            ->first();

        if ($cartItem) {
            if ($cartItem->quantity > 1) {
                DB::table('cart_items')->where('id', $cartItem->id)->decrement('quantity');
            } else {
                DB::table('cart_items')->where('id', $cartItem->id)->delete();
            }
        }

        return redirect()->back()->with('success', 'تم تحديث الكمية بالنقصان.');
    }

    /**
     * 🗑️ إزالة منتج نهائياً من السلة (حل مشكلة التعليق القطعي)
     */
    public function remove($id)
    {
        $cart = Cart::where('user_id', Auth::id())->firstOrFail();
        
        // حذف العنصر فوراً سواءً كان الممرر هو معرف السجل أو معرف المنتج الصافي
        DB::table('cart_items')
            ->where('cart_id', $cart->id)
            ->where(function($query) use ($id) {
                $query->where('id', $id)->orWhere('product_id', $id);
            })
            ->delete();

        return redirect()->back()->with('success', 'تم إزالة المنتج من السلة بنجاح.');
    }

    /**
     * 💳 معالجة الدفع الفوري عبر محفظة شام كاش وخصم الرصيد والمخزون حياً
     */
    public function checkout(Request $request)
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        if (!$cart) {
            return redirect()->back()->with('error', 'سلتك فارغة تماماً، لا يمكن إتمام العملية!');
        }

        $cartItems = DB::table('cart_items')->where('cart_id', $cart->id)->get();
        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'سلتك فارغة تماماً، لا يمكن إتمام العملية!');
        }

        $userId = Auth::id();
        $user = DB::table('users')->where('id', $userId)->first();

        // حساب إجمالي قيمة الفاتورة الكلية حياً
        $totalPrice = 0;
        foreach ($cartItems as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $totalPrice += $product->price * $item->quantity;
            }
        }

        // التحقق المالي الصارم
        if ($user->balance < $totalPrice) {
            return redirect()->back()->with('error', 'عذراً! رصيدك الحالي في شام كاش لا يكفي لإتمام الشراء. يرجى شحن محفظتك أولاً.');
        }

        $orderId = DB::transaction(function () use ($userId, $totalPrice, $cartItems, $cart) {
            
            // خصم الرصيد من محفظة شام كاش العميل
            DB::table('users')->where('id', $userId)->decrement('balance', $totalPrice);

            // إنشاء رأس الفاتورة
            $order = DB::table('orders')->insertGetId([
                'user_id' => $userId,
                'invoice_number' => 'SHAM-INV-' . time() . '-' . rand(10, 99),
                'total_price' => $totalPrice,
                'payment_status' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ترحيل المواد وتحديث مخازن التجار حياً
            foreach ($cartItems as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    DB::table('order_items')->insert([
                        'order_id' => $order,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $product->price,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $product->quantity = max(0, $product->quantity - $item->quantity);
                    $product->save();
                }
            }

            // تنظيف السلة بعد نجاح الدفع والترحيل المالي
            DB::table('cart_items')->where('cart_id', $cart->id)->delete();

            return $order;
        });

        return redirect()->route('cart.invoice', $orderId)->with('success', 'تمت عملية الشراء بنجاح وصرف الفاتورة كالليرة الذهب! 🎉');
    }

    /**
     * 🧾 جلب وعرض بيانات الفاتورة الرقمية الرسمية للمستخدم
     */
    public function viewInvoice($id)
    {
        $order = DB::table('orders')->where('id', $id)->where('user_id', Auth::id())->first();
        if (!$order) {
            return redirect('/')->with('error', 'عذراً، الفاتورة المطلوبة غير موجودة أو لا تملك الصلاحية لعرضها.');
        }

        $items = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('order_items.order_id', $id)
            ->select('order_items.*', 'products.name as product_name')
            ->get();

        return view('invoice-view', compact('order', 'items'));
    }
}