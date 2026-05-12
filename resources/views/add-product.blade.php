<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة منتج - متجر شام</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Cairo', sans-serif; } </style>
</head>
<body class="bg-gray-50 h-screen flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-[2.5rem] shadow-2xl w-full max-w-md border-t-8 border-[#1b5e20]">
        <h1 class="text-3xl font-bold text-center mb-8 text-[#1b5e20]">نشر منتج جديد 🚀</h1>
        <form method="POST" action="{{ route('product.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <input type="text" name="name" required placeholder="اسم المنتج" class="w-full p-4 border rounded-2xl outline-none focus:ring-2 focus:ring-[#1b5e20]">
            <input type="number" name="price" required placeholder="السعر ل.س" class="w-full p-4 border rounded-2xl outline-none focus:ring-2 focus:ring-[#1b5e20]">
            <select name="category" required class="w-full p-4 border rounded-2xl outline-none bg-white font-bold">
                <option value="إلكترونيات">إلكترونيات 📱</option>
                <option value="ألبسة">ألبسة 👕</option>
                <option value="عقارات">عقارات 🏠</option>
                <option value="تجميل">تجميل 💄</option>
                <option value="قرطاسية">قرطاسية 📚</option>
                <option value="أخرى">أخرى ✨</option>
            </select>
            <input type="file" name="image" required class="w-full p-2 text-sm text-gray-400">
            <button type="submit" class="w-full bg-[#1b5e20] text-white py-5 rounded-2xl font-bold text-xl hover:bg-black transition shadow-lg">إرسال للمتجر ✅</button>
        </form>
    </div>
</body>
</html>