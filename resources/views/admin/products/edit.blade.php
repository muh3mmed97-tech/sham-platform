<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | تعديل المنتج</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* الهيدر العلوي الموحد لمتجر مدى */
        .top-navbar { background-color: #ffffff; padding: 15px 0; border-bottom: 1px solid #f0f0f0; mb: 4px; }
        .brand-box { display: flex; flex-direction: column; align-items: flex-start; justify-content: center; text-decoration: none; }
        .brand-text-main { color: #000000; font-size: 28px; font-weight: 800; margin: 0; padding: 0; line-height: 1; text-align: right; }
        .brand-text-sub { color: #e67e22; font-size: 12px; font-weight: 600; margin: 5px 0 0 0; padding: 0; text-align: right; display: block; }
        
        .admin-card { background: #ffffff; border-radius: 15px; border: 1px solid #eaeaea; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .btn-mada { background-color: #e67e22; color: #fff; font-weight: bold; }
        .btn-mada:hover { background-color: #d35400; color: #fff; }
    </style>
</head>
<body>

<header class="top-navbar mb-4">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ url('/') }}" class="brand-box" title="العودة للموقع الرئيسي">
            <h1 class="brand-text-main">مدى</h1>
            <span class="brand-text-sub">خياراتك مالها حدود</span>
        </a>
        
        <div>
            <a href="{{ url('/') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                <i class="fas fa-home me-1"></i> عرض المتجر الرئيسي
            </a>
        </div>
    </div>
</header>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold m-0 text-dark">تعديل بيانات المنتج</h3>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">رجوع للقائمة المفصلة ←</a>
            </div>

            <div class="card admin-card p-4">
                <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3 text-start">
                        <label for="name" class="form-label fw-bold">اسم المنتج</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" value="{{ $product->name }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3 text-start">
                        <label for="category_id" class="form-label fw-bold">قسم المنتج</label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3 text-start">
                            <label for="price" class="form-label fw-bold">السعر (ل.س)</label>
                            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" id="price" value="{{ intval($product->price) }}" required>
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3 text-start">
                            <label for="quantity" class="form-label fw-bold">الكمية في المخزون</label>
                            <input type="number" name="quantity" id="quantity" class="form-control fw-bold @error('quantity') is-invalid @enderror" value="{{ $product->quantity }}" min="0" required>
                            @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label fw-bold d-block">الصورة الحالية</label>
                        @if($product->image_path)
                            <img src="{{ $product->image_path }}" class="img-thumbnail mb-2" style="max-height: 100px;" alt="">
                        @endif
                        
                        <label for="image" class="form-label fw-bold d-block">تغيير الصورة (اختياري)</label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" id="image" accept="image/*">
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4 text-start">
                        <label for="description" class="form-label fw-bold">وصف المنتج</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="description" rows="4">{{ $product->description }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-mada py-2.5">تحديث بيانات المنتج وحفظها</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>