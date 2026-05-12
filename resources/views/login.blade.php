<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - متجر شام</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Cairo', sans-serif; } </style>
</head>
<body class="bg-gray-50 h-screen flex items-center justify-center">

    <div class="bg-white p-10 rounded-3xl shadow-2xl w-full max-w-md border-t-4 border-red-600">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-black mb-2">تسجيل الدخول ★</h1>
            <p class="text-gray-500">أهلاً بعودتك إلى متجر شام</p>
        </div>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-xl mb-5 text-center font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-gray-700 font-bold mb-2">البريد الإلكتروني</label>
                <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-red-600 focus:ring-1 focus:ring-red-600 outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2">كلمة المرور</label>
                <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-red-600 focus:ring-1 focus:ring-red-600 outline-none">
            </div>

            <button type="submit" class="w-full bg-black text-white py-3 rounded-xl font-bold text-lg hover:bg-red-600 transition shadow-lg">دخول</button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ url('/register') }}" class="text-red-600 font-bold hover:underline">مستخدم جديد؟ أنشئ حسابك الآن</a>
        </div>
    </div>

</body>
</html>