@extends('layouts.app')

@section('content')
<div class="container my-5 text-start" style="font-family: 'Segoe UI', Tahoma, sans-serif;">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-5 pb-4 border-bottom">
        <div>
            <h3 class="fw-black m-0" style="color: #1e3a8a; font-weight: 800;"><i class="fas fa-chart-line me-2 text-primary"></i> بوابة التاجر - منصة شام</h3>
            <p class="text-muted small m-0 mt-1">إدارة مستودعك، متابعة كميات المواد، وإضافة معروضاتك الجديدة حياً بالسوق</p>
        </div>
        <div>
            <a href="{{ route('products.create') }}" class="btn btn-primary fw-bold px-4 py-2.5 rounded-3 shadow-sm d-inline-flex align-items-center gap-2" style="background-color: #1e3a8a; border: none;">
                <i class="fas fa-plus-circle fs-5"></i>
                <span>إضافة منتج جديد</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 py-3 fw-bold text-success d-flex align-items-center gap-2" style="background-color: #e6f4ea;">
            <i class="fas fa-check-circle fs-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <h5 class="fw-bold text-dark mb-3">منتجاتك المعروضة حالياً بمستودع المنصة:</h5>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white" style="border: 1px solid #e2e8f0 !important;">
        <div class="table-responsive">
            <table class="table align-middle m-0 table-hover">
                <thead class="table-light">
                    <tr class="text-muted small" style="font-size: 13px;">
                        <th class="ps-4">صورة المنتج والاسم</th>
                        <th>السعر الحالي</th>
                        <th class="text-center">الكمية المتوفرة</th>
                        <th class="text-center">العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($products) && $products->count() > 0)
                        @foreach($products as $product)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ asset($product->image) }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0;" onerror="this.src='https://placehold.co/50x50?text=SHAM'">
                                        <span class="fw-bold text-dark" style="font-size: 14px;">{{ $product->name }}</span>
                                    </div>
                                </td>
                                <td class="fw-bold text-success">{{ number_format($product->price) }} ل.س</td>
                                <td class="text-center font-monospace fw-bold text-secondary">{{ $product->quantity }} قطعة</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary px-3 rounded-3 fw-bold"><i class="fas fa-edit me-1"></i> تعديل</a>
                                        
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="m-0" onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج نهائياً من متجرك؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-3 fw-bold"><i class="fas fa-trash-alt me-1"></i> حذف</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="fas fa-box-open d-block mb-3 opacity-25" style="font-size: 48px;"></i>
                                <span class="fw-bold d-block mb-2">لا توجد لديك أي منتجات معروضة في حسابك حالياً!</span>
                                <small>اضغط على زر "إضافة منتج جديد" في الأعلى لتبدأ البيع حياً بالمنصة.</small>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection