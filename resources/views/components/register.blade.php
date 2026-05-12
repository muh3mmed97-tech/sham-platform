<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - متجر شام</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Cairo', sans-serif; } </style>
</head>
<body class="bg-gray-50 h-screen flex items-center justify-center">

    <div class="bg-white p-10 rounded-3xl shadow-2xl w-full max-w-md border-t-4 border-[#1b5e20]">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-black mb-2">حساب جديد ✌️</h1>
            <p class="text-gray-500">انضم لعائلة متجر شام الإلكتروني</p>
        </div>

        <form method="POST" action="{{ url('/register') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-gray-700 font-bold mb-2">الاسم الكامل</label>
                <input type="text" name="name" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#1b5e20] focus:ring-1 focus:ring-[#1b5e20] outline-none">
            </div>
            
            <div>
                <label class="block text-gray-700 font-bold mb-2">البريد الإلكتروني</label>
                <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#1b5e20] focus:ring-1 focus:ring-[#1b5e20] outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2">كلمة المرور</label>
                <input type="password" name="password" required minlength="6" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#1b5e20] focus:ring-1 focus:ring-[#1b5e20] outline-none">
            </div>

            <button type="submit" class="w-full bg-[#1b5e20] text-white py-3 rounded-xl font-bold text-lg hover:bg-black transition shadow-lg">إنشاء الحساب</button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ url('/login') }}" class="text-[#1b5e20] font-bold hover:underline">لديك حساب بالفعل؟ سجل دخولك</a>
        </div>
    </div>

</body>
</html>