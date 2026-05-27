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

    <div class="d-flex align-items-center gap-2 mb-4 pb-2 border-bottom">
        <a href="{{ route('products.dashboard') }}" class="btn btn-sm btn-light border rounded-3 px-3 py-2 text-secondary fw-bold"><i class="fas fa-arrow-right"></i> العودة للوحة</a>
        <div>
            <h4 class="fw-black text-dark m-0" style="font-weight: 800;">إضافة منتج جديد للمستودع</h4>
            <p class="text-muted small m-0 mt-1">تعبئة بيانات الصنف بدقة ليعرض حياً في طراز ترنديول الرئيسي بالمنصة</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 border p-4 p-md-5 bg-white mx-auto" style="max-width: 750px;">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="m-0">
            @csrf

            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label text-dark fw-bold small mb-1.5">اسم المنتج / البضاعة رسميًا</label>
                    <input type="text" name="name" class="form-control rounded-3 py-2.5 text-dark fw-bold" placeholder="مثال: ايفون 16 برو ماكس سعة 256 جيجا..." required value="{{ old('name') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label text-dark fw-bold small mb-1.5">تصنيف القسم المخصص للمادة</label>
                    <select name="category_id" class="form-select rounded-3 py-2.5 text-dark fw-bold" required>
                        <option value="" disabled selected>-- اختر القسم التابع للبضاعة --</option>
                        @php $allCategories = \App\Models\Category::all(); @endphp
                        @foreach($allCategories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-dark fw-bold small mb-1.5">الكمية المتوفرة حالياً بالمستودع</label>
                    <input type="number" name="quantity" class="form-control rounded-3 py-2.5 text-dark fw-bold" placeholder="مثال: 50" required min="1" value="{{ old('quantity', 1) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label text-dark fw-bold small mb-1.5">سعر البيع للمستهلك الفردي (ل.س)</label>
                    <input type="number" name="price" class="form-control rounded-3 py-2.5 text-dark fw-bold" placeholder="مثال: 150000" required min="100" value="{{ old('price') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label text-dark fw-bold small mb-1.5">صورة المنتج الفنية والواضحة</label>
                    <input type="file" name="image" class="form-control rounded-3 py-2 text-dark" accept="image/*">
                </div>

                <div class="col-12">
                    <label class="form-label text-dark fw-bold small mb-1.5">الوصف والخصائص التسويقية الفاخرة للمنتج</label>
                    <textarea name="description" class="form-control rounded-3 py-2 text-dark" rows="4" placeholder="اكتب ميزات المنتج، الضمان، الملحقات، وكل التفاصيل التي تهم الزبون ليشتري فوراً..." required>{{ old('description') }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-orange text-white w-100 rounded-3 fw-bold py-2.5 shadow-sm mt-4" style="background-color: #ea580c; border: none; font-size: 15px;">
                <i class="fas fa-cloud-upload-alt me-1"></i> نشر المنتج حياً بالموقع الآن
            </button>
        </form>
    </div>

</div>
@endsection