<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجر مدى | حسابي الشخصي</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #fcfcfc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #1a202c; }
        .main-header { background-color: #ffffff; padding: 12px 0; border-bottom: 1px solid #f2f3f5; }
        .brand-link-group { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-title-text { color: #1a202c; font-size: 26px; font-weight: 900; margin: 0; line-height: 1.1; }
        .brand-subtitle-text { color: #e67e22; font-size: 11px; font-weight: 700; margin: 2px 0 0 0; display: block; }
        .nav-link-custom { color: #4a5568; text-decoration: none; font-weight: 600; font-size: 15px; transition: color 0.2s; }
        .nav-link-custom:hover { color: #e67e22; }
        
        .profile-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 30px; }
        .balance-box { background-color: #fbeee6; border: 1px solid #fadbd8; border-radius: 10px; padding: 15px; color: #d35400; font-size: 18px; font-weight: bold; }
    </style>
</head>
<body>

<header class="main-header shadow-sm mb-5">
    <div class="container d-flex align-items-center justify-content-between">
        <div>
            <a href="{{ url('/') }}" class="nav-link-custom me-4"><i class="fas fa-home me-1"></i> الرئيسية للمتجر</a>
            <a href="{{ url('/my-orders') }}" class="nav-link-custom me-4"><i class="fas fa-history me-1"></i> سجل طلباتي</a>
            <a href="{{ url('/logout') }}" class="nav-link-custom text-danger"><i class="fas fa-sign-out-alt me-1"></i> خروج</a>
        </div>
        <a href="{{ url('/') }}" class="brand-link-group">
            <div class="text-right">
                <h1 class="brand-title-text">مدى</h1>
                <span class="brand-subtitle-text">خياراتك مالها حدود</span>
            </div>
            <img src="{{ asset('images/logo.png') }}" style="height: 48px; width: auto;" alt="مدى">
        </a>
    </div>
</header>

<div class="container my-5 text-start">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="profile-card shadow-sm">
                <div class="text-center mb-4">
                    <i class="fas fa-user-circle text-secondary" style="font-size: 64px;"></i>
                    <h3 class="fw-bold mt-2 mb-1">{{ auth()->user()->name }}</h3>
                    <p class="text-muted small">{{ auth()->user()->email }}</p>
                </div>

                @if(session()->has('success'))
                    <div class="alert alert-success border-0 text-start shadow-sm mb-4" style="border-radius: 8px;">
                        <i class="fas fa-check-circle me-1"></i> {{ session()->get('success') }}
                    </div>
                @endif

                @if(session()->has('error'))
                    <div class="alert alert-danger border-0 text-start shadow-sm mb-4" style="border-radius: 8px;">
                        <i class="fas fa-exclamation-circle me-1"></i> {{ session()->get('error') }}
                    </div>
                @endif

                <div class="balance-box mb-4 text-center">
                    <i class="fas fa-wallet me-2"></i> رصيد الحساب الحالي: 
                    <span class="text-success ms-1">{{ number_format(auth()->user()->balance) }} ل.س</span>
                </div>

                <div class="card p-3 bg-light border-0" style="border-radius: 10px;">
                    <h5 class="fw-bold mb-3" style="font-size: 14px; color: #4a5568;"><i class="fas fa-plus-circle me-1 text-warning"></i> شحن رصيد المحفظة الرقمية</h5>
                    <form action="{{ url('/account/deposit') }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="number" name="amount" class="form-control" placeholder="أدخل مبلغ الشحن، مثال: 50000" min="1" required style="border-radius: 0 8px 8px 0;">
                            <button type="submit" class="btn btn-warning fw-bold text-dark" style="border-radius: 8px 0 0 8px;">
                                <i class="fas fa-bolt me-1"></i> شحن الحساب
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>