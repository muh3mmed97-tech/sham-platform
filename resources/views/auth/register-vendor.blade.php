@extends('layouts.app')

@section('content')
<div class="container my-5 text-start">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 p-4 bg-white">
                <div class="text-center mb-4 border-bottom pb-3">
                    <i class="fas fa-user-tie text-primary mb-2" style="font-size: 48px;"></i>
                    <h3 class="fw-black m-0" style="color: #1e3a8a; font-weight: 800;">الانضمام كـ تاجر معتمد</h3>
                    <p class="text-muted small m-0 mt-1">أنشئ حسابك التجاري الآن وابدأ برفع ومنتجة معروضاتك في منصة شام</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger border-0 small shadow-sm mb-4">
                        <ul class="m-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.vendor.store') }}" method="POST" class="m-0">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">الاسم الكامل للتاجر</label>
                        <input type="text" name="name" class="form-control p-2.5 rounded-3" placeholder="مثال: محمد أبو شام" required value="{{ old('name') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">اسم المتجر أو العلامة التجارية</label>
                        <input type="text" name="store_name" class="form-control p-2.5 rounded-3" placeholder="مثال: متجر شام الرقمي" required value="{{ old('store_name') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">رقم السجل التجاري أو الرقم الوطني للهوية</label>
                        <input type="text" name="commercial_register" class="form-control p-2.5 rounded-3" placeholder="أدخل الرقم لتوثيق الحساب" required value="{{ old('commercial_register') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">رقم هاتف المتجر للتواصل الحقيقي</label>
                        <input type="text" name="phone_number" class="form-control p-2.5 rounded-3" placeholder="+963..." required value="{{ old('phone_number') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">البريد الإلكتروني للتاجر</label>
                        <input type="email" name="email" class="form-control p-2.5 rounded-3" placeholder="vendor@example.com" required value="{{ old('email') }}">
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="form-label fw-bold text-dark small">كلمة المرور</label>
                            <input type="password" name="password" class="form-control p-2.5 rounded-3" placeholder="********" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold text-dark small">تأكيد كلمة المرور</label>
                            <input type="password" name="password_confirmation" class="form-control p-2.5 rounded-3" placeholder="********" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2.5 rounded-3 shadow-sm mb-3" style="background-color: #1e3a8a; border: none;">
                        <i class="fas fa-check-circle me-1"></i> تسجيل الحساب التجاري وتفعيل لوحة التحكم
                    </button>

                    <div class="text-center small">
                        <span class="text-muted">لديك حساب تجاري بالفعل؟</span>
                        <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none ms-1">تسجيل الدخول الحين</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection