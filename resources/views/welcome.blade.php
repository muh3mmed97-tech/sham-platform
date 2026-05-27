@extends('layouts.app')

@section('content')
<div class="w-100 min-vh-100 text-start" style="background-color: #f4f5f7; font-family: 'Segoe UI', Tahoma, sans-serif; direction: rtl;">

    <div class="bg-white shadow-sm border-bottom sticky-top py-2" style="top: 0; z-index: 1020;">
        <div class="container">
            <div class="d-flex align-items-center justify-content-center flex-wrap gap-3 font-sans">
                <a href="{{ route('products.index') }}" class="text-decoration-none fw-bold small px-2 py-1 transition-all {{ !request()->has('category_id') ? 'text-danger border-bottom border-danger border-2' : 'text-secondary hover-text-dark' }}">
                    كل المعروضات
                </a>
                @if(isset($categories) && $categories->count() > 0)
                    @foreach($categories as $category)
                        <a href="{{ route('products.index', ['category_id' => $category->id]) }}" class="text-decoration-none fw-bold small px-2 py-1 transition-all {{ request('category_id') == $category->id ? 'text-danger border-bottom border-danger border-2' : 'text-secondary hover-text-dark' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="position-relative text-white rounded-4 shadow-sm overflow-hidden d-flex align-items-center p-5" style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); min-height: 200px;">
                    <div class="z-1">
                        <span class="badge bg-white text-danger fw-bold mb-2">عروض حصرية لفترة محدودة 🛍️</span>
                        <h3 class="fw-black mb-2" style="font-weight: 800;">كل ما تحتاج، تحت سقف واحد!</h3>
                        <p class="m-0 text-white-50 small max-w-md">تسوق الآن أحدث المنتجات العالمية والمحلية من مستودعاتنا الحية في منصة شام الرقمية بأمان وضمان تام.</p>
                    </div>
                    <i class="fas fa-shopping-bag position-absolute end-0 bottom-0 text-white opacity-10 m-4" style="font-size: 130px;"></i>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block">
                <div class="position-relative text-white rounded-4 shadow-sm overflow-hidden d-flex align-items-center p-4 h-100" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); min-height: 200px;">
                    <div class="z-1">
                        <span class="badge bg-warning text-dark fw-bold mb-2">محفظة شام الرقمية 💳</span>
                        <h6 class="fw-bold mb-1">رصيدك آمن ومحمي مية بالمية</h6>
                        <p class="small text-white-50 m-0" style="font-size: 11px;">استمتع بالدفع الفوري والمباشر بضغطة زر واحدة من رصيد حسابك.</p>
                    </div>
                    <i class="fas fa-wallet position-absolute end-0 bottom-0 text-white opacity-10 m-3" style="font-size: 90px;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5" id="products-section">
        <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div>
                <h4 class="fw-black text-dark m-0" style="font-weight: 800;">شاهدته مؤخراً / المعروضات الحالية</h4>
                <p class="text-muted small m-0 mt-1"><i class="fas fa-check-circle text-success me-1"></i> منتجات أصلية ومضمونة الجودة من أفضل التجار والمستودعات</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 py-2.5 fw-bold text-success d-flex align-items-center gap-2" style="background-color: #e6f4ea; font-size: 13px;">
                <i class="fas fa-check-circle fs-5"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(isset($products) && $products->count() > 0)
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-3">
                @foreach($products as $product)
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden bg-white position-relative hover-shadow border-card">
                            
                            <div class="bg-light d-flex align-items-center justify-content-center overflow-hidden position-relative" style="height: 200px;">
                                <img src="{{ asset($product->image) }}" class="w-100 h-100 object-fit-cover transition-transform img-hover" onerror="this.src='https://placehold.co/300x300/f1f5f9/1e3a8a?text=SHAM'">
                                
                                @if($product->category)
                                    <span class="position-absolute badge bg-dark text-white rounded-1 shadow-sm px-2 py-1" style="top: 10px; right: 10px; z-index: 10; font-size: 10px;">
                                        {{ $product->category->name }}
                                    </span>
                                @endif

                                <div class="position-absolute" style="top: 10px; left: 10px; z-index: 90;">
                                    @auth
                                        <form action="{{ route('favorites.toggle', $product->id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn btn-light btn-sm rounded-circle shadow-sm d-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px; border: 1px solid #e2e8f0; background-color: rgba(255, 255, 255, 0.95);">
                                                @if(\App\Models\Favorite::where('user_id', auth()->id())->where('product_id', $product->id)->exists())
                                                    <i class="fas fa-heart text-danger fs-6"></i>
                                                @else
                                                    <i class="far fa-heart text-secondary fs-6"></i>
                                                @endif
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-light btn-sm rounded-circle shadow-sm d-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px; border: 1px solid #e2e8f0; background-color: rgba(255, 255, 255, 0.95); text-decoration: none;">
                                            <i class="far fa-heart text-secondary fs-6"></i>
                                        </a>
                                    @endauth
                                </div>
                            </div>

                            <div class="card-body d-flex flex-column p-3">
                                <h6 class="card-title fw-bold text-dark text-truncate mb-1" style="font-size: 14px;">{{ $product->name }}</h6>
                                <p class="text-muted small text-clamp mb-2 flex-grow-1" style="font-size: 12px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 34px;">
                                    {{ $product->description ?? 'لا يوجد وصف تفصيلي متوفر حالياً لهذا المنتج بالمنصة.' }}
                                </p>
                                
                                <div class="mt-auto pt-2 border-top">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="fw-black text-orange fs-5" style="color: #ea580c; font-weight: 800;">{{ number_format($product->price) }} <small style="font-size: 10px;">ل.س</small></span>
                                        </div>
                                        
                                        @auth
                                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="m-0">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-orange rounded-2 px-3 py-1.5 fw-bold text-white shadow-sm" style="background-color: #ea580c; border: none; font-size: 12px;">
                                                    <i class="fas fa-shopping-cart me-1"></i> السلة
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('login') }}" class="btn btn-sm btn-orange rounded-2 px-3 py-1.5 fw-bold text-white shadow-sm" style="background-color: #ea580c; text-decoration: none; font-size: 12px;">
                                                <i class="fas fa-shopping-cart me-1"></i> السلة
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card border-0 shadow-sm rounded-4 text-center p-5 bg-white">
                <div class="card-body py-5">
                    <i class="fas fa-box-open text-muted opacity-25 mb-3 d-block" style="font-size: 50px;"></i>
                    <h5 class="fw-bold text-dark">لا توجد منتجات معروضة حالياً في هذا القسم!</h5>
                    <p class="text-muted small">تصفح باقي الأقسام المتاحة بالشريط العلوي لتجد بضاعتك الفخمة.</p>
                </div>
            </div>
        @endif
    </div>

    <footer class="bg-white border-top mt-5 pt-5 pb-4 text-secondary small" style="border-top: 3px solid #ea580c !important;">
        <div class="container">
            <div class="row g-4 text-start">
                <div class="col-6 col-md-3">
                    <h6 class="fw-bold text-dark mb-3">المساعدة والدعم</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="#" class="text-decoration-none text-muted hover-text-orange">الأسئلة المتكررة</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-text-orange">المساعدة الحية</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-text-orange">كيفية إرجاع المنتجات</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-3">
                    <h6 class="fw-bold text-dark mb-3">البائعون والتجار</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="/vendor/dashboard" class="text-decoration-none text-muted hover-text-orange">البيع على منصة شام</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-text-orange">أكاديمية شام للتجارة</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-3">
                    <h6 class="fw-bold text-dark mb-3">الحملات والعروض</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="#" class="text-decoration-none text-muted hover-text-orange">عروض التسوق الكبرى</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-text-orange">عروض النخبة Elite</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-3">
                    <h6 class="fw-bold text-dark mb-3">منصة شام الرقمية</h6>
                    <p class="text-muted small mb-3">الوجهة الأولى للتسوق الرقمي الآمن وخدمات الشحن المتكاملة لعام 2026.</p>
                    <div class="mb-3">
                        <div class="d-flex flex-wrap gap-2 fs-4 text-muted">
                            <img src="https://img.icons8.com/color/36/visa.png" alt="Visa">
                            <img src="https://img.icons8.com/color/36/mastercard.png" alt="Mastercard">
                            <img src="https://img.icons8.com/color/36/ssl.png" alt="SSL">
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-top mt-4 pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <p class="m-0 text-muted small">&copy; 2026 منصة شام الرقمية. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

</div>

<style>
    .hover-text-dark:hover { color: #212529 !important; }
    .hover-text-orange:hover { color: #ea580c !important; }
    .border-card { border: 1px solid #e2e8f0 !important; transition: all 0.2s ease-in-out; }
    .hover-shadow:hover { transform: translateY(-3px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.08)!important; border-color: #ea580c !important; }
    .img-hover { transition: transform 0.3s ease; }
    .hover-shadow:hover .img-hover { transform: scale(1.04); }
</style>
@endsection