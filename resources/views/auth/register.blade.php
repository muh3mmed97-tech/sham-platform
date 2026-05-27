@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">

<style>
    .iti { width: 100% !important; display: block !important; }
    .iti__country-list { text-align: right; direction: rtl; background-color: #ffffff; z-index: 1050; }
    
    /* 🇸🇾 حقن علم الثورة السورية الأخضر المعتمد */
    .iti__flag.iti__sy {
        background-image: url("https://upload.wikimedia.org/wikipedia/commons/thumb/b/b1/Flag_of_Syria_%281932%E2%80%931958%2C_1961%E2%80%931963%29.svg/320px-Flag_of_Syria_%281932%E2%80%931958%2C_1961%E2%80%931963%29.svg.png") !important;
        background-position: center !important;
        background-size: cover !important;
        border: 1px solid #cbd5e1;
    }
    
    /* ستايل شريط المساعدة العلوي الرفيع المماثل لترنديول */
    .trendyol-mini-nav {
        display: flex;
        justify-content: flex-start;
        gap: 20px;
        padding: 8px 0;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 30px;
    }
    .trendyol-mini-nav a {
        color: #64748b;
        font-size: 12px;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s;
    }
    .trendyol-mini-nav a:hover {
        color: #ea580c;
    }
</style>

<div class="container my-4" style="direction: rtl; text-align: right; font-family: 'Segoe UI', Tahoma, sans-serif;">
    
    <div class="trendyol-mini-nav justify-content-center justify-content-md-start">
        <a href="#"><i class="fas fa-tag me-1 text-muted"></i> كوبوناتي</a>
        <a href="{{ route('vendor.register') }}"><i class="fas fa-store me-1 text-muted"></i> البيع على منصة شام</a>
        <a href="#"><i class="far fa-question-circle me-1 text-muted"></i> المساعدة والدعم</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 py-2.5 fw-bold text-danger" style="background-color: #fce8e6; font-size: 14px;">
            <ul class="m-0 p-0 list-unstyled">
                @foreach ($errors->all() as $error)
                    <li><i class="fas fa-exclamation-circle me-1"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mx-auto" style="max-width: 480px; border: 1px solid #e2e8f0 !important;">
        
        <div class="text-center mb-4">
            <h4 class="fw-black text-dark m-0" style="font-weight: 800; font-size: 22px;">تسجيل الدخول أو إنشاء حساب</h4>
            <p class="text-muted small m-0 mt-1">سجل الآن حياً بلمحة عين لتستمتع بأقوى العروض</p>
        </div>

        <form action="{{ route('register') }}" method="POST" id="customerRegisterForm" class="m-0">
            @csrf
            <input type="hidden" name="is_vendor" value="0">

            <div class="mb-3">
                <label class="form-label text-dark fw-bold small mb-1">الاسم الكامل</label>
                <input type="text" name="name" class="form-control rounded-3 py-2 text-dark fw-bold" placeholder="أدخل اسمك الكامل..." required>
            </div>

            <div class="mb-3">
                <label class="form-label text-dark fw-bold small mb-1">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control rounded-3 py-2 text-dark fw-bold" placeholder="example@mail.com" required>
            </div>

            <div class="mb-3 text-start" style="direction: ltr;">
                <label class="form-label text-dark fw-bold small mb-1 d-block w-100 text-end" style="direction: rtl;">معلومات الاتصال والجوال</label>
                <input type="tel" id="phone_input" class="form-control rounded-3 py-2 text-dark fw-bold w-100" placeholder="991234567" required style="text-align: left;">
                <input type="hidden" name="phone" id="full_phone_hidden">
            </div>

            <div class="mb-3">
                <label class="form-label text-dark fw-bold small mb-1">كلمة السر</label>
                <input type="password" name="password" class="form-control rounded-3 py-2 text-dark" placeholder="كلمة السر (6 خانات كحد أدنى)..." required>
            </div>

            <div class="mb-4">
                <label class="form-label text-dark fw-bold small mb-1">تأكيد كلمة السر</label>
                <input type="password" name="password_confirmation" class="form-control rounded-3 py-2 text-dark" placeholder="أعد كتابة كلمة السر..." required>
            </div>

            <button type="submit" class="btn btn-orange text-white w-100 rounded-3 fw-bold py-2.5 shadow-sm mb-3" style="background-color: #ea580c; border: none; font-size: 15px;">
                متابعة وإنشاء الحساب الحين
            </button>

            <div class="text-center mt-3 small fw-bold">
                <span class="text-muted">تمتلك حساباً بالفعل؟</span>
                <a href="{{ route('login') }}" class="text-decoration-none text-primary ms-1">تسجيل الدخول</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const phoneInput = document.querySelector("#phone_input");
        const fullPhoneHidden = document.querySelector("#full_phone_hidden");

        const iti = window.intlTelInput(phoneInput, {
            initialCountry: "sy",
            preferredCountries: ["sy", "tr", "sa", "ae", "eg"],
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
        });

        const form = document.querySelector("#customerRegisterForm");
        form.addEventListener("submit", function(e) {
            fullPhoneHidden.value = iti.getNumber();
        });
    });
</script>
@endsection