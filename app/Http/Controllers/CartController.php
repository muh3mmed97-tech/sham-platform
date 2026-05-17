<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // عرض السلة
    public function index()
    {
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
        $totalPrice = $cartItems->sum(function($item) {
            return ($item->product->price ?? 0) * $item->quantity;
        });
        return view('cart', compact('cartItems', 'totalPrice'));
    }

    // إضافة منتج
    public function store(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);
        
        $cartItem = Cart::where('user_id', Auth::id())
                        ->where('product_id', $request->product_id)
                        ->first();

        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => 1
            ]);
        }
        return back()->with('success', 'تمت الإضافة للسلة!');
    }

    // تحديث الكمية
    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $cartItem = Cart::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->update(['quantity' => $request->quantity]);
        return back()->with('success', 'تم تحديث الكمية.');
    }

    // حذف منتج
    public function destroy($id)
    {
        $cartItem = Cart::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->delete();
        return back()->with('success', 'تم حذف المنتج.');
    }
}