@extends('layouts.app')

@section('content')
<div class="container my-5 text-start" style="font-family: 'Segoe UI', Tahoma, sans-serif; max-width: 700px;">
    
    <div class="mb-4">
        <h3 class="fw-black m-0" style="color: #1e3a8a; font-weight: 800;"><i class="fas fa-plus-circle me-2 text-primary"></i> إضافة منتج جديد بمستودع شام</h3>
        <p class="text-muted small m-0 mt-1">يرجى تعبئة حقول المادة المشتراة لرفعها حياً بصفحة العرض الرئيسية</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white" style="border: 1px solid #e2e8f0 !important;">
        
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label fw-bold text-dark small">اسم المنتج / المادة:</label>
                <input type="text" class="form-control rounded-3 @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="مثال: آيفون 16 برو ماكس" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="price" class="form-label fw-bold text-dark small">السعر (بالليرة السورية):</label>
                    <input type="number" step="0.01" class="form-control rounded-3 @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}" placeholder="مثال: 10000000" required>
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-sm-6">
                    <label for="quantity" class="form-label fw-bold text-dark small">الكمية المتوفرة بالمخزن:</label>
                    <input type="number" class="form-control rounded-3 @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ old('quantity') }}" placeholder="مثال: 15" required>
                    @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label fw-bold text-dark small">تصنيف وقسم المنتج العلوى:</label>
                <select class="form-select rounded-3 @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                    <option value="" disabled selected>اختر القسم المناسب للمادة...</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="image" class="form-label fw-bold text-dark small">صورة المنتج (يمكنك تركها فارغة للاعتماد على الصورة الافتراضية):</label>
                <input type="file" class="form-control rounded-3 @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                <small class="text-muted d-block mt-1" style="font-size: 11px;">ملاحظة: لا تكتب روابط هنا، فقط اختر ملف صورة من حاسوبك أو اتركه فارغاً تماماً.</small>
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="form-label fw-bold text-dark small">وصف مواصفات المنتج (اختياري):</label>
                <textarea class="form-control rounded-3 @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="اكتب تفاصيل وميزات المادة هنا...">{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary fw-bold px-4 py-2.5 rounded-3 shadow-sm flex-grow-1" style="background-color: #1e3a8a; border: none;">
                    <i class="fas fa-save me-1"></i> حفظ ونشر المنتج حياً بالمنصة
                </button>
                <a href="{{ route('products.dashboard') }}" class="btn btn-light border fw-bold px-4 py-2.5 rounded-3">إلغاء</a>
            </div>

        </form>
    </div>
</div>
@endsection