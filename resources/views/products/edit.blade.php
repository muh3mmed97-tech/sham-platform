@extends('layouts.app')

@section('content')
<div class="container my-5 text-start" style="font-family: 'Segoe UI', Tahoma, sans-serif; max-width: 700px;">
    
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <div class="mb-4 border-bottom pb-3">
            <h4 class="fw-black m-0" style="color: #1e3a8a; font-weight: 800;"><i class="fas fa-edit me-1"></i> تعديل بيانات المنتج</h4>
            <p class="text-muted small m-0 mt-1">تحديث الأسعار والمخزون الحالي للمنتج: {{ $product->name }}</p>
        </div>

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label small fw-bold text-dark">اسم المنتج</label>
                <input type="text" name="name" class="form-control rounded-3" value="{{ $product->name }}" required>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label small fw-bold text-dark">السعر الحالي (ل.س)</label>
                    <input type="number" name="price" class="form-control rounded-3" value="{{ $product->price }}" required>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-bold text-dark">الكمية بالمخزن</label>
                    <input type="number" name="quantity" class="form-control rounded-3" value="{{ $product->quantity }}" min="0" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-dark">تصنيف القسم</label>
                <select name="category_id" class="form-select rounded-3">
                    <option value="">اختر قسماً...</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-dark">القسم الثابت</label>
                <select name="custom_cat" class="form-select rounded-3">
                    <option value="" {{ !$product->custom_cat ? 'selected' : '' }}>قسم عام</option>
                    <option value="kids" {{ $product->custom_cat == 'kids' ? 'selected' : '' }}>قسم الأطفال</option>
                    <option value="market" {{ $product->custom_cat == 'market' ? 'selected' : '' }}>قسم الماركت</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-dark">تغيير الصورة (اتركها فارغة للاحتفاظ بالقديمة)</label>
                <input type="file" name="image" class="form-control rounded-3" accept="image/*">
                <div class="mt-2">
                    <small class="text-muted d-block mb-1">الصورة الحالية للمنتج:</small>
                    <img src="{{ asset($product->image) }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;" onerror="this.src='https://placehold.co/60px?text=SHAM'">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-dark">وصف المنتج</label>
                <textarea name="description" class="form-control rounded-3" rows="3">{{ $product->description }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success w-100 fw-bold py-2.5 rounded-3" style="border: none;">تحديث وحفظ التعديلات</button>
                <a href="{{ route('products.dashboard') }}" class="btn btn-light border w-50 fw-bold py-2.5 rounded-3">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection