<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة شام | سلة المشتريات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* نظام الألوان الفخم والمريح للعين (الأزرق الملكي والزمردي مع الزخارف الشامية) */
        body { 
            background-color: #f8fafc; 
            background-image: url('https://www.transparenttextures.com/patterns/arabesque.png'); 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            color: #1e293b; 
            display: flex; 
            flex-direction: column; 
            min-height: 100vh; 
        }
        .content-wrapper { flex: 1; }
        
        /* الهيدر المحترف الموحد المحمي لمنصة شام */
        .tr-header { background-color: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 15px 0; }
        .search-box { position: relative; max-width: 600px; width: 100%; }
        .search-box input { width: 100%; padding: 10px 45px 10px 20px; border-radius: 10px; border: 1px solid #cbd5e1; background-color: #f1f5f9; font-size: 14px; transition: all 0.3s; }
        .search-box input:focus { background-color: #ffffff; border-color: #1e3a8a; outline: none; box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1); }
        .search-box i { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 16px; }
        
        .header-actions { display: flex; align-items: center; gap: 25px; }
        .action-item { display: flex; flex-direction: column; align-items: center; text-decoration: none; color: #475569; font-size: 12px; font-weight: 600; transition: color 0.2s; position: relative; cursor: pointer; }
        .action-item:hover { color: #1e3a8a; }
        .action-item i { font-size: 20px; margin-bottom: 4px; }
        
        /* تفاصيل جدول السلة المحترف */
        .cart-item-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 15px; display: flex; align-items: center; gap: 20px; flex-wrap: wrap; box-shadow: 0 2px 4px rgba(0,0,0,0.01); }
        .cart-item-img { width: 90px; height: 90px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0; }
        
        /* أزرار التحكم بالكمية التفاعلية */
        .quantity-control { display: flex; align-items: center; border: 1px solid #cbd5e1; border-radius: 8px; overflow: hidden; max-width: 120px; }
        .quantity-btn { background-color: #f1f5f9; border: none; width: 35px; height: 35px; font-weight: bold; font-size: 16px; color: #475569; transition: background 0.2s; }
        .quantity-btn:hover { background-color: #e2e8f0; color: #1e3a8a; }
        .quantity-input { width: 45px; height: 35px; border: none; text-align: center; font-weight: 700; background: #ffffff; color: #1e293b; pointer-events: none; }
        
        /* كرت ملخص الحساب وفواتير السلة */
        .summary-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); position: sticky; top: 100px; }
        .summary-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px; font-size: 15px; }
        .summary-total { border-top: 1px solid #e2e8f0; padding-top: 15px; font-size: 18px; font-weight: 800; color: #1e3a8a; }
        
        .btn-checkout { background-color: #059669; color: white; border: none; border-radius: 8px; font-weight: 700; padding: 14px; font-size: 15px; width: 100%; transition: all 0.2s; text-decoration: none; display: inline-block; text-align: center; }
        .btn-checkout:hover { background-color: #047857; color: white; }
        
        .btn-delete-item { color: #94a3b8; border: none; background: none; font-size: 18px; transition: color 0.2s; cursor: pointer; }
        .btn-delete-item:hover { color: #b91c1c; }

        .dropdown-menu-custom { display: none; position: absolute; top: 100%; right: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 220px; padding: 10px 0; z-index: 1100; text-align: right; }
        .action-item-user:hover .dropdown-menu-custom { display: block; }
        .dropdown-item-custom { display: block; padding: 10px 20px; color: #334155; text-decoration: none; font-weight: 600; font-size: 13px; transition: background 0.2s; }
        .dropdown-item-custom:hover { background-color: #f8fafc; color: #1e3a8a; }

        /* الـ Footer */
        .sham-footer { background-color: #ffffff; border-top: 1px solid #e2e8f0; padding: 50px 0 20px 0; margin-top: 60px; color: #475569; }
        .footer-title { color: #0f172a; font-size: 16px; font-weight: 800; margin-bottom: 20px; }
        .footer-links { list-style: none; padding: 0; margin: 0; }
        .footer-links li { margin-bottom: 12px; }
        .footer-links a { color: #64748b; text-decoration: none; font-size: 14px; font-weight: 600; transition: color 0.2s; }
        .footer-links a:hover { color: #1e3a8a; }
        .badge-store-img { height: 38px; width: auto; }
        .payment-icon { font-size: 26px; color: #94a3b8; }
        .social-circle-icon { width: 36px; height: 36px; border-radius: 50%; background-color: #f1f5f9; display: inline-flex; align-items: center; justify-content: center; color: #475569; text-decoration: none; transition: all 0.2s; font-size: 16px; }
        .social-circle-icon:hover { background-color: #1e3a8a; color: #ffffff; }
    </style>
</head>
<body>

<div class="content-wrapper">
    <header class="tr-header shadow-sm mb-5">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <div class="text-right">
                    <h1 class="m-0 fw-black text-dark" style="font-size: 25px; color: #1e3a8a !important; font-weight: 900; letter-spacing: -1px;">شام<span style="color:#059669;">.</span></h1>
                </div>
            </a>

            <form action="{{ url('/') }}" method="GET" class="search-box d-none d-md-block">
                <i class="fas fa-search" onclick="this.parentNode.submit();" style="cursor: pointer;"></i>
                <input type="text" name="search" placeholder="ابحث في منصة شام عن منتجات لتضيفها...">
            </form>

            <div class="header-actions">
                @auth
                    <div class="action-item action-item-user">
                        <i class="far fa-user"></i>
                        <span>حسابي</span>
                        <div class="dropdown-menu-custom">
                            <div class="px-3 py-2 border-bottom mb-2">
                                <p class="m-0 small text-muted">مرحباً بك</p>
                                <p class="m-0 fw-bold text-dark" style="font-size: 13px;">{{ auth()->user()->name }}</p>
                            </div>
                            <a href="{{ url('/account') }}" class="dropdown-item-custom"><i class="fas fa-wallet me-2 text-success"></i> محفظتي الرقمية</a>
                            <a href="{{ url('/my-orders') }}" class="dropdown-item-custom"><i class="fas fa-box me-2 text-primary"></i> سجل طلباتي</a>
                            <a href="{{ url('/favorites') }}" class="dropdown-item-custom"><i class="fas fa-heart me-2 text-danger"></i> المنتجات المفضلة</a>
                            <a href="{{ url('/profile/edit') }}" class="dropdown-item-custom"><i class="fas fa-user-cog me-2 text-secondary"></i> إعدادات الحساب</a>
                            <div class="border-top mt-2 pt-2">
                                <a href="{{ url('/logout') }}" class="dropdown-item-custom text-danger"><i class="fas fa-sign-out-alt me-2"></i> تسجيل الخروج</a>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="action-item">
                        <i class="far fa-user"></i>
                        <span>تسجيل الدخول</span>
                    </a>
                @endauth

                <a href="{{ url('/favorites') }}" class="action-item">
                    <i class="far fa-heart"></i>
                    <span>المفضلة</span>
                </a>

                <a href="{{ url('/cart') }}" class="action-item text-primary">
                    <i class="fas fa-shopping-bag" style="color: #1e3a8a;"></i>
                    <span>سلتي</span>
                </a>
            </div>
        </div>
    </header>

    <div class="container my-5 text-start">
        <h4 class="fw-black text-dark mb-4"><i class="fas fa-shopping-cart text-primary me-2"></i> سلة تسوقك الحالية</h4>
        
        <div class="row g-4">
            <div class="col-12 col-lg-8">
                @if(session('cart') && count(session('cart')) > 0)
                    @foreach(session('cart') as $id => $details)
                        <div class="cart-item-card shadow-sm">
                            <img src="{{ asset('uploads/products/' . basename($details['image'] ?? 'logo.png')) }}" class="cart-item-img" alt="المنتج" onerror="this.src='https://placehold.co/100x100/f1f5f9/1e3a8a?text=SHAM'">
                            
                            <div class="flex-grow-1">
                                <h6 class="fw-bold m-0 mb-1" style="font-size: 15px; color: #1e293b;">{{ $details['name'] }}</h6>
                                <p class="text-muted small m-0 mb-2">سعر القطعة الفريد: <span class="fw-bold text-success">{{ number_format($details['price']) }} ل.س</span></p>
                                
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div class="quantity-control">
                                        <a href="{{ url('/cart/decrease/'.$id) }}" class="btn quantity-btn d-flex align-items-center justify-content-center">-</a>
                                        <input type="text" class="quantity-input" value="{{ $details['quantity'] }}">
                                        <a href="{{ url('/cart/increase/'.$id) }}" class="btn quantity-btn d-flex align-items-center justify-content-center">+</a>
                                    </div>
                                    <span class="fw-black text-dark" style="font-size: 16px;">المجموع: {{ number_format($details['price'] * $details['quantity']) }} ل.س</span>
                                </div>
                            </div>

                            <div class="text-end ps-3">
                                <a href="{{ url('/cart/remove/'.$id) }}" class="btn-delete-item" title="حذف المنتج من السلة">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="bg-white border rounded-3 p-5 text-center shadow-sm">
                        <i class="fas fa-shopping-basket text-muted mb-3" style="font-size: 64px; opacity: 0.4;"></i>
                        <h5 class="fw-bold text-secondary">سلة تسوقك فارغة تماماً حالياً</h5>
                        <p class="text-muted small mb-4">تصفح المنتجات والعروض المتوفرة في منصة شام وأضف خياراتك المفضلة</p>
                        <a href="{{ url('/') }}" class="btn btn-primary btn-sm px-4 py-2 rounded-2 fw-bold" style="background-color: #1e3a8a; border: none;"><i class="fas fa-shopping-bag me-1"></i> ابدأ التسوق الآن</a>
                    </div>
                @endif
            </div>

            <div class="col-12 col-lg-4">
                <div class="summary-card border shadow-sm">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">ملخص الطلبية</h5>
                    
                    @php 
                        $total = 0;
                        if(session('cart')) {
                            foreach(session('cart') as $details) {
                                $total += $details['price'] * $details['quantity'];
                            }
                        }
                    @endphp

                    <div class="summary-row">
                        <span class="text-muted">إجمالي السلع المضافة</span>
                        <span class="fw-bold text-dark">{{ session('cart') ? count(session('cart')) : 0 }} منتجات</span>
                    </div>
                    <div class="summary-row">
                        <span class="text-muted">تكلفة شحن وتجهيز الطرد</span>
                        <span class="fw-bold text-success">شحن مجاني فوري</span>
                    </div>
                    
                    <div class="summary-row summary-total">
                        <span>المبلغ الإجمالي المستحق</span>
                        <span>{{ number_format($total) }} ل.س</span>
                    </div>

                    @if(session('cart') && count(session('cart')) > 0)
                        <a href="{{ url('/checkout') }}" class="btn-checkout mt-2 shadow-sm"><i class="fas fa-credit-card me-1"></i> الانتقال لتأكيد الدفع والطلب</a>
                    @else
                        <button class="btn btn-secondary w-100 py-3 rounded-3 fw-bold opacity-50" disabled><i class="fas fa-credit-card me-1"></i> السلة فارغة</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="sham-footer text-start">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-12 col-md-3">
                <h5 class="footer-title" style="color: #1e3a8a;">منصة شام</h5>
                <p class="small text-muted mb-3" style="line-height: 1.6;">منصتك الرائدة للتجارة الرقمية الفورية والشراء الآمن. خياراتك معنا دائماً مدعومة بالثقة والأمان، وخدماتنا صُممت بروح دمشقية أصيلة لتلبي تطلعاتك وتوفر لك كل ما تحتاجه تحت سقف واحد بكفاءة متناهية.</p>
                <div class="d-flex gap-2">
                    <a href="#" class="social-circle-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-circle-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-circle-icon"><i class="fab fa-tiktok"></i></a>
                    <a href="#" class="social-circle-icon"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-6 col-md-3 ps-md-4">
                <h5 class="footer-title">المساعدة والدعم</h5>
                <ul class="footer-links">
                    <li><a href="{{ url('/support') }}">الأسئلة المتكررة</a></li>
                    <li><a href="{{ url('/support') }}">المساعدة الحية</a></li>
                    <li><a href="{{ url('/support') }}">سياسة إرجاع الطلبات</a></li>
                    <li><a href="{{ url('/support') }}">دليل أمان المحفظة الرقمية</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-2">
                <h5 class="footer-title">الحساب والخدمات</h5>
                <ul class="footer-links">
                    <li><a href="{{ url('/account') }}">حسابي الشخصي</a></li>
                    <li><a href="{{ url('/my-orders') }}">سجل طلبياتي الحالي</a></li>
                    <li><a href="{{ url('/favorites') }}">المنتجات المفضلة</a></li>
                    <li><a href="{{ url('/reviews') }}">تقييمات ومراجعات المستخدمين</a></li>
                </ul>
            </div>
            <div class="col-12 col-md-4 text-md-end">
                <h5 class="footer-title text-md-end" style="color: #1e3a8a;">تطبيق منصة شام</h5>
                <div class="d-flex flex-wrap gap-2 justify-content-md-end mb-4">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" class="badge-store-img" alt="Google Play">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" class="badge-store-img" alt="App Store">
                </div>
                <div class="d-flex justify-content-md-end gap-3 align-items-center opacity-75">
                    <i class="fab fa-cc-visa payment-icon"></i>
                    <i class="fab fa-cc-mastercard payment-icon"></i>
                    <i class="fas fa-shield-check payment-icon text-success"></i>
                    <i class="fas fa-lock payment-icon"></i>
                </div>
            </div>
        </div>
        <div class="border-top pt-3 text-center small text-muted">
            <p class="m-0">حقوق الطبع والنشر © جميع الحقوق محفوظة لمنصة SHAM .</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>