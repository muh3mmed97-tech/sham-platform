<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * عرض الصفحة الرئيسية لواجهة حساب المستخدم الشخصي (منصة مدى الفخمة)
     */
    public function index(): View
    {
        // توجيه العرض مباشرة إلى ملف account الفخم الخاص بك لضمان ظهور المحفظة والأزرار الجانبية
        return view('account'); 
    }

    /**
     * ميزة شحن رصيد المحفظة الرقمية لـ ليرة سورية
     */
    public function deposit(Request $request): RedirectResponse
    {
        $request->validate([
            'amount' => 'required|integer|min:1',
        ]);

        $user = auth()->user();
        $user->balance += $request->amount;
        $user->save();

        return back()->with('success', 'تم شحن محفظتك الرقمية بنجاح بمبلغ ' . number_format($request->amount) . ' ل.س 🎉');
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}