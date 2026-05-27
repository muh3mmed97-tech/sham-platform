@extends('layouts.app')

@section('content')
<div class="container my-5" style="direction: rtl; text-align: right; font-family: 'Segoe UI', Tahoma, sans-serif;">
    
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 py-2.5 fw-bold text-danger" style="background-color: #fce8e6; font-size: 14px;">
            <ul class="m-0 p-0 list-unstyled">
                @foreach ($errors->all() as $error)
                    <li><i class="fas fa-exclamation-circle me-1"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 border p-4 p-md-5 bg-white mx-auto" style="max-width: 600px; border: 1px solid #cbd5e1 !important;">
        
        <div class="text-center mb-4">
            <div class="d-inline-block p-3 rounded-circle mb-2" style="background-color: #ffedd5; color: #ea580c;">
                <i class="fas fa-store-alt fs-2"></i>
            </div>
            <h4 class="fw-black text-dark m-0" style="font-weight: 900; font-size: 24px;">بوابة الشركاء | انضم كتاجر رسمي</h4>
            <p class="text-muted small m-0 mt-1">ابدأ ببيع منتجاتك وضخها بمستودعات منصة شام لزيادة مبيعاتك</p>
        </div>

        <form action="{{ route('vendor.register.store') }}" method="POST" class="m-0">
            @csrf
            
            <input type="hidden" name="is_vendor" value="1">

            <h5 class="fw-bold text-primary mb-3 pb-1 border-bottom" style="font-size: 14px;"><i class="fas fa-user-tie me-1"></i> البيانات الشخصية للمدير:</h5>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label text-dark fw-bold small mb-1">الاسم الكامل لصاحب المتجر</label>
                    <input type="text" name="name" class="form-control rounded-3 py-2 text-dark fw-bold" placeholder="الاسم الثلاثي..." value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-dark fw-bold small mb-1">البريد الإلكتروني للعمل</label>
                    <input type="email" name="email" class="form-control rounded-3 py-2 text-dark fw-bold" placeholder="vendor@mail.com" value="{{ old('email') }}" required>
                </div>
            </div>

            <h5 class="fw-bold text-orange mb-3 pb-1 border-bottom" style="font-size: 14px; color: #ea580c;"><i class="fas fa-briefcase me-1"></i> تفاصيل المنشأة والمستودع المعتمد:</h5>

            <div class="row g-3 mb-4">
                <div class="col-12">
                    <label class="form-label text-dark fw-bold small mb-1">اسم الشركة / المتجر التجاري المعتمد</label>
                    <input type="text" name="store_name" class="form-control rounded-3 py-2 text-dark fw-bold" placeholder="مثال: مستودع الشام لقطع الغيار والتجارة..." value="{{ old('store_name') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-dark fw-bold small mb-1">رقم هاتف التواصل التجاري (واتساب)</label>
                    <input type="text" name="vendor_phone" class="form-control rounded-3 py-2 text-dark font-monospace text-end" placeholder="+963 9xx xxx xxx" style="direction: ltr;" value="{{ old('vendor_phone') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-dark fw-bold small mb-1">نوع البضائع والنشاط الرئيسي</label>
                    <select name="store_type" class="form-select rounded-3 py-2 text-dark fw-bold" required>
                        <option value="" disabled selected>-- اختر التصنيف الرئيسي --</option>
                        <option value="electronics">إلكترونيات وهواتف ذكية 📱</option>
                        <option value="fashion">ألبسة وموضة 👕</option>
                        <option value="supermarket">مواد غذائية وماركت 🛒</option>
                        <option value="machinery">معدات صناعية وميكانيك ⚙️</option>
                    </select>
                </div>
            </div>

            <h5 class="fw-bold text-secondary mb-3 pb-1 border-bottom" style="font-size: 14px;"><i class="fas fa-lock me-1"></i> حماية لوحة التحكم:</h5>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label text-dark fw-bold small mb-1">كلمة السر</label>
                    <input type="password" name="password" class="form-control rounded-3 py-2" placeholder="أدخل كلمة سر معقدة..." required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-dark fw-bold small mb-1">تأكيد كلمة السر</label>
                    <input type="password" name="password_confirmation" class="form-control rounded-3 py-2" placeholder="تأكيد كلمة السر..." required>
                </div>
            </div>

            <button type="submit" class="btn btn-dark text-white w-100 rounded-3 fw-bold py-2.5 shadow-sm mb-3" style="background-color: #1e293b; border: none; font-size: 15px;">
                <i class="fas fa-check-circle text-success me-1"></i> تقديم طلب الانضمام وتنشيط لوحتي كتاجر
            </button>
        </form>
    </div>
</div>
@endsection