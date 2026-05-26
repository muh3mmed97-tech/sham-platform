<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" dir="rtl" class="text-right">
        @csrf

        <div>
            <x-input-label for="name" :value="__('الاسم الكامل')" class="text-right" />
            <x-text-input id="name" class="block mt-1 w-full text-right" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('البريد الإلكتروني')" class="text-right" />
            <x-text-input id="email" class="block mt-1 w-full text-right" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="phone" :value="__('معلومات الاتصال والجوال')" class="text-right mb-1" />
            
            <div class="grid grid-cols-3 gap-2" style="display: flex; gap: 8px; flex-direction: row-reverse; align-items: center;">
                
                <select id="reg_country" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-right" style="width: 120px;" required onchange="updateRegisterCode()">
                    <option value="+963" {{ old('country_code') == '+963' ? 'selected' : '' }}>🇸🇾 سوريا</option>
                    <option value="+90" {{ old('country_code') == '+90' ? 'selected' : '' }}>🇹🇷 تركيا</option>
                    <option value="+964" {{ old('country_code') == '+964' ? 'selected' : '' }}>🇮🇶 العراق</option>
                    <option value="+962" {{ old('country_code') == '+962' ? 'selected' : '' }}>🇯🇴 الأردن</option>
                    <option value="+966" {{ old('country_code') == '+966' ? 'selected' : '' }}>🇸🇦 السعودية</option>
                </select>

                <input id="reg_code" type="text" name="country_code" value="{{ old('country_code', '+963') }}" class="border-gray-300 bg-gray-50 rounded-md shadow-sm font-mono text-center" style="width: 75px; border-radius: 6px;" readonly required />

                <input id="phone" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-right font-mono" type="text" name="phone" :value="old('phone')" placeholder="مثال: 991234567" required autocomplete="tel" style="flex: 1;" />
                
            </div>
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('كلمة المرور')" class="text-right" />
            <x-text-input id="password" class="block mt-1 w-full text-right" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('تأكيد كلمة المرور')" class="text-right" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full text-right" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('لديك حساب بالفعل؟ تسجيل الدخول') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('إنشاء حساب جديد') }}
            </x-primary-button>
        </div>
    </form>

    <script>
        function updateRegisterCode() {
            var countrySelect = document.getElementById('reg_country');
            var codeInput = document.getElementById('reg_code');
            codeInput.value = countrySelect.value;
        }
        // تشغيل مبدئي لضبط الرمز الحركي عند تحميل الصفحة أول مرة
        window.onload = updateRegisterCode;
    </script>
</x-guest-layout>