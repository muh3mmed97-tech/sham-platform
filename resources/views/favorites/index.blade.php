<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة شام | المنتجات المفضلة</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* نظام الألوان الفخم والمريح للعين (الأزرق الملكي والزمردي) */
        body { 
            background-color: #f8fafc; 
            background-image: url('https://www.transparenttextures.com/patterns/arabesque.png'); /* زخارف شامية خفيفة في الخلفية */
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            color: #1e293b; 
            display: flex; 
            flex-direction: column; 
            min-height: 100vh; 
        }
        .content-wrapper { flex: 1; }
        
        /* الهيدر المحترف بنظام الأزرق الملكي */
        .tr-header { background-color: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 15px 0; }
        .search-box { position: relative; max-width: 600px; width: 100%; }
        .search-box input { width: 100%; padding: 10px 45px 10px 20px; border-radius: 10px; border: 1px solid #cbd5e1; background-color: #f1f5f9; font-size: 14px; transition: all 0.3s; }
        .search-box input:focus { background-color: #ffffff; border-color: #1e3a8a; outline: none; box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1); }
        .search-box i { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 16px; }
        
        .header-actions { display: flex; align-items: center; gap: 25px; }
        .action-item { display: flex; flex-direction: column; align-items: center; text-decoration: none; color: #475569; font-size: 12px; font-weight: 600; transition: color 0.2s; position: relative; cursor: pointer; }
        .action-item:hover { color: #1e3a8a; }
        .action-item i { font-size: 20px; margin-bottom: 4px; }
        
        /* القائمة الجانبية الموحدة للحساب */
        .sidebar-menu { border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; background: #ffffff; box-shadow: 0 4px 6px rgba(0,0,0,0.01); }
        .sidebar-item { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; color: #475569; text-decoration: none; font-weight: 600; border-bottom: 1px solid #f1f5f9; transition: all 0.2s; }
        .sidebar-item:last-child { border-bottom: none; }
        .sidebar-item:hover, .sidebar-item.active { background-color: #eff6ff; color: #1e3a8a; }

        /* كروت المنتجات داخل المفضلة */
        .product-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; transition: all 0.3s ease; height: 100%; display: flex; flex-direction: column; position: relative; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(30, 58, 138, 0.08); border-color: #1e3a8a; }
        .product-img-wrapper { position: relative; width: 100%; height: 220px; background: #f8fafc; }
        .product-img { width: 100%; height: 100%; object-fit: cover; }
        
        /* زر الحذف السريع من المفضلة (القلب الممتلئ باللون الأحمر) */
        .favorite-btn-absolute { position: absolute; top: 12px; left: 12px; background: #ffffff; border: 1px solid #e2e8f0; width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: all 0.2s; z-index: 10; cursor: pointer; border: none; }
        .favorite-btn-absolute:hover { transform: scale(1.1); }
        
        .brand-badge { background-color: #eff6ff; color: #1e3a8a; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; display: inline-block; margin-bottom: 8px; }
        .product-price { color: #059669; font-weight: 800; font-size: 18px; }
        
        .btn-add-cart { background-color: #1e3a8a; color: white; border: none; border-radius: 8px; font-weight: 700; padding: 10px; font-size: 13px; transition: all 0.2s; width: 100%; text-decoration: none; display: inline-block; text-align: center; margin-top: 10px; }
        .btn-add-cart:hover { background-color: #0ea5e9; color: white; }

        .dropdown-menu-custom { display: none; position: absolute; top: 100%; right: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 220px; padding: 10px 0; z-index: 1100; text-align: right; }
        .action-item-user:hover .dropdown-menu-custom { display: block; }
        .dropdown-item-custom { display: block; padding: 10px 20px; color: #334155; text-decoration: none; font-weight: 600; font-size: 13px; transition: background 0.2s; }
        .dropdown-item-custom:hover { background-color: #f8fafc; color: #1e3a8a; }

        /* الـ Footer */
        .mada-footer { background-color: #ffffff; border-top: 1px solid #e2e8f0; padding: 50px 0 20px 0; margin-top: 60px; color: #475569; }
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
                <input type="text" name="search" placeholder="ابحث في منصة شام عن المنتجات والأقسام...">
            </form>

            <div class="header-actions">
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

                <a href="{{ url('/favorites') }}" class="action-item text-primary">
                    <i class="fas fa-heart text-danger"></i>
                    <span>المفضلة</span>
                </a>

                <a href="{{ url('/cart') }}" class="action-item">
                    <i class="far fa-shopping-bag"></i>
                    <span>سلتي</span>
                </a>
            </div>
        </div>
    </header>

    <div class="container my-5 text-start">
        <div class="row g-4">
            
            <div class="col-12 col-md-4 col-lg-3">
                <div class="sidebar-menu shadow-sm">
                    <a href="{{ url('/account') }}" class="sidebar-item">
                        <span><i class="fas fa-user me-2 text-secondary"></i> حسابي الشخصي</span>
                        <i class="fas fa-chevron-left small text-muted"></i>
                    </a>
                    <a href="{{ url('/my-orders') }}" class="sidebar-item">
                        <span><i class="fas fa-shopping-bag me-2 text-success"></i> سجل طلباتي</span>
                        <i class="fas fa-chevron-left small text-muted"></i>
                    </a>
                    <a href="{{ url('/favorites') }}" class="sidebar-item active">
                        <span><i class="fas fa-heart me-2 text-danger"></i> المنتجات المفضلة</span>
                        <i class="fas fa-chevron-left small"></i>
                    </a>
                    <a href="{{ url('/reviews') }}" class="sidebar-item">
                        <span><i class="fas fa-star me-2 text-warning"></i> التقييمات والمراجعات</span>
                        <i class="fas fa-chevron-left small text-muted"></i>
                    </a>
                    <a href="{{ url('/support') }}" class="sidebar-item">
                        <span><i class="fas fa-headset me-2 text-info"></i> الدعم الفني</span>
                        <i class="fas fa-chevron-left small text-muted"></i>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-8 col-lg-9">
                <div class="bg-white border rounded-3 p-4 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                        <div>
                            <h5 class="fw-bold m-0" style="color: #0f172a;"><i class="fas fa-heart text-danger me-2"></i> قائمتي المفضلة</h5>
                            <p class="text-muted small m-0 mt-1">المنتجات التي قمت بالإعجاب بها وحفظها للوصول السريع</p>
                        </div>
                        <span class="badge bg-primary rounded-pill px-3 py-2" style="font-size: 12px;">{{ count($favorites) }} منتج</span>
                    </div>

                    <div class="row g-3">
                        @forelse($favorites as $fav)
                            @php $product = $fav->product; @endphp
                            @if($product)
                                <div class="col-6 col-sm-6 col-md-6 col-lg-4">
                                    <div class="card product-card">
                                        <div class="product-img-wrapper">
                                            <form action="{{ route('products.favorite', $product->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="favorite-btn-absolute" title="إزالة من المفضلة">
                                                    <i class="fas fa-heart text-danger"></i>
                                                </button>
                                            </form>
                                            <img src="{{ asset('uploads/products/' . basename($product->image)) }}" class="product-img" alt="{{ $product->name }}" onerror="this.src='{{ asset('images/logo.png') }}'">
                                        </div>
                                        <div class="card-body d-flex flex-column p-3">
                                            <span class="brand-badge">
                                                {{ \App\Models\Category::where('id', $product->category_id)->value('name') ?? 'عام' }}
                                            </span>
                                            <h5 class="fw-bold text-dark mb-2" style="font-size: 13px; line-height: 1.5; height: 38px; overflow: hidden; color: #1e293b !important;">{{ $product->name }}</h5>
                                            <div class="mt-auto pt-2">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <span class="product-price">{{ number_format($product->price) }} <span style="font-size: 11px; font-weight: bold;">ل.س</span></span>
                                                    <span class="text-muted" style="font-size: 11px;">المتاح: {{ $product->quantity }}</span>
                                                </div>
                                                <a href="{{ url('/cart/add/' . $product->id) }}" class="btn-add-cart"><i class="fas fa-shopping-cart me-1"></i> نقل إلى السلة</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="col-12 text-center py-5">
                                <i class="far fa-heart text-muted mb-3" style="font-size: 64px; opacity: 0.5;"></i>
                                <h6 class="fw-bold text-secondary">قائمتك المفضلة فارغة حالياً</h6>
                                <p class="text-muted small mb-4">تصفح المنتجات في الصفحة الرئيسية وأضف ما يعجبك بضغطة زر</p>
                                <a href="{{ url('/') }}" class="btn btn-primary btn-sm px-4 py-2 rounded-2 fw-bold" style="background-color: #1e3a8a; border: none;"><i class="fas fa-shopping-bag me-1"></i> العودة للمتجر</a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<footer class="mada-footer text-start">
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
            <p class="m-0">حقوق الطبع والنشر ©  جميع الحقوق محفوظة لمنصة SHAM.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>