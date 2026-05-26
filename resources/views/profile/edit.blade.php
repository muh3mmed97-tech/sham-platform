<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة شام | إعدادات الحساب الشخصي</title>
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
        
        .tr-header { background-color: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 15px 0; }
        .header-actions { display: flex; align-items: center; gap: 25px; }
        .action-item { display: flex; flex-direction: column; align-items: center; text-decoration: none; color: #475569; font-size: 12px; font-weight: 600; }
        .action-item:hover { color: #1e3a8a; }
        .action-item i { font-size: 20px; margin-bottom: 4px; }
        
        .sidebar-menu { border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; background: #ffffff; }
        .sidebar-item { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; color: #475569; text-decoration: none; font-weight: 600; border-bottom: 1px solid #f1f5f9; }
        .sidebar-item.active { background-color: #eff6ff; color: #1e3a8a; }

        .form-control-custom { border-radius: 8px; border: 1px solid #cbd5e1; font-size: 14px; padding: 10px 15px; background-color: #ffffff; width: 100%; transition: all 0.2s; }
        .form-control-custom:focus { border-color: #1e3a8a; outline: none; box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1); }
        
        .btn-submit-profile { background-color: #059669; color: white; border: none; border-radius: 8px; font-weight: 700; padding: 12px 25px; font-size: 14px; transition: all 0.2s; cursor: pointer; }
        .btn-submit-profile:hover { background-color: #047857; }

        .dropdown-menu-custom { display: none; position: absolute; top: 100%; right: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; width: 220px; padding: 10px 0; z-index: 1100; text-align: right; }
        .action-item-user:hover .dropdown-menu-custom { display: block; }
        .dropdown-item-custom { display: block; padding: 10px 20px; color: #334155; text-decoration: none; font-weight: 600; }

        .sham-footer { background-color: #ffffff; border-top: 1px solid #e2e8f0; padding: 40px 0 20px 0; margin-top: 60px; color: #475569; }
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
                        <a href="{{ url('/account') }}" class="dropdown-item-custom">محفظتي الرقمية</a>
                        <a href="{{ url('/my-orders') }}" class="dropdown-item-custom">سجل طلباتي</a>
                        <a href="{{ url('/logout') }}" class="dropdown-item-custom text-danger">تسجيل الخروج</a>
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
                    <a href="{{ url('/account') }}" class="sidebar-item active"><span><i class="fas fa-user me-2 text-primary"></i> حسابي الشخصي</span><i class="fas fa-chevron-left small"></i></a>
                    <a href="{{ url('/my-orders') }}" class="sidebar-item"><span><i class="fas fa-shopping-bag me-2 text-success"></i> سجل طلباتي</span><i class="fas fa-chevron-left small text-muted"></i></a>
                    <a href="{{ url('/favorites') }}" class="sidebar-item"><span><i class="fas fa-heart me-2 text-danger"></i> المنتجات المفضلة</span><i class="fas fa-chevron-left small text-muted"></i></a>
                    <a href="{{ url('/reviews') }}" class="sidebar-item"><span><i class="fas fa-star me-2 text-warning"></i> التقييمات والمراجعات</span><i class="fas fa-chevron-left small text-muted"></i></a>
                    <a href="{{ url('/support') }}" class="sidebar-item"><span><i class="fas fa-headset me-2 text-info"></i> الدعم الفني</span><i class="fas fa-chevron-left small text-muted"></i></a>
                </div>
            </div>

            <div class="col-12 col-md-8 col-lg-9">
                @if(session('success'))
                    <div class="alert alert-success d-flex align-items-center mb-4 border-0 shadow-sm rounded-3 p-3 fw-bold">
                        <i class="fas fa-check-circle me-2 fs-5 text-success"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger mb-4 border-0 shadow-sm rounded-3 p-3 text-start">
                        <ul class="m-0 px-3">
                            @foreach($errors->all() as $error)
                                <li class="small fw-bold">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white border rounded-3 p-4 shadow-sm mb-4">
                    <div class="border-bottom pb-3 mb-4">
                        <h5 class="fw-bold m-0" style="color: #0f172a;"><i class="fas fa-user-cog text-primary me-2"></i> تعديل بيانات الحساب والأمان</h5>
                        <p class="text-muted small m-0 mt-1">تحديث معلوماتك الأساسية مع ميزة المفتاح التلقائي للدول</p>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-bold">الاسم الكامل</label>
                                <input type="text" name="name" class="form-control form-control-custom" value="{{ $user->name }}" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-bold">البريد الإلكتروني</label>
                                <input type="email" name="email" class="form-control form-control-custom" value="{{ $user->email }}" required>
                            </div>
                            
                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-bold">اختر الدولة</label>
                                <select id="countrySelect" class="form-control form-control-custom">
                                    <option value="" disabled selected>-- اختر الدولة لتوليد المفتاح تلقائياً --</option>
                                    <option value="+963">سوريا (+963)</option>
                                    <option value="+90">تركيا (+90)</option>
                                    <option value="+971">الإمارات (+971)</option>
                                    <option value="+966">السعودية (+966)</option>
                                    <option value="+962">الأردن (+962)</option>
                                    <option value="+964">العراق (+964)</option>
                                    <option value="+965">الكويت (+965)</option>
                                    <option value="+974">قطر (+974)</option>
                                    <option value="+20">مصر (+20)</option>
                                </select>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-bold">رقم تليفون التواصل (مع المفتاح)</label>
                                <input type="text" id="phoneInput" name="phone" class="form-control form-control-custom" value="{{ $user->phone ?? '' }}" placeholder="اختر الدولة أولاً ثم أكمل الرقم">
                            </div>

                            <div class="border-top pt-4 mt-4 w-100">
                                <h6 class="fw-bold text-dark mb-2"><i class="fas fa-lock text-secondary me-1"></i> تغيير كلمة المرور (اتركها فارغة إن لم ترغب بالتعديل)</h6>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-bold">كلمة المرور الجديدة</label>
                                <input type="password" name="password" class="form-control form-control-custom" placeholder="••••••••">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-bold">تأكيد كلمة المرور</label>
                                <input type="password" name="password_confirmation" class="form-control form-control-custom" placeholder="••••••••">
                            </div>
                            
                            <div class="col-12 text-end mt-4">
                                <button type="submit" class="btn-submit-profile"><i class="fas fa-save me-1"></i> حفظ تغييرات الحساب</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="sham-footer text-center small text-muted">
    <p class="m-0">حقوق الطبع والنشر © جميع الحقوق محفوظة لمنصة SHAM .</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bundle.min.js"></script>

<script>
document.getElementById('countrySelect').addEventListener('change', function() {
    var prefix = this.value;
    var phoneInput = document.getElementById('phoneInput');
    var currentVal = phoneInput.value;

    // نمسح أي مفاتيح دولية سابقة إذا كانت تبدأ بـ + لمنع التكرار
    if(currentVal.startsWith('+')) {
        // نحاول استخلاص الرقم الصافي بعد المفتاح القديم (حذف أول 3 أو 4 خانات)
        // الأفضل مسحه وتجهيز الحقل بالمفتاح الجديد مباشرة لتفادي اللخبطة
        phoneInput.value = prefix + " ";
    } else {
        // إذا كان فارغاً أو مكتوباً بدون مفتاح نلصق المفتاح بالبداية
        phoneInput.value = prefix + " " + currentVal;
    }
    
    phoneInput.focus();
});
</script>

</body>
</html>