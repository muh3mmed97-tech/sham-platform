<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المنتج - متجر شام</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Cairo', sans-serif; } </style>
</head>
<body class="bg-gray-50 h-screen flex items-center justify-center">

    <div class="bg-white p-10 rounded-3xl shadow-2xl w-full max-w-lg border-t-4 border-yellow-500">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-[#1b5e20] mb-2">تعديل المنتج ✏️</h1>
            <p class="text-gray-500">تحديث بيانات المنتج الحالي</p>
        </div>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-xl mb-5 text-center font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/edit-product/'.$product->id) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            
            <div>
                <label class="block text-gray-700 font-bold mb-2">اسم المنتج</label>
                <input type="text" name="name" value="{{ $product->name }}" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2">السعر (ليرة سورية)</label>
                <input type="number" name="price" value="{{ $product->price }}" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2">صورة المنتج (اتركها فارغة إذا لم ترد تغييرها)</label>
                <input type="file" name="image" accept="image/*" class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-gray-50 focus:outline-none">
            </div>

            <button type="submit" class="w-full bg-yellow-500 text-black py-4 rounded-xl font-bold text-xl hover:bg-black hover:text-white transition shadow-lg">حفظ التعديلات ✅</button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ url('/') }}" class="text-red-600 font-bold hover:underline">إلغاء والعودة للرئيسية</a>
        </div>
    </div>

</body>
</html>