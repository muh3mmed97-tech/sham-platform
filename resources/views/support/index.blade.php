<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة شام | مركز الدعم الفني</title>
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
        
        /* القائمة الجانبية الموحدة للحساب */
        .sidebar-menu { border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; background: #ffffff; box-shadow: 0 4px 6px rgba(0,0,0,0.01); }
        .sidebar-item { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; color: #475569; text-decoration: none; font-weight: 600; border-bottom: 1px solid #f1f5f9; transition: all 0.2s; }
        .sidebar-item:last-child { border-bottom: none; }
        .sidebar-item:hover, .sidebar-item.active { background-color: #eff6ff; color: #1e3a8a; }

        /* ستايل التذاكر ونظام الدعم المطور */
        .ticket-card-row { border: 1px solid #e2e8f0; border-radius: 10px; padding: 15px 20px; background-color: #ffffff; margin-bottom: 12px; transition: border-color 0.2s; }
        .ticket-card-row:hover { border-color: #1e3a8a; }
        
        .form-control-custom { border-radius: 8px; border: 1px solid #cbd5e1; font-size: 14px; padding: 12px 15px; transition: all 0.2s; }
        .form-control-custom:focus { border-color: #1e3a8a; box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1); outline: none; }
        
        .btn-submit-ticket { background-color: #1e3a8a; color: white; border: none; border-radius: 8px; font-weight: 700; padding: 12px 25px; font-size: 14px; transition: all 0.2s; }
        .btn-submit-ticket:hover { background-color: #0ea5e9; }

        /* شارات حالة التذكرة الملونة */
        .badge-status { font-size: 11px; font-weight: 700; padding: 5px 12px; border-radius: 20px; }
        .status-open { background-color: #eff6ff; color: #1e40af; }
        .status-closed { background-color: #f1f5f9; color: #475569; }
        .status-replied { background-color: #ecfdf5; color: #065f46; }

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
                <input type="text" name="search" placeholder="ابحث في منصة شام عن مركز المساعدة...">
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

                <a href="{{ url('/favorites') }}" class="action-item">
                    <i class="far fa-heart"></i>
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
                    <a href="{{ url('/favorites') }}" class="sidebar-item">
                        <span><i class="fas fa-heart me-2 text-danger"></i> المنتجات المفضلة</span>
                        <i class="fas fa-chevron-left small text-muted"></i>
                    </a>
                    <a href="{{ url('/reviews') }}" class="sidebar-item">
                        <span><i class="fas fa-star me-2 text-warning"></i> التقييمات والمراجعات</span>
                        <i class="fas fa-chevron-left small text-muted"></i>
                    </a>
                    <a href="{{ url('/support') }}" class="sidebar-item active">
                        <span><i class="fas fa-headset me-2 text-info"></i> الدعم الفني</span>
                        <i class="fas fa-chevron-left small"></i>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-8 col-lg-9">
                <div class="bg-white border rounded-3 p-4 shadow-sm mb-4">
                    <div class="border-bottom pb-3 mb-4">
                        <h5 class="fw-bold m-0" style="color: #0f172a;"><i class="fas fa-headset text-info me-2"></i> مركز الدعم والمساعدة المباشرة</h5>
                        <p class="text-muted small m-0 mt-1">فريق شام في خدمتك! افتح تذكرة جديدة لأي استفسار أو مشكلة تواجهك وسنقوم بالرد الفوري</p>
                    </div>

                    <form action="{{ route('support.store') }}" method="POST" class="mb-5">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-bold text-dark">عنوان الاستفسار / التذكرة</label>
                                <input type="text" name="subject" class="form-control form-control-custom" placeholder="مثال: استفسار عن شحن رصيد المحفظة" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-bold text-dark">قسم الدعم المختص</label>
                                <select name="department" class="form-select form-control-custom" required>
                                    <option value="wallet">قسم المحفظة الرقمية والمدفوعات</option>
                                    <option value="shipping">قسم الشحن وتوصيل الطلبيات</option>
                                    <option value="general">استفسارات عامة وشكاوى</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark">تفاصيل المشكلة أو الرسالة بالكامل</label>
                                <textarea name="message" rows="4" class="form-control form-control-custom" placeholder="يرجى كتابة تفاصيل طلبك أو رقم الفاتورة لكي نتمكن من مساعدتك بأسرع شكل ممكن..." required></textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn-submit-ticket"><i class="fas fa-paper-plane me-1"></i> إرسال التذكرة الفورية</button>
                            </div>
                        </div>
                    </form>

                    <h6 class="fw-bold text-dark border-top pt-4 mb-3">سجل تذاكر المساعدة الخاصة بك:</h6>

                    @forelse($tickets as $ticket)
                        <div class="ticket-card-row shadow-sm text-start">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                <h6 class="fw-bold m-0 text-dark" style="font-size: 14px;">{{ $ticket->subject }}</h6>
                                <span class="badge-status 
                                    {{ $ticket->status == 'open' ? 'status-open' : ($ticket->status == 'replied' ? 'status-replied' : 'status-closed') }}">
                                    {{ $ticket->status == 'open' ? 'قيد الانتظار' : ($ticket->status == 'replied' ? 'تم الرد' : 'مغلقة') }}
                                </span>
                            </div>
                            <p class="m-0 text-secondary small mb-2" style="line-height: 1.5;">{{ $ticket->message }}</p>
                            
                            @if($ticket->reply)
                                <div class="bg-light rounded-2 p-3 mt-3 border-start border-3 border-success">
                                    <p class="m-0 small fw-bold text-success mb-1"><i class="fas fa-reply me-1"></i> رد فريق دعم منصة شام:</p>
                                    <p class="m-0 small text-dark" style="line-height: 1.5;">{{ $ticket->reply }}</p>
                                </div>
                            @endif
                            <span class="text-muted d-block mt-2" style="font-size: 11px;">رقم التذكرة: #TK-{{ $ticket->id }} | تاريخ الإرسال: {{ $ticket->created_at->format('Y-m-d') }}</span>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-comments-alt text-muted mb-3" style="font-size: 64px; opacity: 0.5;"></i>
                            <h6 class="fw-bold text-secondary">لا توجد تذاكر دعم مفتوحة حالياً</h6>
                            <p class="text-muted small m-0">إذا كان لديك أي مشكلة أو رغبت في الاستفسار عن رصيدك، استخدم النموذج أعلاه وسنكون سعداء بمساعدتك.</p>
                        </div>
                    @endforelse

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