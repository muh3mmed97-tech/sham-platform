<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * 🛒 عرض صفحة سلة مشتريات منصة شام
     */
    public function index()
    {
        return view('cart-page');
    }

    /**
     * ➕ إضافة منتج إلى السلة لأول مرة من الصفحة الرئيسية
     */
    public function add($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'تم إضافة المنتج إلى السلة بنجاح! 🎉');
    }

    /**
     * ➕ زيادة كمية المنتج بمقدار 1 من داخل السلة
     */
    public function increase($id)
    {
        $cart = session()->get('cart');
        
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'تم تحديث الكمية بالزيادة.');
    }

    /**
     * ➖ نقصان كمية المنتج بمقدار 1 من داخل السلة
     */
    public function decrease($id)
    {
        $cart = session()->get('cart');

        if (isset($cart[$id])) {
            if ($cart[$id]['quantity'] > 1) {
                $cart[$id]['quantity']--;
            } else {
                unset($cart[$id]);
            }
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'تم تحديث الكمية بالنقصان.');
    }

    /**
     * 🗑️ إزالة منتج نهائياً من السلة
     */
    public function remove($id)
    {
        $cart = session()->get('cart');

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'تم إزالة المنتج من السلة بنجاح.');
    }

    /**
     * 💳 معالجة الدفع الفوري عبر محفظة شام كاش وخصم الرصيد والمخزون
     */
    public function checkout(Request $request)
    {
        $cart = session()->get('cart');
        if (!$cart || count($cart) == 0) {
            return redirect()->back()->with('error', 'سلتك فارغة تماماً، لا يمكن إتمام العملية!');
        }

        // 🌟 جلب بيانات المستخدم المباشرة من قاعدة البيانات لتفادي خطأ الـ Collection 🌟
        $userId = Auth::id();
        $user = DB::table('users')->where('id', $userId)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'عذراً، لم يتم العثور على حساب المستخدم.');
        }
        
        // حساب إجمالي قيمة الفاتورة الكلية
        $totalPrice = 0;
        foreach ($cart as $details) {
            $totalPrice += $details['price'] * $details['quantity'];
        }

        // 🛑 التحقق المالي الصارم: هل رصيد محفظة شام كاش يغطي الفاتورة؟
        if ($user->balance < $totalPrice) {
            return redirect()->back()->with('error', 'عذراً! رصيدك الحالي في شام كاش لا يكفي لإتمام الشراء. يرجى شحن محفظتك أولاً.');
        }

        // استخدام نظام العمليات الآمنة Transaction لحماية تماسك البيانات
        $orderId = DB::transaction(function () use ($userId, $totalPrice, $cart) {
            
            // 💸 1. خصم القيمة الإجمالية فوراً من رصيد محفظة العميل بقاعدة البيانات
            DB::table('users')->where('id', $userId)->decrement('balance', $totalPrice);

            // 📝 2. إنشاء رأس الفاتورة في جدول الـ orders
            $order = DB::table('orders')->insertGetId([
                'user_id' => $userId,
                'invoice_number' => 'SHAM-INV-' . time() . '-' . rand(10, 99),
                'total_price' => $totalPrice,
                'payment_status' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 📦 3. ترحيل وتفصيل المواد داخل جدول الـ order_items وتحديث المخازن
            foreach ($cart as $id => $details) {
                DB::table('order_items')->insert([
                    'order_id' => $order,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // تحديث وخصم الكمية المتوفرة من المنتج في مستودع التاجر
                $product = Product::find($id);
                if ($product) {
                    $product->quantity = max(0, $product->quantity - $details['quantity']);
                    $product->save();
                }
            }

            return $order;
        });

        // 🧼 تفريغ السلة من الجلسة تماماً بعد نجاح العملية
        session()->forget('cart');

        // النقل التلقائي المباشر لصفحة الفاتورة الرقمية الفخمة
        return redirect()->route('cart.invoice', $orderId)->with('success', 'تمت عملية الشراء بنجاح وصرف الفاتورة كالليرة الذهب! 🎉');
    }

    /**
     * 🧾 جلب وعرض بيانات الفاتورة الرقمية الرسمية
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