<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | إضافة منتج جديد</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .admin-card { background: #ffffff; border-radius: 15px; border: 1px solid #eaeaea; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .btn-mada { background-color: #e67e22; color: #fff; font-weight: bold; }
        .btn-mada:hover { background-color: #d35400; color: #fff; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold m-0">إضافة منتج جديد لمتجر مدى</h2>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">رجوع للقائمة ←</a>
            </div>

            <div class="card admin-card p-4">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3 text-start">
                        <label for="name" class="form-label fw-bold">اسم المنتج</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" required placeholder="مثال: طقم كنب ملكي فاخر">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3 text-start">
                        <label for="category_id" class="form-label fw-bold">قسم المنتج</label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="" selected disabled>اختر القسم المناسب للمنتج...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3 text-start">
                            <label for="price" class="form-label fw-bold">السعر (ل.س)</label>
                            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" id="price" required placeholder="مثال: 12500000">
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3 text-start">
                            <label for="quantity" class="form-label fw-bold">الكمية المتوفرة (المخزون)</label>
                            <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" id="quantity" value="1" min="0" placeholder="مثال: 10">
                            @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3 text-start">
                        <label for="image" class="form-label fw-bold">صورة المنتج (رفع مباشر من جهازك)</label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" id="image" required accept="image/*">
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4 text-start">
                        <label for="description" class="form-label fw-bold">وصف قصير ومميز للمنتج</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="description" rows="4" placeholder="خشب زان طبيعي، قماش مخمل ممتاز، صناعة يدوية فاخرة..."></textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-mada py-2.5">حفظ المنتج ونشره فوراً في المتجر</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>