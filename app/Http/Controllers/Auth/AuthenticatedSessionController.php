<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function store(Request $request)
    {
        $request->authenticate(); // افترضنا وجود LoginRequest
        $request->session()->regenerate();

        // الذكاء هنا: التاجر يروح لداشبورد التجار، العميل يروح للداشبورد العادية
        if (auth()->user()->role === 'vendor') {
            return redirect()->route('products.dashboard');
        }
        return redirect('/dashboard');
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();
        return redirect('/');
    }
}