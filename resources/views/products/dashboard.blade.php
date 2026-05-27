@extends('layouts.app')

@section('content')
<div class="container my-5" style="direction: rtl; text-align: right; font-family: 'Segoe UI', Tahoma, sans-serif;">
    
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 py-2.5 fw-bold text-success d-flex align-items-center gap-2" style="background-color: #e6f4ea; font-size: 14px;">
            <i class="fas fa-check-circle fs-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom gap-3">
        <div>
            <h4 class="fw-black text-dark m-0" style="font-weight: 800;"><i class="fas fa-store text-orange me-2" style="color: #ea580c;"></i> جناح إدارة التجار والمستودعات</h4>
            <p class="text-muted small m-0 mt-1">متابعة الأرباح، المخزون، وضخ منتجات جديدة حياً بالمنصة لعام 2026</p>
        </div>
        <div>
            <a href="{{ route('products.create') }}" class="btn btn-orange text-white fw-bold px-3 py-2 rounded-3 shadow-sm" style="background-color: #ea580c; border: none;">
                <i class="fas fa-plus-circle me-1"></i> إضافة منتج جديد للمستودع
            </a>
        </div>
    </div>

    @php
        // حسابات حية سريعة من الداتابيز لتعبئة الكروت للمصداقية
        $totalProductsCount = \Illuminate\Support\Facades\DB::table('products')->count();
        $totalSalesCount = \Illuminate\Support\Facades\DB::table('order_items')->sum('quantity');
        $totalEarnings = \Illuminate\Support\Facades\DB::table('orders')->sum('total_price');
    @endphp
    <div class="row g-3 mb-5">
        <div class="col-6 col-md-4">
            <div class="bg-white p-4 rounded-4 border shadow-sm text-start">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-bold">إجمالي الأرباح والمبيعات</span>
                    <i class="fas fa-wallet text-success fs-4"></i>
                </div>
                <h4 class="fw-black text-dark m-0 font-monospace" style="font-weight: 800;">{{ number_format($totalEarnings) }} <span style="font-size: 12px; font-weight: bold;">ل.س</span></h4>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="bg-white p-4 rounded-4 border shadow-sm text-start">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-bold">القطع والمنتجات المباعة</span>
                    <i class="fas fa-shopping-basket text-primary fs-4"></i>
                </div>
                <h4 class="fw-black text-dark m-0 font-monospace" style="font-weight: 800;">{{ number_format($totalSalesCount) }} <span style="font-size: 12px; font-weight: bold;">قطعة</span></h4>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="bg-white p-4 rounded-4 border shadow-sm text-start">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-bold">المواد المعروضة بالمستودع</span>
                    <i class="fas fa-boxes text-warning fs-4"></i>
                </div>
                <h4 class="fw-black text-dark m-0 font-monospace" style="font-weight: 800;">{{ number_format($totalProductsCount) }} <span style="font-size: 12px; font-weight: bold;">صنف نشط</span></h4>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-4 border shadow-sm p-4">
        <h5 class="fw-black text-dark mb-3" style="font-weight: 800;"><i class="fas fa-list text-secondary me-1"></i> بضائع المستودع الحالية</h5>
        
        @php
            $vendorProducts = \App\Models\Product::with('category')->latest()->get();
        @endphp

        @if($vendorProducts->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle text-center border m-0">
                    <thead class="bg-light small text-secondary fw-bold">
                        <tr>
                            <th style="padding: 12px 15px;" class="text-start">تفاصيل المنتج المعروض</th>
                            <th>القسم</th>
                            <th>السعر الحالي</th>
                            <th>الكمية المتاحة</th>
                            <th>تاريخ الإضافة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vendorProducts as $product)
                            <tr class="small">
                                <td class="text-start p-3" style="min-width: 240px;">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ asset($product->image) }}" class="rounded-3 border object-fit-cover" style="width: 50px; height: 50px;" onerror="this.src='https://placehold.co/100x100/f1f5f9/1e3a8a?text=SHAM'">
                                        <span class="fw-bold text-dark text-truncate d-block" style="max-width: 170px;">{{ $product->name }}</span>
                                    </div>
                                </td>
                                
                                <td>
                                    <span class="badge bg-light text-dark border px-2.5 py-1.5 rounded-2 fw-semibold">
                                        {{ $product->category->name ?? 'عام' }}
                                    </span>
                                </td>
                                
                                <td class="fw-bold text-dark">{{ number_format($product->price) }} ل.س</td>
                                
                                <td>
                                    @if($product->quantity <= 0)
                                        <span class="badge bg-danger text-white rounded-pill px-2 py-1 fw-bold">منتهي ❌</span>
                                    @elseif($product->quantity <= 5)
                                        <span class="badge bg-warning text-dark rounded-pill px-2 py-1 fw-bold">شارف على النفاد ({{ $product->quantity }}) ⚠️</span>
                                    @else
                                        <span class="fw-bold text-success">{{ $product->quantity }} قطعة</span>
                                    @endif
                                </td>
                                
                                <td class="text-muted font-monospace">{{ $product->created_at->format('Y-m-d') }}</td>
                                
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary rounded-2 px-2.5 py-1 fw-bold"><i class="far fa-edit"></i> تعديل</a>
                                        
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="m-0" onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج نهائياً من مستودع المنصة؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-2 px-2.5 py-1 fw-bold"><i class="far fa-trash-alt"></i> حذف</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-boxes text-muted opacity-25 mb-3 d-block" style="font-size: 55px;"></i>
                <h6 class="fw-bold text-secondary mb-2">مستودعك فارغ تماماً، ولم تقم بإضافة بضائع بعد!</h6>
                <a href="{{ route('products.create') }}" class="btn btn-sm btn-orange text-white fw-bold mt-2" style="background-color: #ea580c;">أضف أول منتج الحين</a>
            </div>
        @endif
    </div>

</div>
@endsection