@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 px-md-5 my-4">
    <div class="p-5 rounded-4 text-white text-start shadow-sm position-relative overflow-hidden" style="background: linear-gradient(135deg, #0284c7 0%, #1e3a8a 100%);">
        <div class="position-relative" style="z-index: 2; max-width: 600px;">
            <span class="badge bg-warning text-dark fw-bold mb-2 px-3 py-1.5 rounded-pill" style="font-size: 11px;">حملة الشحن الكبرى</span>
            <h2 class="fw-black mb-2" style="font-weight: 900; font-size: 32px;">كل ما تحتاج، تحت سقف واحد!</h2>
            <p class="opacity-90 small mb-0" style="font-size: 14px; line-height: 1.6;">رصيد محفظتك الرقمية في شام آمن ومحمي ومتاح للاستخدام الفوري بضغطة زر. تسوق الآن من أقوى العروض الحالية في المنصة.</p>
        </div>
        <div class="position-absolute end-0 bottom-0 opacity-10 d-none d-lg-block" style="transform: scale(2.5) translate(-10%, 10%);">
            <i class="fas fa-shopping-bag" style="font-size: 150px;"></i>
        </div>
    </div>
</div>

<div class="container-fluid px-3 px-md-5 my-4 text-start">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-black m-0" style="color: #1e293b; font-weight: 800;">المعروضات الحالية بالمنصة</h4>
            <p class="text-muted small m-0 mt-1">تصفح آمن ومنظم لمنتجات منصة شام الرقمية</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 py-3 fw-bold text-success d-flex align-items-center gap-2" style="background-color: #e6f4ea;">
            <i class="fas fa-check-circle fs-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-3">
        @forelse($products as $product)
            <div class="col">
                <div class="card h-100 border-0 rounded-4 overflow-hidden bg-white shadow-sm position-relative style-card" style="border: 1px solid #e2e8f0 !important;">
                    
                    <form action="{{ route('favorites.toggle', $product->id) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="position-absolute border-0 rounded-circle d-flex align-items-center justify-content-center shadow-sm bg-white toggle-fav-btn" style="top: 12px; left: 12px; width: 34px; height: 34px; z-index: 10; cursor: pointer;">
                            <i class="far fa-heart text-muted"></i>
                        </button>
                    </form>

                    <div style="height: 200px; background-color: #f8fafc; overflow: hidden;">
                        <img src="{{ asset($product->image) }}" class="w-100 h-100" style="object-fit: cover;" onerror="this.src='https://placehold.co/300x300/f1f5f9/1e3a8a?text=SHAM'">
                    </div>

                    <div class="card-body d-flex flex-column p-3">
                        <span class="text-muted mb-1 d-block" style="font-size: 10px; font-weight: bold;">
                            {{ $product->category->name ?? ($product->custom_cat == 'kids' ? 'أطفال' : ($product->custom_cat == 'market' ? 'ماركت' : 'عام')) }}
                        </span>
                        <h6 class="fw-bold text-dark mb-1 text-truncate" style="font-size: 13.5px; font-weight: 700;">{{ $product->name }}</h6>
                        <p class="text-muted small mb-3 text-truncate-2" style="font-size: 11px; height: 32px; line-height: 1.4;">{{ $product->description ?? 'لا يوجد وصف متوفر.' }}</p>
                        
                        <div class="mt-auto pt-2 border-top" style="border-top: 1px solid #f1f5f9 !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="fw-bold text-success" style="font-size: 15px; font-weight: 800;">{{ number_format($product->price) }} <span style="font-size: 11px;">ل.س</span></span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="text-muted" style="font-size: 10px;"><i class="fas fa-boxes me-1"></i> المتاح: {{ $product->quantity }} قطع</small>
                            </div>

                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="m-0 w-100 d-flex">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100 fw-bold py-2 rounded-3 d-flex align-items-center justify-content-center gap-2" style="background-color: #1e3a8a; border: none; font-size: 12px;">
                                    <i class="fas fa-shopping-cart"></i>
                                    <span>إضافة إلى السلة</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 bg-white rounded-4 shadow-sm border w-100 my-2">
                <i class="fas fa-store-slash text-muted mb-3" style="font-size: 45px; opacity: 0.3;"></i>
                <h6 class="fw-bold text-muted">لا توجد منتجات معروضة حالياً في هذا القسم!</h6>
            </div>
        @endforelse
    </div>
</div>

<style>
    .style-card { transition: all 0.3s ease; }
    .style-card:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; }
    .text-truncate-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .toggle-fav-btn:hover { background-color: #f8fafc !important; transform: scale(1.05); }
</style>
@endsection