<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدى | أفق جديد للتسوق</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f3f4f6; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="text-right">

    <div class="bg-gray-900 text-white text-center py-2 text-xs font-bold">
        شحن مجاني للطلبات فوق 500,000 ل.س | انضم لأسرة تجار مدى الآن
    </div>

    <nav class="bg-white shadow sticky top-0 z-50 border-b border-gray-100">
        <div class="container mx-auto px-4 py-2 flex items-center justify-between gap-4">
            
            <div class="flex items-center gap-4">
                <a href="/" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="لوغو مدى" class="h-16 w-auto object-contain">
                    <div class="hidden sm:flex flex-col border-r-2 border-gray-200 pr-3 mr-3">
                        <span class="text-xl font-black text-[#333333]">مـدى</span>
                        <span class="text-[10px] font-bold text-[#FF5E0E]">خياراتك مالها حدود</span>
                    </div>
                </a>
            </div>

            <div class="flex-1 max-w-2xl relative group">
                <input type="text" placeholder="ابحث عن منتجات، ماركات أو تجار..." 
                       class="w-full bg-gray-100 rounded-lg py-3 px-12 outline-none border-2 border-transparent focus:border-[#FF5E0E] focus:bg-white transition-all text-sm">
                <span class="absolute right-4 top-3.5 text-gray-400 group-focus-within:text-[#FF5E0E]">🔍</span>
            </div>

            <div class="flex items-center gap-8 pr-4">
                <div class="flex flex-col items-center cursor-pointer hover:text-[#FF5E0E] transition group">
                    <span class="text-2xl group-hover:scale-110 transition">👤</span>
                    <span class="text-[11px] font-bold text-gray-700">حسابي</span>
                </div>
                <div class="flex flex-col items-center cursor-pointer hover:text-[#FF5E0E] transition group relative">
                    <span class="text-2xl group-hover:scale-110 transition">🛒</span>
                    <span class="text-[11px] font-bold text-gray-700">سلتي</span>
                    <span class="absolute -top-1 -left-2 bg-[#FF5E0E] text-white text-[10px] px-1.5 rounded-full border-2 border-white">0</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="bg-white border-b shadow-sm">
        <div class="container mx-auto px-4 flex justify-center items-center gap-10 py-3">
            <a href="#" class="text-sm font-extrabold text-gray-700 hover:text-[#FF5E0E] transition pb-1 border-b-2 border-transparent hover:border-[#FF5E0E]">مفروشات</a>
            <a href="#" class="text-sm font-extrabold text-gray-700 hover:text-[#FF5E0E] transition pb-1 border-b-2 border-transparent hover:border-[#FF5E0E]">إلكترونيات</a>
            <a href="#" class="text-sm font-extrabold text-gray-700 hover:text-[#FF5E0E] transition pb-1 border-b-2 border-transparent hover:border-[#FF5E0E]">أزياء</a>
            <a href="#" class="text-sm font-extrabold text-gray-700 hover:text-[#FF5E0E] transition pb-1 border-b-2 border-transparent hover:border-[#FF5E0E]">مستلزمات منزل</a>
            <a href="#" class="text-sm font-extrabold text-[#FF5E0E] transition pb-1 border-b-2 border-transparent animate-pulse hover:border-[#FF5E0E]">عروض خاصة 🔥</a>
        </div>
    </div>

    <main class="container mx-auto px-4 py-12">
        <div class="flex items-center justify-between mb-10">
            <div class="flex items-center gap-3">
                <div class="w-2 h-10 bg-[#FF5E0E] rounded-full"></div>
                <h2 class="text-3xl font-black text-gray-800">أحدث المعروضات من تجارنا</h2>
            </div>
            <button class="text-[#FF5E0E] font-bold hover:underline italic">مشاهدة الكل ←</button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            
            <div class="product-card hover-card bg-white rounded-3xl shadow shadow-black/5 border border-gray-100 overflow-hidden transition-all duration-300 flex flex-col group">
                
                <span class="absolute top-4 right-4 z-10 bg-gray-900 text-white text-[10px] font-bold px-3 py-1 rounded-full backdrop-blur-sm">
                    متجر الفرات للمفروشات
                </span>

                <div class="h-64 bg-gray-50 flex items-center justify-center p-6 relative overflow-hidden">
                    <img src="{{ asset('images/sofa.jpg') }}" alt="طقم كنب ملكي" class="max-h-full max-w-full object-contain group-hover:scale-110 transition-transform duration-500">
                </div>

                <div class="p-6 flex flex-col flex-1 bg-gray-50/50">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-[#4CAF50] text-[10px] font-black uppercase tracking-widest">الأثاث المنزلي</span>
                        <span class="text-gray-400 text-xs">جديد</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-[#FF5E0E] transition">
                        طقم كنب ملكي
                    </h3>
                    <p class="text-gray-500 text-xs mb-6 line-clamp-2 leading-relaxed">
                        خشب زان طبيعي، قماش مخمل ممتاز، صناعة يدوية فاخرة.
                    </p>

                    <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-400 line-through">15,000,000 ل.س</span>
                            <span class="text-xl font-black text-[#FF5E0E]">12,500,000 <small class="text-xs">ل.س</small></span>
                        </div>
                        <button class="bg-[#FF5E0E] text-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-orange-600 transition shadow shadow-orange-200">
                            🛒
                        </button>
                    </div>
                </div>
            </div>

            <div class="product-card hover-card bg-white rounded-3xl shadow shadow-black/5 border border-gray-100 overflow-hidden transition-all duration-300 flex flex-col group">
                <span class="absolute top-4 right-4 z-10 bg-gray-900 text-white text-[10px] font-bold px-3 py-1 rounded-full backdrop-blur-sm">
                    إلكترونيات سورية
                </span>
                <div class="h-64 bg-gray-50 flex items-center justify-center p-6 relative overflow-hidden">
                    <img src="https://m.media-amazon.com/images/I/71YyP9S4qTL._AC_UF894,1000_QL80_.jpg" alt="سماعات رأس لاسلكية" class="max-h-full max-w-full object-contain group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6 flex flex-col flex-1 bg-gray-50/50">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-[#4CAF50] text-[10px] font-black uppercase tracking-widest">إلكترونيات</span>
                        <span class="text-gray-400 text-xs">جديد</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-[#FF5E0E] transition hover:">
                        سماعات رأس لاسلكية
                    </h3>
                    <p class="text-gray-500 text-xs mb-6 line-clamp-2 leading-relaxed">
                        صوت محيطي عالي الدقة، بطارية تدوم طويلاً، تدعم الشحن السريع.
                    </p>
                    <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-400 line-through">850,000 ل.س</span>
                            <span class="text-xl font-black text-[#FF5E0E]">650,000 <small class="text-xs">ل.س</small></span>
                        </div>
                        <button class="bg-[#FF5E0E] text-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-orange-600 transition shadow shadow-orange-200">
                            🛒
                        </button>
                    </div>
                </div>
            </div>

            </div>
    </main>

    <footer class="bg-white border-t border-gray-100 pt-16 pb-8 mt-20">
        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-16 text-right">
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <img src="{{ asset('images/logo.png') }}" alt="لوغو مدى" class="h-16 w-auto object-contain">
                    <div class="flex flex-col border-r-2 border-gray-200 pr-3 mr-3">
                        <span class="text-xl font-black text-[#333333]">مـدى</span>
                        <span class="text-[10px] font-bold text-[#FF5E0E]">خياراتك مالها حدود</span>
                    </div>
                </div>
                <p class="text-gray-500 text-sm mt-4 leading-relaxed">بوابتك للتجارة الإلكترونية المتكاملة في سوريا. خياراتك في مدى.. مالها حدود.</p>
            </div>
            <div>
                <h4 class="font-black text-lg text-gray-800 mb-6 border-b border-gray-100 pb-2 inline-block">خدمة العملاء</h4>
                <ul class="text-gray-500 text-sm space-y-3 font-semibold">
                    <li class="hover:text-[#FF5E0E] cursor-pointer transition">من نحن</li>
                    <li class="hover:text-[#FF5E0E] cursor-pointer transition">سياسة الإرجاع</li>
                    <li class="hover:text-[#FF5E0E] cursor-pointer transition">اتصل بنا</li>
                </ul>
            </div>
            <div>
                <h4 class="font-black text-lg text-gray-800 mb-6 border-b border-gray-100 pb-2 inline-block">اشترك في النشرة</h4>
                <p class="text-gray-500 text-xs mb-4">احصل على آخر العروض والخصومات الحصرية.</p>
                <div class="flex">
                    <input type="text" placeholder="بريدك الإلكتروني" class="bg-gray-100 rounded-r-lg px-4 py-3 w-full outline-none text-sm border focus:border-[#FF5E0E]">
                    <button class="bg-[#FF5E0E] text-white px-6 rounded-l-lg font-bold">سجل</button>
                </div>
            </div>
        </div>
        <div class="text-center mt-16 text-gray-400 text-xs font-bold border-t pt-8">
            جميع الحقوق محفوظة لمنصة مدى &copy; 2026 | خياراتك مالها حدود
        </div>
    </footer>

</body>
</html>