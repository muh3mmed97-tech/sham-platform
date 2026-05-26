<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة شام | محفظتي الرقمية وحسابي</title>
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
        }
        .content-wrapper { flex: 1; }
        
        /* الهيدر الموحد الفخم لمنصة شام */
        .tr-header { background-color: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 15px 0; }
        .search-box { position: relative; max-width: 600px; width: 100%; }
        .search-box input { width: 100%; padding: 10px 45px 10px 20px; border-radius: 10px; border: 1px solid #cbd5e1; background-color: #f1f5f9; font-size: 14px; transition: all 0.3s; }
        .search-box input:focus { background-color: #ffffff; border-color: #1e3a8a; outline: none; }
        .search-box i { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        
        .header-actions { display: flex; align-items: center; gap: 25px; }
        .action-item { display: flex; flex-direction: column; align-items: center; text-decoration: none; color: #475569; font-size: 12px; font-weight: 600; cursor: pointer; }
        .action-item:hover { color: #1e3a8a; }
        .action-item i { font-size: 20px; margin-bottom: 4px; }
        
        /* القائمة الجانبية الموحدة */
        .sidebar-menu { border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; background: #ffffff; }
        .sidebar-item { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; color: #475569; text-decoration: none; font-weight: 600; border-bottom: 1px solid #f1f5f9; }
        .sidebar-item.active { background-color: #eff6ff; color: #1e3a8a; }

        /* كروت المحفظة الفخمة */
        .balance-card { background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%); color: white; border-radius: 16px; padding: 30px; position: relative; overflow: hidden; }
        .balance-card::before { content: ''; position: absolute; top: -50%; right: -20%; width: 300px; height: 300px; background: rgba(5, 150, 105, 0.15); border-radius: 50%; }
        
        .form-control-custom { border-radius: 8px; border: 1px solid #cbd5e1; padding: 12px; font-size: 14px; }
        .btn-submit-custom { background-color: #059669; color: white; border: none; border-radius: 8px; font-weight: 700; padding: 12px 25px; }
        .btn-submit-custom:hover { background-color: #047857; }
        
        .btn-profile-edit { background-color: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1; border-radius: 8px; font-weight: 600; padding: 8px 16px; text-decoration: none; display: inline-block; font-size: 13px; }
        .btn-profile-edit:hover { background-color: #e2e8f0; color: #1e3a8a; }

        .dropdown-menu-custom { display: none; position: absolute; top: 100%; right: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; width: 220px; padding: 10px 0; z-index: 1100; text-align: right; }
        .action-item-user:hover .dropdown-menu-custom { display: block; }
        .dropdown-item-custom { display: block; padding: 10px 20px; color: #334155; text-decoration: none; font-weight: 600; font-size: 13px; }
        .dropdown-item-custom:hover { background-color: #f8fafc; color: #1e3a8a; }

        .sham-footer { background-color: #ffffff; border-top: 1px solid #e2e8f0; padding: 50px 0 20px 0; margin-top: 60px; color: #475569; }
        .footer-title { color: #0f172a; font-size: 16px; font-weight: 800; margin-bottom: 20px; }
        .footer-links { list-style: none; padding: 0; }
        .footer-links li { margin-bottom: 12px; }
        .footer-links a { color: #64748b; text-decoration: none; font-size: 14px; font-weight: 600; }
        .footer-links a:hover { color: #1e3a8a; }
    </style>
</head>
<body>

<div class="content-wrapper">
    <header class="tr-header shadow-sm mb-5">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="text-decoration-none">
                <h1 class="m-0 fw-black" style="font-size: 25px; color: #1e3a8a; font-weight: 900;">شام<span style="color:#059669;">.</span></h1>
            </a>
            <div class="header-actions">
                <div class="action-item action-item-user">
                    <i class="far fa-user"></i><span>حسابي</span>
                    <div class="dropdown-menu-custom">
                        <a href="{{ url('/account') }}" class="dropdown-item-custom"><i class="fas fa-wallet me-2 text-success"></i> محفظتي الرقمية</a>
                        <a href="{{ url('/my-orders') }}" class="dropdown-item-custom"><i class="fas fa-box me-2 text-primary"></i> سجل طلباتي</a>
                        <a href="{{ url('/favorites') }}" class="dropdown-item-custom"><i class="fas fa-heart me-2 text-danger"></i> المفضلة</a>
                        <a href="{{ url('/profile/edit') }}" class="dropdown-item-custom"><i class="fas fa-user-cog me-2 text-secondary"></i> إعدادات الحساب</a>
                        <a href="{{ url('/logout') }}" class="dropdown-item-custom text-danger"><i class="fas fa-sign-out-alt me-2"></i> خروج</a>
                    </div>
                </div>
                <a href="{{ url('/favorites') }}" class="action-item"><i class="far fa-heart"></i><span>المفضلة</span></a>
                <a href="{{ url('/cart') }}" class="action-item"><i class="far fa-shopping-bag"></i><span>سلتي</span></a>
            </div>
        </div>
    </header>

    <div class="container my-5 text-start">
        <div class="row g-4">
            <div class="col-12 col-md-4 col-lg-3">
                <div class="sidebar-menu shadow-sm">
                    <a href="{{ url('/account') }}" class="sidebar-item active"><span><i class="fas fa-user me-2 text-primary"></i> حسابي والمحفظة</span><i class="fas fa-chevron-left small"></i></a>
                    <a href="{{ url('/my-orders') }}" class="sidebar-item"><span><i class="fas fa-shopping-bag me-2 text-success"></i> سجل طلباتي</span><i class="fas fa-chevron-left small text-muted"></i></a>
                    <a href="{{ url('/favorites') }}" class="sidebar-item"><span><i class="fas fa-heart me-2 text-danger"></i> المنتجات المفضلة</span><i class="fas fa-chevron-left small text-muted"></i></a>
                    <a href="{{ url('/reviews') }}" class="sidebar-item"><span><i class="fas fa-star me-2 text-warning"></i> التقييمات والمراجعات</span><i class="fas fa-chevron-left small text-muted"></i></a>
                    <a href="{{ url('/support') }}" class="sidebar-item"><span><i class="fas fa-headset me-2 text-info"></i> الدعم الفني</span><i class="fas fa-chevron-left small text-muted"></i></a>
                </div>
            </div>

            <div class="col-12 col-md-8 col-lg-9">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm rounded-3 p-3 mb-4 fw-bold"><i class="fas fa-check-circle me-2"></i> {{ session('success') }}</div>
                @endif

                <div class="bg-white border rounded-3 p-4 shadow-sm mb-4 text-center">
                    <div class="my-3">
                        <i class="fas fa-user-circle text-secondary mb-2" style="font-size: 72px;"></i>
                        <h4 class="fw-bold text-dark m-0">{{ $user->name }}</h4>
                        <p class="text-muted small mb-3">{{ $user->email }}</p>
                        <a href="{{ url('/profile/edit') }}" class="btn-profile-edit"><i class="fas fa-user-edit me-1"></i> تعديل بيانات الحساب والأمان</a>
                    </div>

                    <div class="balance-card my-4 text-start shadow-sm">
                        <p class="m-0 small text-uppercase opacity-75 fw-bold"><i class="fas fa-wallet me-1"></i> رصيد الحساب الحالي المعتمد</p>
                        <h2 class="fw-black m-0 mt-2" style="font-weight: 900; font-size: 32px;">{{ number_format($balance) }} <span style="font-size: 18px; font-weight: 700;">ل.س</span></h2>
                    </div>

                    <div class="border-top pt-4 text-start">
                        <h6 class="fw-bold text-dark mb-3"><i class="fas fa-plus-circle text-success me-1"></i> طلب شحن رصيد المحفظة الرقمية</h6>
                        <form action="{{ route('wallet.deposit') }}" method="POST">
                            @csrf
                            <div class="row g-2 align-items-center">
                                <div class="col-grow flex-grow-1">
                                    <input type="number" name="amount" class="form-control form-control-custom w-100" placeholder="أدخل مبلغ الشحن، مثال: 50000" min="500" required>
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn-submit-custom h-100"><i class="fas fa-bolt me-1"></i> شحن الحساب</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<footer class="sham-footer text-start">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-12 col-md-6">
                <h5 class="footer-title" style="color: #1e3a8a;">منصة شام</h5>
                <p class="small text-muted" style="line-height: 1.6;">منصتك الرائدة للتجارة الرقمية الفورية والشراء الآمن مدعومة بالكامل بأحدث نظم الأمان البرمجية لعام 2026.</p>
            </div>
            <div class="col-12 col-md-6 text-md-end">
                <p class="m-0 small text-muted pt-4">حقوق الطبع والنشر © جميع الحقوق محفوظة لمنصة SHAM .</p>
            </div>
        </div>
    </div>
</footer>

</body>
</html>