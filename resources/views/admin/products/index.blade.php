<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | إدارة منتجات مدى</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* الهيدر الموحد للوحة التحكم ليتناسب مع هوية مدى */
        .admin-navbar { background-color: #ffffff; padding: 15px 0; border-bottom: 1px solid #e2e8f0; }
        .brand-text-main { color: #000000; font-size: 28px; font-weight: 800; margin: 0; text-decoration: none; line-height: 1; }
        .brand-text-sub { color: #e67e22; font-size: 11px; font-weight: 600; margin-top: 4px; display: block; }
        
        .admin-card { background: #ffffff; border-radius: 15px; border: 1px solid #eaeaea; box-shadow: 0 4px 12px rgba(0,0,0,0.02); }
        .table-mada { vertical-align: middle; }
        .table-mada th { background-color: #f1f5f9; color: #334155; font-weight: 700; border-bottom: 2px solid #cbd5e1; }
        .btn-mada { background-color: #e67e22; color: #fff; font-weight: bold; }
        .btn-mada:hover { background-color: #d35400; color: #fff; }
        .product-img-preview { width: 50px; height: 50px; object-fit: contain; border-radius: 8px; background: #fff; }
    </style>
</head>
<body>

<nav class="admin-navbar shadow-sm mb-4">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ url('/') }}" class="text-decoration-none" title="العودة للموقع الرئيسي">
            <h1 class="brand-text-main">مدى</h1>
            <span class="brand-text-sub">لوحة التحكم بإدارة المنتجات</span>
        </a>
        <div>
            <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fas fa-eye me-1"></i> عرض المتجر الرئيسي
            </a>
        </div>
    </div>
</nav>

<div class="container py-2">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0 text-dark">قائمة المعروضات الحالية</h3>
        <a href="{{ route('admin.products.create') }}" class="btn btn-mada px-4 py-2 rounded-pill shadow-sm">
            <i class="fas fa-plus-circle me-1"></i> إضافة منتج جديد للمتجر
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card admin-card p-3">
        <div class="table-responsive">
            <table class="table table-striped table-hover table-mada text-center m-0">
                <thead>
                    <tr>
                        <th>المعرف</th>
                        <th>الصورة</th>
                        <th>اسم المنتج</th>
                        <th>السعر (ل.س)</th>
                        <th>المخزون المتوفر</th>
                        <th>الإجراءات والتحكم</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="fw-bold text-secondary">#{{ $product->id }}</td>
                            <td>
                                <img src="{{ $product->image_path ?? 'https://via.placeholder.com/50' }}" class="img-thumbnail product-img-preview" alt="">
                            </td>
                            <td class="fw-bold text-dark text-start" style="max-width: 250px; overflow: hidden; text-truncate: true;">
                                {{ $product->name }}
                            </td>
                            <td class="text-danger fw-bold" dir="ltr">
                                {{ number_format($product->price) }}
                            </td>
                            <td class="fw-bold text-dark">
                                <span class="badge {{ $product->quantity > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-2.5 py-1.5">
                                    {{ $product->quantity }} قطعة
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-warning px-3">
                                        <i class="fas fa-edit me-1"></i> تعديل
                                    </a>
                                    
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج نهائياً من متجر مدى؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-3">
                                            <i class="fas fa-trash-alt me-1"></i> حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-box-open fa-4x mb-3 text-secondary"></i>
                                <h5 class="fw-bold">لا يوجد منتجات مضافة في لوحة التحكم حالياً</h5>
                                <p class="small">ابدأ بملء المتجر بالضغط على زر "إضافة منتج جديد" في الأعلى.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>