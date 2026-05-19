<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجر مدى | الصفحة الرئيسية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #fcfcfc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #1a202c; }
        .main-header { background-color: #ffffff; padding: 12px 0; border-bottom: 1px solid #f2f3f5; }
        .brand-link-group { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-title-text { color: #1a202c; font-size: 26px; font-weight: 900; margin: 0; line-height: 1.1; }
        .brand-subtitle-text { color: #e67e22; font-size: 11px; font-weight: 700; margin: 2px 0 0 0; display: block; }
        
        .nav-link-custom { color: #4a5568; text-decoration: none; font-weight: 600; font-size: 15px; transition: color 0.2s; }
        .nav-link-custom:hover { color: #e67e22; }

        .category-pill { background-color: #ffffff; color: #4a5568; border: 1px solid #e2e8f0; padding: 8px 18px; border-radius: 25px; font-weight: 600; text-decoration: none; transition: all 0.2s; font-size: 14px; }
        .category-pill:hover, .category-pill.active { background-color: #e67e22; color: white; border-color: #e67e22; box-shadow: 0 4px 10px rgba(230, 126, 34, 0.2); }

        .product-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; transition: all 0.3s ease; height: 100%; display: flex; flex-direction: column; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 12px 20px rgba(0,0,0,0.05); border-color: #e67e22; }
        .product-img { width: 100%; height: 220px; object-fit: cover; background: #fafafa; }
        
        .category-badge { background-color: #fbeee6; color: #e67e22; font-size: 11px; font-weight: bold; padding: 4px 10px; border-radius: 20px; display: inline-block; margin-bottom: 8px; }
        .product-price { color: #2ecc71; font-weight: bold; font-size: 18px; }
        
        .btn-add-cart { background-color: #e67e22; color: white; border: none; border-radius: 8px; font-weight: bold; padding: 8px 15px; font-size: 13px; transition: background 0.2s; width: 100%; text-decoration: none; display: inline-block; text-align: center; }
        .btn-add-cart:hover { background-color: #d35400; color: white; }
    </style>
</head>
<body>

<header class="main-header shadow-sm mb-4">
    <div class="container d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-4">
            <a href="{{ url('/account') }}" class="nav-link-custom"><i class="fas fa-user me-1"></i> حسابي الشخصي</a>
            <a href="{{ url('/cart') }}" class="nav-link-custom position-relative">
                <i class="fas fa-shopping-basket me-1"></i> سلة المشتريات
                @if(session()->has('cart') && count(session()->get('cart')) > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">
                        {{ count(session()->get('cart')) }}
                    </span>
                @endif
            </a>
        </div>

        <a href="{{ url('/') }}" class="brand-link-group">
            <div class="text-right">
                <h1 class="brand-title-text">مدى</h1>
                <span class="brand-subtitle-text">خياراتك مالها حدود</span>
            </div>
            <img src="{{ asset('images/logo.png') }}" style="height: 48px; width: auto; object-fit: contain;" alt="مدى">
        </a>
    </div>
</header>

<div class="container my-5">
    
    @if(session()->has('success'))
        <div class="alert alert-success border-0 shadow-sm text-start mb-4" style="border-radius: 10px;">
            <i class="fas fa-check-circle me-1"></i> {{ session()->get('success') }}
        </div>
    @endif

    <div class="d-flex gap-2 justify-content-start flex-wrap mb-5">
        <a href="{{ url('/') }}" class="category-pill {{ !request('category_id') ? 'active' : '' }}">كل المنتجات</a>
        @foreach($categories as $cat)
            <a href="{{ url('/?category_id=' . $cat->id) }}" class="category-pill {{ request('category_id') == $cat->id ? 'active' : '' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

    <div class="text-start mb-4">
        <h2 class="fw-bold m-0" style="font-size: 22px;">أحدث المنتجات المعروضة</h2>
        <p class="text-muted small m-0 mt-1">تصفح واشترِ مباشرة باستخدام رصيد محفظتك الرقمية</p>
    </div>

    <div class="row g-4 text-start">
        @forelse($products as $product)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card product-card shadow-sm">
                    
                    <img src="{{ asset('uploads/products/' . basename($product->image)) }}" class="product-img" alt="{{ $product->name }}" onerror="this.src='{{ asset('images/logo.png') }}'">
                    
                    <div class="card-body d-flex flex-column p-3">
                        <div>
                            <span class="category-badge">
                                {{ \App\Models\Category::where('id', $product->category_id)->value('name') ?? 'عام' }}
                            </span>
                            
                            <h5 class="fw-bold text-dark mb-2" style="font-size: 15px; line-height: 1.4; height: 42px; overflow: hidden;">{{ $product->name }}</h5>
                        </div>
                        <div class="mt-auto">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="product-price">{{ number_format($product->price) }} <span style="font-size: 12px;">ل.س</span></span>
                                <span class="text-muted small">المتاح: {{ $product->quantity }}</span>
                            </div>
                            <a href="{{ url('/cart/add/' . $product->id) }}" class="btn-add-cart">
                                <i class="fas fa-shopping-cart me-1"></i> إضافة للسلة
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-box-open text-muted mb-3" style="font-size: 48px;"></i>
                <p class="fw-bold text-muted">لا توجد منتجات في هذا القسم حالياً.</p>
            </div>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>