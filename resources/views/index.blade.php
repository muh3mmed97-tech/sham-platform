<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجر مدى | خياراتك مالها حدود</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #fcfcfc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; overflow-x: hidden; }
        
        /* الهيدر العلوي الأصلي الخاص بك */
        .main-header { background-color: #ffffff; padding: 12px 0; border-bottom: 1px solid #f2f3f5; }
        .brand-link-group { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-title-text { color: #1a202c; font-size: 26px; font-weight: 900; margin: 0; line-height: 1.1; }
        .brand-subtitle-text { color: #e67e22; font-size: 11px; font-weight: 700; margin: 2px 0 0 0; display: block; }
        
        /* شريط البحث المركزي */
        .search-wrapper { position: relative; max-width: 460px; width: 100%; }
        .search-bar-control { width: 100%; padding: 10px 42px 10px 20px; border: 1px solid #e2e8f0; border-radius: 8px; background-color: #f7fafc; font-size: 13px; }
        .search-input-icon { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #718096; }
        
        /* أزرار التحكم الجانبية - تم تعديل الألوان هنا من الأزرق إلى الرمادي والبرتقالي المعتمد لمدى */
        .action-nav-item { display: flex; flex-direction: column; align-items: center; color: #4a5568; text-decoration: none; font-size: 12px; font-weight: 700; position: relative; transition: color 0.2s; }
        .action-nav-item:hover { color: #e67e22; }
        .action-nav-icon { font-size: 20px; color: #4a5568; margin-bottom: 3px; transition: color 0.2s; }
        .action-nav-item:hover .action-nav-icon { color: #e67e22; }
        
        /* مؤشر عدد عناصر السلة بالبرتقالي */
        .cart-badge-indicator { position: absolute; top: -6px; right: -8px; background-color: #e67e22; color: white; font-size: 10px; font-weight: bold; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #ffffff; }

        /* شريط الأقسام الأفقي */
        .categories-navigation-bar { background-color: #ffffff; border-bottom: 1px solid #edf2f7; }
        .cat-nav-btn { color: #4a5568; font-size: 14px; font-weight: 700; text-decoration: none; padding: 12px 16px; cursor: pointer; border-bottom: 3px solid transparent; display: inline-block; }
        .cat-nav-btn.active, .cat-nav-btn:hover { color: #e67e22; border-bottom-color: #e67e22; }

        /* شبكة المنتجات العريضة المفتوحة كاملاً */
        .gallery-main-title { font-size: 24px; font-weight: 900; color: #1a202c; position: relative; padding-right: 15px; margin-bottom: 35px; }
        .gallery-main-title::before { content: ''; position: absolute; right: 0; top: 4px; height: 24px; width: 5px; background-color: #e67e22; border-radius: 4px; }
        .store-product-card { background: #ffffff; border-radius: 20px; border: 1px solid #f0f1f4; transition: all 0.3s; overflow: hidden; position: relative; }
        .store-product-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.04); }
        
        .badge-stock-qty { position: absolute; top: 15px; right: 15px; background-color: #e6f7ed; color: #2e7d32; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 6px; z-index: 2; }
        .badge-stock-empty { position: absolute; top: 15px; right: 15px; background-color: #ffebee; color: #c62828; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 6px; z-index: 2; }
        
        .img-card-frame { height: 240px; display: flex; align-items: center; justify-content: center; background: #ffffff; padding: 20px; overflow: hidden; }
        .img-card-src { max-height: 100%; max-width: 100%; object-fit: contain; }
        
        .price-text-syria { font-size: 18px; font-weight: 800; color: #e67e22; }
        .currency-label { font-size: 12px; color: #e67e22; font-weight: bold; }
        .orange-circle-btn { background-color: #e67e22; color: white; border-radius: 50%; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border: none; transition: all 0.2s; }
        .orange-circle-btn:hover { background-color: #d35400; }

        .custom-footer-spacing { padding-bottom: 120px; margin-top: 20px; }
    </style>
</head>
<body>

<header class="main-header shadow-sm">
    <div class="container d-flex align-items-center justify-content-between gap-3">
        
        <div class="d-flex align-items-center gap-4">
            <a href="#" class="action-nav-item">
                <i class="fas fa-shopping-basket action-nav-icon"></i>
                <span>سلتي</span>
                <span class="cart-badge-indicator">0</span>
            </a>
            <a href="{{ route('account') }}" class="action-nav-item">
                <i class="fas fa-user action-nav-icon"></i>
                <span>حسابي</span>
            </a>
        </div>

        <div class="search-wrapper d-none d-md-block">
            <i class="fas fa-search search-input-icon"></i>
            <input type="text" class="search-bar-control" placeholder="ابحث عن منتجات، ماركات أو تجار...">
        </div>

        <a href="{{ url('/') }}" class="brand-link-group">
            <div class="text-right">
                <h1 class="brand-title-text">مدى</h1>
                <span class="brand-subtitle-text">خياراتك مالها حدود</span>
            </div>
            <img src="{{ asset('images/logo.png') }}" style="height: 55px; width: auto; object-fit: contain;" alt="مدى">
        </a>

    </div>
</header>

<nav class="categories-navigation-bar sticky-top shadow-sm">
    <div class="container">
        <div class="d-flex gap-2 overflow-x-auto justify-content-start py-1" style="white-space: nowrap; scrollbar-width: none;">
            <div class="cat-nav-btn active" onclick="filterGalleryCategory('all')">مشاهدة الكل</div>
            @if(isset($categories) && $categories->count() > 0)
                @foreach($categories as $category)
                    <div class="cat-nav-btn" onclick="filterGalleryCategory('cat-{{ $category->id }}')">{{ $category->name }}</div>
                @endforeach
            @endif
            <div class="cat-nav-btn text-danger fw-bold"><i class="fas fa-fire me-1"></i> عروض خاصة</div>
        </div>
    </div>
</nav>

<div class="container my-5 custom-footer-spacing">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="gallery-main-title m-0">أحدث المعروضات من تجارنا</h2>
    </div>
    
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4" id="products-grid">
        @forelse($products as $product)
            <div class="col product-view-node cat-{{ $product->category_id ?? 0 }}">
                <div class="card h-100 store-product-card p-2">
                    
                    @if(($product->quantity ?? 0) > 0)
                        <span class="badge-stock-qty">{{ $product->quantity }} قطع</span>
                    @else
                        <span class="badge-stock-empty">منتهي</span>
                    @endif
                    
                    <div class="img-card-frame">
                        <img src="{{ $product->image_path ?? 'https://via.placeholder.com/250' }}" class="img-card-src" alt="{{ $product->name }}">
                    </div>
                    
                    <div class="card-body p-3 text-end d-flex flex-column justify-content-between">
                        <div>
                            <span class="text-success small d-block mb-1 fw-bold" style="font-size: 11px;">
                                {{ isset($categories) && $product->category_id ? ($categories->firstWhere('id', $product->category_id)->name ?? 'عام') : 'عام' }}
                            </span>
                            <h6 class="fw-bold text-dark text-truncate mb-2" title="{{ $product->name }}">{{ $product->name }}</h6>
                            <p class="text-muted small text-truncate mb-3" style="font-size: 12px; height: 18px; overflow: hidden;">{{ $product->description ?? 'لا يوجد وصف متوفر.' }}</p>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top border-light">
                            <div class="d-flex flex-column">
                                <span class="price-text-syria" dir="ltr">
                                    {{ number_format($product->price) }} <small class="currency-label">ل.س</small>
                                </span>
                            </div>
                            <button class="orange-circle-btn" title="إضافة إلى السلة">
                                <i class="fas fa-shopping-basket" style="font-size: 14px;"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted w-100">
                <i class="fas fa-store-slash fa-4x mb-3 text-secondary"></i>
                <h5 class="fw-bold">المتجر فارغ حالياً</h5>
            </div>
        @endforelse
    </div>
</div>

<script>
    function filterGalleryCategory(className) {
        document.querySelectorAll('.cat-nav-btn').forEach(item => { item.classList.remove('active'); });
        if (event && event.target) { event.target.classList.add('active'); }
        var items = document.querySelectorAll('.product-view-node');
        items.forEach(item => {
            if (className === 'all') { item.style.display = 'block'; } 
            else { item.style.display = item.classList.contains(className) ? 'block' : 'none'; }
        });
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>