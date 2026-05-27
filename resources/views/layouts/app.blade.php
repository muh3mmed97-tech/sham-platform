<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة شام | كل ما تحتاج، تحت سقف واحد</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body { 
            background-color: #f4f5f7; 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            color: #1e293b; 
            display: flex; 
            flex-direction: column; 
            min-height: 100vh;
            padding-bottom: 60px;
        }
        .content-wrapper { flex: 1; }
        .tr-header { 
            background-color: #ffffff; 
            border-bottom: 1px solid #e2e8f0; 
            position: sticky; 
            top: 0; 
            z-index: 1030; 
            padding: 10px 0; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .search-box { position: relative; max-width: 450px; width: 100%; }
        .search-box input { 
            width: 100%; 
            padding: 9px 45px 9px 20px; 
            border-radius: 8px; 
            border: 1px solid #cbd5e1; 
            background-color: #f8fafc; 
            font-size: 13px; 
        }
        
        .header-actions { display: flex; align-items: center; gap: 15px; }
        .action-item { 
            display: flex; 
            align-items: center; 
            gap: 6px; 
            text-decoration: none; 
            color: #475569; 
            font-size: 13px; 
            font-weight: 600; 
            padding: 6px 10px;
            border-radius: 6px;
        }
        .action-item:hover { color: #ea580c; background-color: #f8fafc; }
        
        /* ستايل الميجا فوتر الفخم المطابق لترنديول لعام 2026 */
        .trendyol-footer {
            background-color: #fafafa;
            border-top: 1px solid #e2e8f0;
            padding: 50px 0 30px 0;
            margin-top: auto;
        }
        .footer-title {
            font-size: 15px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 20px;
        }
        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .footer-links li {
            margin-bottom: 10px;
        }
        .footer-links a {
            color: #64748b;
            font-size: 13px;
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-links a:hover {
            color: #ea580c;
        }
        .payment-badge {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            color: #475569;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .security-badge {
            border: 1px solid #cbd5e1;
            padding: 6px;
            border-radius: 6px;
            background-color: #ffffff;
            font-size: 11px;
            font-weight: bold;
            color: #64748b;
        }
        .trendyol-fixed-bar {
            position: fixed; bottom: 0; left: 0; right: 0; height: 60px;
            background-color: #ffffff; box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.05);
            border-top: 1px solid #e2e8f0; z-index: 9999; display: flex;
            justify-content: space-around; align-items: center;
        }
        .bottom-nav-link {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            text-decoration: none; color: #64748b; font-size: 11px; font-weight: 700; width: 25%; height: 100%;
        }
        .bottom-nav-link.active, .bottom-nav-link:hover { color: #ea580c; }
    </style>
</head>
<body>

<header class="tr-header">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ url('/') }}" class="navbar-brand m-0 p-0 d-flex align-items-center gap-2 text-decoration-none">
            <i class="fas fa-shopping-bag text-orange fs-3" style="color: #ea580c;"></i>
            <span class="fw-black m-0" style="font-size: 20px; color: #1e3a8a; font-weight: 900;">منصة <span style="color: #ea580c;">شام</span></span>
        </a>

        <div class="search-box d-none d-md-block flex-grow-1 mx-4">
            <form action="{{ route('products.index') }}" method="GET" class="m-0">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث عن منتج، علامة تجارية أو قسم مخصص...">
            </form>
        </div>

        <div class="header-actions d-none d-md-flex">
            @auth
                @if(Auth::user()->is_vendor)
                    <a href="{{ route('products.dashboard') }}" class="action-item" style="color: #1e3a8a;">
                        <i class="fas fa-store"></i><span>بوابة التجار</span>
                    </a>
                @endif
                <a href="{{ route('favorites.index') }}" class="action-item"><i class="fas fa-heart text-secondary"></i><span>المفضلة</span></a>
                <a href="{{ route('cart.index') }}" class="action-item">
                    <div class="position-relative d-inline-block">
                        <i class="fas fa-shopping-cart text-warning"></i>
                        @php
                            $userCart = \Illuminate\Support\Facades\DB::table('carts')->where('user_id', auth()->id())->first();
                            $cartCount = $userCart ? \Illuminate\Support\Facades\DB::table('cart_items')->where('cart_id', $userCart->id)->sum('quantity') : 0;
                        @endphp
                        <span class="position-absolute badge rounded-pill bg-danger" style="font-size: 9px; top: -8px; left: -10px; padding: 2px 5px;">{{ $cartCount }}</span>
                    </div>
                    <span>سلتي</span>
                </a>
            @endauth
            <a href="{{ route('dashboard') }}" class="action-item">
                <i class="far fa-user-circle text-secondary"></i>
                <span>{{ auth()->check() ? auth()->user()->name : 'حسابي' }}</span>
            </a>
        </div>
    </div>
</header>

<div class="content-wrapper">
    @yield('content')
</div>

<footer class="trendyol-footer">
    <div class="container">
        <div class="row g-4 mb-5 text-start">
            <div class="col-6 col-md-3">
                <h6 class="footer-title">منصة شام</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('pages.show', 'about') }}">نبذة عنا</a></li>
                    <li><a href="{{ route('pages.show', 'about') }}">الأمان في منصة شام</a></li>
                    <li><a href="{{ route('pages.show', 'support') }}">تواصل معنا</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h6 class="footer-title">الحملات</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('pages.show', 'coupons') }}">الحملات النشطة</a></li>
                    <li><a href="{{ route('pages.show', 'coupons') }}">مركز كوبوناتي الفخم</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h6 class="footer-title">البائعون والشركاء</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('vendor.register') }}">البيع على منصة شام</a></li>
                    <li><a href="{{ route('pages.show', 'faq') }}">أكاديمية التجار</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h6 class="footer-title">المساعدة والدعم</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('pages.show', 'faq') }}">الأسئلة المتكررة</a></li>
                    <li><a href="{{ route('pages.show', 'support') }}">المساعدة الحية المباشرة</a></li>
                    <li><a href="{{ route('pages.show', 'returns') }}">كيفية إرجاع المنتجات</a></li>
                </ul>
            </div>
        </div>
        
        <div class="border-top pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <div>
                <button class="btn btn-sm btn-white border shadow-sm fw-bold px-3 py-2 d-inline-flex align-items-center gap-2" disabled style="background-color: #fff;">
                     <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b1/Flag_of_Syria_%281932%E2%80%931958%2C_1961%E2%80%931963%29.svg/320px-Flag_of_Syria_%281932%E2%80%931958%2C_1961%E2%80%931963%29.svg.png" style="width: 22px; border-radius: 2px; border: 1px solid #ddd;">
                     <span class="text-dark">سوريا المحررة</span>
                </button>
            </div>
            <div class="d-flex flex-wrap gap-1">
                <span class="payment-badge"><i class="fab fa-cc-visa text-primary"></i> Visa</span>
                <span class="payment-badge"><i class="fab fa-cc-mastercard text-danger"></i> MasterCard</span>
                <span class="payment-badge"><i class="fas fa-credit-card text-success"></i> ShamCash</span>
                <span class="security-badge">ISO 27001</span>
            </div>
        </div>
        
        <div class="text-center mt-4 pt-2 border-top">
            <p class="text-muted m-0" style="font-size: 11px;">&copy; 2026 منصة شام الرقمية. جميع الحقوق محفوظة ومثبتة برمجياً بالكامل.</p>
        </div>
    </div>
</footer>

<div class="trendyol-fixed-bar d-md-none">
    <a href="{{ url('/') }}" class="bottom-nav-link"><i class="fas fa-home"></i><span>الرئيسية</span></a>
    <a href="{{ route('favorites.index') }}" class="bottom-nav-link"><i class="far fa-heart"></i><span>المفضلة</span></a>
    <a href="{{ route('cart.index') }}" class="bottom-nav-link"><i class="fas fa-shopping-basket"></i><span>سلتي</span></a>
    <a href="{{ route('dashboard') }}" class="bottom-nav-link"><i class="far fa-user"></i><span>حسابي</span></a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>