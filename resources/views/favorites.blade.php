@extends('layouts.app')

@section('content')
<div class="container my-5 text-start">
    <div class="mb-4">
        <h3 class="fw-black m-0" style="font-size: 24px; color: #0f172a; font-weight: 800;">قائمة المنتجات المفضلة</h3>
        <p class="text-muted small m-0 mt-1">جميع المنتجات الفخمة التي قمت بحفظها للرجوع إليها لاحقاً</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse($favorites as $fav)
            @if($fav->product)
                <div class="col-6 col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm border" style="background: #ffffff; border-radius: 14px; overflow: hidden;">
                        <div class="position-relative" style="height: 200px; background: #f8fafc;">
                            {{-- زر إزالة المنتج من المفضلة --}}
                            <form action="{{ route('favorites.toggle', $fav->product->id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="position-absolute border-0 d-flex align-items-center justify-content-center shadow-sm" style="top: 12px; left: 12px; background: #ffffff; width: 38px; height: 38px; border-radius: 50%; z-index: 10;">
                                    <i class="fas fa-heart text-danger"></i>
                                </button>
                            </form>
                            <img src="{{ asset('uploads/products/' . basename($fav->product->image)) }}" class="w-100 h-100" style="object-fit: cover;" onerror="this.src='https://placehold.co/300x300/f1f5f9/1e3a8a?text=SHAM'">
                        </div>
                        <div class="card-body d-flex flex-column p-3">
                            <h5 class="fw-bold text-dark mb-2" style="font-size: 14px; line-height: 1.5; height: 42px; overflow: hidden;">{{ $fav->product->name }}</h5>
                            <div class="mt-auto pt-2">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="fw-bold text-success" style="font-size: 17px;">{{ number_format($fav->product->price) }} <span style="font-size: 11px;">ل.س</span></span>
                                </div>
                                {{-- زر إضافة المنتج للسلة من داخل المفضلة --}}
                                <form action="{{ route('cart.add', $fav->product->id) }}" method="POST" class="w-100 m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2" style="background-color: #1e3a8a; border: none; font-size: 13px; border-radius: 8px;">
                                        <i class="fas fa-shopping-cart me-1"></i> إضافة إلى السلة
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <div class="col-12 text-center py-5">
                <i class="far fa-heart text-muted mb-3" style="font-size: 54px;"></i>
                <p class="fw-bold text-muted">قائمة المفضلة لديك فارغة حالياً.</p>
                <a href="{{ url('/') }}" class="btn btn-primary mt-2 px-4 py-2 fw-bold" style="background-color: #1e3a8a; border: none; border-radius: 8px;">تصفح المنتجات الحين</a>
            </div>
        @endforelse
    </div>
</div>
@endsection