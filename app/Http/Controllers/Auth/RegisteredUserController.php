<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    // تسجيل الزبون
    public function store(Request $request): RedirectResponse
    {
        $request->validate(['name' => 'required', 'email' => 'required|email|unique:users', 'password' => 'required|confirmed']);
        $user = User::forceCreate(['name' => $request->name, 'email' => $request->email, 'password' => Hash::make($request->password), 'role' => 'customer']);
        Auth::login($user);
        return redirect('/dashboard');
    }

    // تسجيل التاجر
    public function storeVendor(Request $request): RedirectResponse
    {
        $request->validate(['name' => 'required', 'email' => 'required|email|unique:users', 'password' => 'required|confirmed']);
        $user = User::forceCreate(['name' => $request->name, 'email' => $request->email, 'password' => Hash::make($request->password), 'role' => 'vendor']);
        Auth::login($user);
        return redirect()->route('products.dashboard');
    }
}