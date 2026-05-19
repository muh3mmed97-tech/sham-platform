<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * إضافة منتج إلى السلة
     */
    public function addToCart($id)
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
        return redirect()->back()->with('success', 'تم إضافة المنتج إلى السلة بنجاح!');
    }

    /**
     * تحديث كمية المنتج في السلة
     */
    public function updateCart(Request $request, $id)
    {
        if ($id && $request->has('quantity')) {
            $cart = session()->get('cart', []);
            
            if (isset($cart[$id])) {
                $quantity = intval($request->quantity);
                
                if ($quantity <= 0) {
                    unset($cart[$id]);
                } else {
                    $cart[$id]["quantity"] = $quantity;
                }
                
                session()->put('cart', $cart);
                return redirect()->back()->with('success', 'تم تحديث كمية السلة بنجاح!');
            }
        }
        return redirect()->back()->with('error', 'فشل في تحديث السلة.');
    }

    /**
     * حذف منتج من السلة نهائياً
     */
    public function removeCart(Request $request, $id)
    {
        if ($id) {
            $cart = session()->get('cart', []);
            if (isset($cart[$id])) {
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'تم إزالة المنتج من السلة!');
        }
        return redirect()->back()->with('error', 'فشل في إزالة المنتج.');
    }

    /**
     * تأكيد الشراء مع الخصم الإجباري والصريح من رصيد المحفظة
     */
    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'السلة فارغة حالياً!');
        }

        $total = 0;
        foreach ($cart as $item) {
            $price = isset($item['price']) ? floatval($item['price']) : 0;
            $qty = isset($item['quantity']) ? intval($item['quantity']) : 1;
            $total += $price * $qty;
        }

        $user = auth()->user();

        // منع الشراء وفحص إذا كان الرصيد لا يكفي
        if ($user->balance < $total) {
            return redirect()->route('cart.index')->with('error', 'عذراً! رصيدك الحالي غير كافٍ لإتمام العملية. يرجى شحن حسابك أولاً.');
        }

        DB::beginTransaction();
        try {
            // خصم صريح وحفظ فوري في قاعدة البيانات
            $user->balance = $user->balance - $total;
            $user->save(); 

            // إنشاء الطلب
            $order = Order::create([
                'user_id' => $user->id,
                'total_price' => $total,
                'status' => 'pending' 
            ]);

            foreach ($cart as $keyId => $details) {
                $productId = intval($keyId); 
                $product = Product::find($productId);
                
                $itemQty = isset($details['quantity']) ? intval($details['quantity']) : 1;
                $itemPrice = isset($details['price']) ? floatval($details['price']) : 0;

                if ($product) {
                    if ($product->quantity >= $itemQty) {
                        $product->decrement('quantity', $itemQty);
                    }

                    OrderItem::create([
                        'order_id'   => intval($order->id),
                        'product_id' => intval($productId),
                        'quantity'   => intval($itemQty),
                        'price'      => floatval($itemPrice)
                    ]);
                }
            }

            DB::commit();
            session()->forget('cart'); 
            
            return redirect()->route('orders.index')->with('success', 'تم خصم المبلغ من محفظتك بنجاح مية بالمية!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('cart.index')->with('error', 'حدث خطأ أثناء معالجة الطلب: ' . $e->getMessage());
        }
    }

    /**
     * استقبال واستيعاب شحن الحساب وتحديث حقل الـ balance
     */
    public function deposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1'
        ]);

        try {
            $user = auth()->user();
            $user->balance = $user->balance + floatval($request->amount);
            $user->save();

            return redirect()->back()->with('success', 'تم شحن حسابك بمبلغ ' . number_format($request->amount) . ' ل.س بنجاح!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'فشل في شحن الرصيد: ' . $e->getMessage());
        }
    }

    /**
     * عرض سجل الطلبات
     */
    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())->latest()->get();
        return view('my-orders', compact('orders'));
    }

    /**
     * إلغاء الطلب وإعادة الأموال للمحفظة
     */
    public function cancelOrder($id)
    {
        $order = Order::where('id', $id)
                      ->where('user_id', auth()->id())
                      ->firstOrFail();

        if ($order->status !== 'pending') {
            return redirect()->back()->with('error', 'عذراً، لا يمكن إلغاء هذا الطلب.');
        }

        DB::beginTransaction();
        try {
            $items = OrderItem::where('order_id', $order->id)->get();
            foreach ($items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->increment('quantity', $item->quantity);
                }
            }

            // إرجاع ثمن الطلب بالكامل لمحفظة المستخدم صراحة
            $user = auth()->user();
            $user->balance = $user->balance + $order->total_price;
            $user->save();

            $order->update(['status' => 'canceled']);

            DB::commit();
            return redirect()->back()->with('success', 'تم إلغاء الطلب بنجاح، وتم إرجاع المبلغ كاملاً لرصيدك!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'حدث خطأ أثناء محاولة إلغاء الطلب.');
        }
    }
}