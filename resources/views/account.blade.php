<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدى | حسابي الشخصي</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* إلغاء اللون الأزرق من الخلفية تماماً وجعلها بلون المتجر المريح */
        body { background-color: #fcfcfc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; overflow-x: hidden; color: #1a202c; }
        
        /* الهيدر العلوي الأبيض لمدى */
        .main-header { background-color: #ffffff; padding: 12px 0; border-bottom: 1px solid #f2f3f5; }
        .brand-link-group { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-title-text { color: #1a202c; font-size: 26px; font-weight: 900; margin: 0; line-height: 1.1; }
        .brand-subtitle-text { color: #e67e22; font-size: 11px; font-weight: 700; margin: 2px 0 0 0; display: block; }
        
        /* رابط العودة للمتجر بالرمادي النظيف بدون تلوين أزرق */
        .back-store-link { color: #718096; text-decoration: none; font-size: 14px; font-weight: bold; transition: color 0.2s; }
        .back-store-link:hover { color: #e67e22; }

        /* كرت الملف الشخصي العلوي بلون كحلي ورمادي داكن متناسق مع اللوجو */
        .profile-hero-card { background: linear-gradient(135deg, #2c3e50, #1a252f); border-radius: 16px; padding: 25px; color: white; margin-bottom: 25px; border: none; }
        .avatar-circle { width: 65px; height: 65px; background-color: #e67e22; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 26px; font-weight: bold; border: 3px solid rgba(255,255,255,0.15); }
        
        /* أزرار الوصول السريع الأربعة - على نمط تطبيق ترينديول */
        .quick-action-tile { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px 10px; text-align: center; text-decoration: none; color: #4a5568; transition: all 0.2s ease; display: block; }
        .quick-action-tile:hover { transform: translateY(-3px); border-color: #e67e22; color: #e67e22; box-shadow: 0 8px 15px rgba(0,0,0,0.03); }
        .quick-action-icon { font-size: 24px; color: #e67e22; margin-bottom: 8px; }
        
        /* قائمة الخيارات السفلية المرتبة - حماية كاملة من روابط المتصفح الزرقاء */
        .account-menu-card { background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; overflow: hidden; }
        .account-menu-item { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; color: #4a5568; text-decoration: none; border-bottom: 1px solid #f7fafc; transition: all 0.2s; }
        .account-menu-item:last-child { border-bottom: none; }
        .account-menu-item:hover { background-color: #fcfcfc; color: #e67e22; }
        
        .menu-item-right { display: flex; align-items: center; gap: 12px; font-weight: 600; font-size: 14px; }
        .menu-item-icon { width: 24px; text-align: center; font-size: 16px; color: #718096; }
        
        /* تنسيق مخصص لبوابة التاجر باللون البرتقالي الهادئ لمنع التداخل اللوني */
        .merchant-gateway-item { background-color: #fffaf7; color: #1a202c; }
        .merchant-gateway-item:hover { background-color: #fbeee6; color: #d35400; }
        .merchant-accent-color { color: #e67e22 !important; }
    </style>
</head>
<body>

<header class="main-header shadow-sm mb-4">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ url('/') }}" class="back-store-link"><i class="fas fa-arrow-right me-1"></i> العودة للرئيسية</a>
        <a href="{{ url('/') }}" class="brand-link-group">
            <div class="text-right">
                <h1 class="brand-title-text">مدى</h1>
                <span class="brand-subtitle-text">خياراتك مالها حدود</span>
            </div>
            <img src="{{ asset('images/logo.png') }}" style="height: 48px; width: auto; object-fit: contain;" alt="مدى">
        </a>
    </div>
</header>

<div class="container my-4" style="max-width: 750px;">
    
    <div class="card profile-hero-card shadow-sm">
        <div class="d-flex align-items-center gap-3 text-start">
            <div class="avatar-circle">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <h4 class="fw-bold m-0" style="font-size: 18px;">أهلاً بك في حسابك الشخصي</h4>
                <p class="small m-0 text-white-50 mt-1" style="font-size: 12px;">إدارة كاملة لطلباتك ومحفظتك في متجر مدى</p>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-3">
            <a href="#" class="quick-action-tile shadow-sm">
                <i class="fas fa-box-open quick-action-icon"></i>
                <div class="fw-bold" style="font-size: 12px;">طلباتي</div>
            </a>
        </div>
        <div class="col-3">
            <a href="#" class="quick-action-tile shadow-sm">
                <i class="fas fa-wallet quick-action-icon"></i>
                <div class="fw-bold" style="font-size: 12px;">محفظتي</div>
            </a>
        </div>
        <div class="col-3">
            <a href="#" class="quick-action-tile shadow-sm">
                <i class="fas fa-tags quick-action-icon"></i>
                <div class="fw-bold" style="font-size: 12px;">كوبوناتي</div>
            </a>
        </div>
        <div class="col-3">
            <a href="#" class="quick-action-tile shadow-sm">
                <i class="fas fa-headset quick-action-icon"></i>
                <div class="fw-bold" style="font-size: 12px;">المساعدة</div>
            </a>
        </div>
    </div>

    <div class="card account-menu-card shadow-sm text-start">
        
        <a href="#" class="account-menu-item">
            <div class="menu-item-right">
                <i class="fas fa-heart menu-item-icon" style="color: #e74c3c;"></i>
                <span>المنتجات المفضلة</span>
            </div>
            <i class="fas fa-chevron-left text-muted small"></i>
        </a>

        <a href="#" class="account-menu-item">
            <div class="menu-item-right">
                <i class="fas fa-star menu-item-icon" style="color: #f1c40f;"></i>
                <span>تعليقات وتقييمات المنتجات</span>
            </div>
            <i class="fas fa-chevron-left text-muted small"></i>
        </a>

        <a href="#" class="account-menu-item">
            <div class="menu-item-right">
                <i class="fas fa-bell menu-item-icon" style="color: #34495e;"></i>
                <span>صندوق التنبيهات وإشعارات العروض</span>
            </div>
            <i class="fas fa-chevron-left text-muted small"></i>
        </a>

        <a href="#" class="account-menu-item">
            <div class="menu-item-right">
                <i class="fas fa-map-marker-alt menu-item-icon"></i>
                <span>دفتر العناوين وتفاصيل الشحن</span>
            </div>
            <i class="fas fa-chevron-left text-muted small"></i>
        </a>

        <a href="#" class="account-menu-item">
            <div class="menu-item-right">
                <i class="fas fa-user-cog menu-item-icon"></i>
                <span>إعدادات الحساب وكلمة المرور</span>
            </div>
            <i class="fas fa-chevron-left text-muted small"></i>
        </a>

        <a href="{{ url('/admin/products') }}" class="account-menu-item merchant-gateway-item">
            <div class="menu-item-right">
                <i class="fas fa-user-gear menu-item-icon merchant-accent-color"></i>
                <span class="fw-bold">بوابة التاجر (لوحة التحكم بالمنتجات)</span>
            </div>
            <i class="fas fa-chevron-left text-muted small merchant-accent-color"></i>
        </a>

        <a href="#" class="account-menu-item" onclick="event.preventDefault(); alert('تم تسجيل الخروج بنجاح من متجر مدى!');">
            <div class="menu-item-right text-danger">
                <i class="fas fa-sign-out-alt menu-item-icon text-danger"></i>
                <span>تسجيل الخروج</span>
            </div>
            <i class="fas fa-chevron-left text-danger small"></i>
        </a>

    </div>

    <div class="py-5"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>