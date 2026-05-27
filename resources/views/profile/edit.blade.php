@extends('layouts.app')

@section('content')
<div class="container my-5 text-start" style="font-family: 'Segoe UI', Tahoma, sans-serif;">

    @auth
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white text-center">
                    <div class="position-relative d-inline-block mx-auto mb-3">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 80px; height: 80px; font-size: 32px; font-weight: bold; background: linear-gradient(135deg, #1e3a8a 0%, #0ea5e9 100%) !important;">
                            {{ mb_substr(Auth::user()->name, 0, 1, 'utf-8') }}
                        </div>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">{{ Auth::user()->name }}</h5>
                    <p class="text-muted small mb-3">{{ Auth::user()->email }}</p>
                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold" style="font-size: 12px;">حساب نشط بالمنصة</span>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h5 class="fw-black text-dark border-bottom pb-3 mb-4" style="font-weight: 800;"><i class="fas fa-user-cog me-2 text-primary"></i> إعدادات الملف الشخصي</h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">اسم المستخدم</label>
                        <input type="text" class="form-control rounded-3" value="{{ Auth::user()->name }}" disabled style="background-color: #f8fafc;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">البريد الإلكتروني</label>
                        <input type="email" class="form-control rounded-3" value="{{ Auth::user()->email }}" disabled style="background-color: #f8fafc;">
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 fw-bold py-2.5 rounded-3">
                            <i class="fas fa-sign-out-alt me-1"></i> تسجيل الخروج من الحساب
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="row justify-content-center py-5">
            <div class="col-md-6 text-center">
                <div class="card border-0 shadow-sm rounded-4 p-5 bg-white">
                    <div class="mb-4">
                        <i class="fas fa-user-circle text-muted" style="font-size: 70px; opacity: 0.3;"></i>
                    </div>
                    <h4 class="fw-black text-dark mb-2" style="font-weight: 800;">مرحباً بك في منصة شام!</h4>
                    <p class="text-muted small mb-4 px-3">لتتمكن من استعراض ملفك الشخصي، إدارة طلباتك، ومتابعة محفظتك الرقمية؛ يرجى تسجيل الدخول أولاً.</p>
                    
                    <div class="d-grid gap-3 px-4">
                        <a href="{{ route('login') }}" class="btn btn-primary fw-bold py-2.5 rounded-3 shadow-sm" style="background-color: #1e3a8a; border: none;">
                            <i class="fas fa-sign-in-alt me-1"></i> تسجيل الدخول الحين
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline-secondary fw-bold py-2.5 rounded-3">
                                <i class="fas fa-user-plus me-1"></i> إنشاء حساب جديد
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endauth

</div>
@endsection