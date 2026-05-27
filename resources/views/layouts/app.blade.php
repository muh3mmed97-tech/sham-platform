<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة شام | كل ما تحتاج، تحت سقف واحد</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background-color: #f8fafc; 
            background-image: url('https://www.transparenttextures.com/patterns/arabesque.png'); 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            color: #1e293b; 
            display: flex; 
            flex-direction: column; 
            min-height: 100vh;
            padding-bottom: 85px;
        }
        .content-wrapper { flex: 1; }
        
        /* الهيدر العلوي */
        .tr-header { background-color: #ffffff; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 1000; padding: 15px 0; }
        .search-box { position: relative; max-width: 500px; width: 100%; }
        .search-box input { width: 100%; padding: 10px 45px 10px 20px; border-radius: 12px; border: 1px solid #cbd5e1; background-color: #f1f5f9; font-size: 14px; transition: all 0.3s; }
        .search-box input:focus { background-color: #ffffff; border-color: #1e3a8a; outline: none; box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1); }
        .search-box i { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 16px; }
        
        .header-actions { display: flex; align-items: center; gap: 20px; }
        .action-item { display: flex; flex-direction: column; align-items: center; text-decoration: none; color: #475569; font-size: 12px; font-weight: 600; transition: all 0.2s; cursor: pointer; }
        .action-item:hover { color: #1e3a8a; }
        .action-item i { font-size: 19px; margin-bottom: 4px; }
        
        /* شريط تصنيفات الأقسام */
        .nav-categories { background-color: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 12px 0; overflow-x: auto; white-space: nowrap; }
        .cat-link { color: #334155; text-decoration: none; font-weight: 700; font-size: 14px; padding: 6px 18px; border-radius: 20px; transition: all 0.2s; display: inline-block; }
        .cat-link:hover, .cat-link.active { color: #ffffff; background-color: #1e3a8a; }

        /* شريط ترنديول السفلي المثبت للكل */
        .trendyol-fixed-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 65px;
            background-color: #ffffff;
            box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.08);
            border-top: 1px solid #e2e8f0;
            z-index: 9999;
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding-bottom: env(safe-area-inset-bottom);
        }
        .bottom-nav-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            transition: all 0.2s ease;
            width: 25%;
            height: 100%;
            cursor: pointer;
        }
        .bottom-nav-link i { font-size: 20px; margin-bottom: 2px; }
        .bottom-nav-link:hover, .bottom-nav-link.active { color: #1e3a8a; }
        
        /* كتل كروت مركز التحكم */
        .setting-block {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 15px;
            text-align: right;
        }
        .setting-block-title {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>

<header class="tr-header">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ url('/') }}" class="navbar-brand m-0 p-0 d-flex align-items-center gap-2">
            <i class="fas fa-store text-primary" style="font-size: 24px;"></i>
            <span class="fw-black m-0" style="font-size: 20px; color: #1e3a8a; font-weight: 900;">منصة شـام</span>
        </a>

        <div class="search-box d-none d-md-block">
            <form action="{{ route('products.index') }}" method="GET">
                <i class="fas fa-search"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث عن منتج، علامة تجارية أو قسم مخصص...">
            </form>
        </div>

        <div class="header-actions d-none d-md-flex">
            {{-- إصلاح لقطة المعلم: توجيه الراوت إلى لوحة التاجر المعرّفة لتفادي الشاشة الحمراء --}}
            <a href="{{ route('products.dashboard') }}" class="action-item" style="color: #0284c7;">
                <i class="fas fa-user-tie"></i>
                <span>بوابة التجار</span>
            </a>
            <a class="action-item" data-bs-toggle="modal" data-bs-target="#profileModal">
                <i class="far fa-user-circle"></i>
                <span>حسابي</span>
            </a>
        </div>
    </div>
</header>

<nav class="nav-categories">
    <div class="container d-flex gap-2 justify-content-start align-items-center">
        <a href="{{ route('products.index') }}" class="cat-link {{ !request('category_id') && !request('custom_cat') ? 'active' : '' }}">كل المعروضات</a>
        <a href="{{ route('products.index', ['custom_cat' => 'kids']) }}" class="cat-link {{ request('custom_cat') == 'kids' ? 'active' : '' }}"><i class="fas fa-child me-1 text-warning"></i> أطفال</a>
        <a href="{{ route('products.index', ['custom_cat' => 'market']) }}" class="cat-link {{ request('custom_cat') == 'market' ? 'active' : '' }}"><i class="fas fa-shopping-basket me-1 text-success"></i> ماركت</a>
        
        @if(isset($categories))
            @foreach($categories as $cat)
                @php
                    $icon = 'fa-tag text-secondary'; 
                    $colorStyle = '';
                    $nameLower = mb_strtolower($cat->name);
                    if (str_contains($nameLower, 'ملابس') || str_contains($nameLower, 'موضة') || str_contains($nameLower, 'أزياء')) { $icon = 'fa-tshirt text-danger'; }
                    elseif (str_contains($nameLower, 'إلكترونيات') || str_contains($nameLower, 'كهربائيات') || str_contains($nameLower, 'موبايل')) { $icon = 'fa-laptop text-info'; }
                    elseif (str_contains($nameLower, 'أحذية') || str_contains($nameLower, 'شوز')) { $icon = 'fa-shoe-prints text-primary'; }
                    elseif (str_contains($nameLower, 'عطور') || str_contains($nameLower, 'تجميل')) { $icon = 'fa-spray-can'; $colorStyle = 'color: #ec4899;'; }
                    elseif (str_contains($nameLower, 'منزل') || str_contains($nameLower, 'مطبخ')) { $icon = 'fa-home text-muted'; }
                @endphp
                <a href="{{ route('products.index', ['category_id' => $cat->id]) }}" class="cat-link {{ request('category_id') == $cat->id ? 'active' : '' }}">
                    <i class="fas {{ $icon }} me-1" style="{{ $colorStyle }}"></i> {{ $cat->name }}
                </a>
            @endforeach
        @endif
    </div>
</nav>

<div class="content-wrapper">
    @yield('content')
</div>

<div class="trendyol-fixed-bar">
    <a href="{{ url('/') }}" class="bottom-nav-link {{ request()->is('/') ? 'active' : '' }}">
        <i class="fas fa-home"></i>
        <span>الرئيسية</span>
    </a>
    <a href="{{ route('favorites.index') }}" class="bottom-nav-link {{ request()->is('favorites') ? 'active' : '' }}">
        <i class="far fa-heart"></i>
        <span>المفضلة</span>
    </a>
    <a href="{{ route('cart.index') }}" class="bottom-nav-link {{ request()->is('cart') ? 'active' : '' }}">
        <i class="far fa-shopping-bag"></i>
        <span>سلتي</span>
    </a>
    <a class="bottom-nav-link active" data-bs-toggle="modal" data-bs-target="#profileModal">
        <i class="fas fa-user"></i>
        <span>حسابي</span>
    </a>
</div>

<div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true" style="font-family: 'Segoe UI', Tahoma, sans-serif;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4 shadow-lg text-start" style="background-color: #f8fafc;">
            <div class="modal-header border-0 bg-white pb-2">
                <h6 class="modal-title fw-black text-dark" id="profileModalLabel" style="font-weight: 800;"><i class="fas fa-sliders-h me-1 text-primary"></i> مركز التحكم الشخصي</h6>
                <button type="button" class="btn-close m-0 ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-3 pb-5">
                @auth
                    <div class="bg-white border rounded-4 p-3 text-center mb-3 shadow-sm">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm mx-auto mb-2" style="width: 55px; height: 55px; font-size: 20px; font-weight: bold; background: linear-gradient(135deg, #1e3a8a 0%, #0ea5e9 100%) !important;">
                            {{ mb_substr(Auth::user()->name, 0, 1, 'utf-8') }}
                        </div>
                        <h6 class="fw-bold text-dark m-0">{{ Auth::user()->name }}</h6>
                        <small class="text-muted" style="font-size: 11px;">{{ Auth::user()->email }}</small>
                    </div>

                    <div class="setting-block shadow-sm">
                        <div class="setting-block-title"><i class="fas fa-user-edit text-primary"></i> معلومات الحساب الشخصي</div>
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label text-secondary m-0 mb-1" style="font-size: 11px; font-weight: 600;">الاسم الكامل</label>
                                <input type="text" name="name" class="form-control form-control-sm rounded-3 text-dark fw-bold" value="{{ Auth::user()->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-secondary m-0 mb-1" style="font-size: 11px; font-weight: 600;">البريد الإلكتروني للاتصال</label>
                                <input type="email" name="email" class="form-control form-control-sm rounded-3 text-dark fw-bold" value="{{ Auth::user()->email }}" required>
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary w-100 rounded-3 fw-bold" style="background-color: #1e3a8a; border: none;">تحديث البيانات الحين</button>
                        </form>
                    </div>

                    <div class="setting-block shadow-sm">
                        <div class="setting-block-title">
                            <i class="fas fa-wallet text-primary"></i> 
                            <span>محفظة <strong class="text-success" style="font-weight: 900;">شام كاش ShamCash</strong></span>
                        </div>
                        <div class="p-2.5 rounded-3 text-white mb-3 text-center shadow-sm" style="background: linear-gradient(135deg, #1e3a8a 0%, #10b981 100%);">
                            <small class="opacity-90 d-block" style="font-size: 11px; font-weight: 600;">رصيد شام كاش المتاح</small>
                            <h4 class="fw-black m-0" style="font-weight: 800;">{{ number_format(Auth::user()->balance, 2) }} <span style="font-size: 13px;">ل.س</span></h4>
                        </div>
                        
                        <div class="bg-light rounded-3 p-3 border text-start">
                            <span class="small fw-bold text-dark d-block mb-2"><i class="fas fa-coins text-warning me-1"></i> إيداع عبر تطبيق شام كاش:</span>
                            <div class="text-muted mb-3" style="font-size: 11px; line-height: 1.45;">
                                يرجى تحويل مبلغ الشحن إلى حساب "شام كاش" الخاص بإدارة المنصة، ثم أدخل تفاصيل الحركة لتغذية رصيدك فوراً:
                            </div>
                            
                            @if(session('deposit_success'))
                                <div class="alert alert-success p-2 small fw-bold mb-2 text-success" style="font-size: 11px; background-color: #e6f4ea; border: none; border-radius: 6px;">
                                    <i class="fas fa-check-circle me-1"></i> {{ session('deposit_success') }}
                                </div>
                            @endif
                            @if($errors->has('transaction_number'))
                                <div class="alert alert-danger p-2 small mb-2 text-danger" style="font-size: 11px; background-color: #fce8e6; border: none; border-radius: 6px;">
                                    <i class="fas fa-exclamation-circle me-1"></i> رقم عملية شام كاش هذا تم إرساله مسبقاً!
                                </div>
                            @endif

                            <form action="{{ route('deposit.store') }}" method="POST" class="m-0">
                                @csrf
                                <div class="mb-2">
                                    <input type="number" name="amount" class="form-control form-control-sm rounded-3" placeholder="المبلغ المراد إيداعه (ل.س)..." required min="1000">
                                </div>
                                <div class="mb-2">
                                    <input type="text" name="transaction_number" class="form-control form-control-sm rounded-3" placeholder="رقم العملية / المرجع من تطبيق شام كاش..." required>
                                </div>
                                <button type="submit" class="btn btn-sm btn-dark w-100 rounded-3 fw-bold shadow-sm" style="background-color: #111827; border: none; font-size: 12px;"><i class="fas fa-paper-plane text-success me-1"></i> طلب شحن رصيد شام كاش</button>
                            </form>
                        </div>
                    </div>

                    <div class="setting-block shadow-sm">
                        <div class="setting-block-title"><i class="fas fa-star text-warning"></i> التفاعل والنشاط الفوري</div>
                        <div class="d-flex justify-content-around text-center py-2 bg-light rounded-3">
                            <a href="{{ route('favorites.index') }}" class="text-decoration-none text-dark" style="width: 45%;">
                                <i class="fas fa-heart text-danger mb-1 d-block"></i>
                                <span class="small text-muted fw-bold" style="font-size: 11px;">قائمة المفضلة</span>
                            </a>
                            <div class="border-end" style="width: 1px; background-color: #cbd5e1;"></div>
                            <div style="width: 45%;">
                                <i class="fas fa-star text-warning mb-1 d-block"></i>
                                <span class="small text-muted fw-bold" style="font-size: 11px;">0 تقييمات</span>
                            </div>
                        </div>
                    </div>

                    <div class="setting-block shadow-sm">
                        <div class="setting-block-title"><i class="fas fa-headset text-info"></i> الدعم الفني والمساعدة المباشرة</div>
                        <form action="#" method="POST" onsubmit="alert('تم إرسال تذكرتك بنجاح لفريق دعم شام الفني!'); return false;">
                            <div class="mb-2">
                                <input type="text" class="form-control form-control-sm rounded-3" placeholder="عنوان الاستفسار أو المشكلة بالمنصة..." required>
                            </div>
                            <div class="mb-2">
                                <textarea class="form-control form-control-sm rounded-3" rows="2" placeholder="اكتب تفاصيل استفسارك هنا ومقترحاتك..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-sm btn-success w-100 rounded-3 fw-bold" style="background-color: #198754; border: none;">إرسال تذكرة المساعدة</button>
                        </form>
                    </div>

                    <div class="mb-5 pb-4">
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100 fw-bold rounded-3 py-2"><i class="fas fa-sign-out-alt me-1"></i> تسجيل الخروج من الحساب آلياً</button>
                        </form>
                    </div>
                    
                @else
                    <div class="text-center py-4 bg-white rounded-4 border p-3">
                        <i class="fas fa-user-lock text-muted mb-3" style="font-size: 50px; opacity: 0.4;"></i>
                        <h6 class="fw-black text-dark mb-1" style="font-weight: 800; font-size: 15px;">مرحباً بك في منصة شام الرقمية</h6>
                        <p class="text-muted small mb-4 px-2" style="font-size: 12px;">يرجى تسجيل الدخول لتتمكن من استعراض كروت الحساب، محفظتك الرقمية الآمنة، وجناح الدعم الفني والمساعدة.</p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('login') }}" class="btn btn-primary fw-bold py-2 rounded-3" style="background-color: #1e3a8a; border: none; font-size: 13px;">
                                <i class="fas fa-sign-in-alt me-1"></i> تسجيل الدخول الآن
                            </a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>