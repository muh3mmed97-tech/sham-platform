<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سلة المشتريات - متجر شام</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Cairo', sans-serif; } </style>
</head>
<body class="bg-gray-50 py-10 px-4">
    <div class="container mx-auto max-w-4xl">
        <h1 class="text-3xl font-bold mb-8 text-[#1b5e20] border-r-4 border-[#1b5e20] pr-4">سلة مشترياتك 🛒</h1>

        <div class="bg-white rounded-3xl shadow-xl p-6 mb-8">
            @forelse($cartItems as $item)
                <div class="flex items-center justify-between border-b py-4">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset($item->product->image) }}" class="w-16 h-16 rounded-xl object-cover">
                        <div>
                            <h3 class="font-bold text-lg">{{ $item->product->name }}</h3>
                            <p class="text-gray-500 text-sm">الكمية: {{ $item->quantity }}</p>
                        </div>
                    </div>
                    <div class="font-bold text-[#1b5e20] text-xl">{{ number_format($item->product->price * $item->quantity) }} ل.س</div>
                </div>
            @empty
                <div class="text-center py-10">
                    <p class="text-gray-400 font-bold italic text-xl mb-4">السلة فارغة حالياً..</p>
                    <a href="{{ url('/') }}" class="text-[#1b5e20] underline">ابدأ التسوق الآن</a>
                </div>
            @endforelse

            @if(!$cartItems->isEmpty())
                <div class="mt-6 flex justify-between items-center">
                    <span class="text-gray-600 font-bold">إجمالي الفاتورة:</span>
                    <span class="text-3xl font-bold text-red-600">{{ number_format($total) }} ل.س</span>
                </div>
            @endif
        </div>

        @if(!$cartItems->isEmpty())
        <div class="bg-white rounded-3xl shadow-xl p-8 border-t-4 border-[#1b5e20]">
            <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">معلومات التوصيل 🚚</h2>
            <form action="{{ route('checkout') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-gray-700 font-bold mb-2">رقم الموبايل</label>
                    <input type="text" name="phone" required placeholder="09xxxxxxxx" class="w-full p-4 border rounded-2xl outline-none focus:ring-2 focus:ring-[#1b5e20]">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">العنوان بالتفصيل</label>
                    <textarea name="address" required placeholder="المحافظة - المنطقة - الشارع - علامة مميزة" class="w-full p-4 border rounded-2xl outline-none focus:ring-2 focus:ring-[#1b5e20] h-32"></textarea>
                </div>
                <button type="submit" class="w-full bg-[#1b5e20] text-white py-5 rounded-2xl font-bold text-xl hover:bg-black transition shadow-lg">إتمام الطلب وشحن المنتجات ✅</button>
            </form>
        </div>
        @endif
        
        <div class="text-center mt-8">
            <a href="{{ url('/') }}" class="text-gray-400 hover:text-[#1b5e20]">← العودة للمتجر</a>
        </div>
    </div>
</body>
</html>