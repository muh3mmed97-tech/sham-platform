@extends('layouts.app')

@section('content')
<div class="container my-5" style="direction: rtl; font-family: 'Segoe UI', Tahoma, sans-serif;">
    
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 py-2.5 fw-bold text-success d-flex align-items-center gap-2" style="background-color: #e6f4ea; font-size: 14px;">
            <i class="fas fa-check-circle fs-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 py-2.5 fw-bold text-danger d-flex align-items-center gap-2" style="background-color: #fce8e6; font-size: 14px;">
            <i class="fas fa-exclamation-circle fs-5"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 border-bottom pb-3">
        <div>
            <h4 class="fw-black text-dark m-0" style="font-weight: 800;"><i class="fas fa-shopping-cart text-orange me-2" style="color: #ea580c;"></i> سلة محتويات منصة شام</h4>
            <p class="text-muted small m-0 mt-1">تعديل وإدارة الكميات المطلوبة قبل الانتقال لبوابة الدفع الآمنة شام كاش</p>
        </div>
    </div>

    @if(isset($cartItems) && $cartItems->count() > 0)
        <div class="row g-4">
            
            <div class="col-lg-8">
                <div class="bg-white rounded-4 shadow-sm border overflow-hidden">
                    <div class="table-responsive">
                        <table class="table text-center align-middle m-0">
                            <thead class="bg-light text-secondary small fw-bold">
                                <tr>
                                    <th style="padding: 15px;">المنتج</th>
                                    <th>السعر المفرد</th>
                                    <th>الكمية المطلوبة</th>
                                    <th>المجموع الإجمالي</th>
                                    <th>إزالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $grandTotal = 0; @endphp
                                @foreach($cartItems as $item)
                                    @php 
                                        $itemTotal = $item->product_price * $item->quantity; 
                                        $grandTotal += $itemTotal;
                                    @endphp
                                    <tr class="border-bottom">
                                        <td class="text-start p-3" style="min-width: 220px;">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset($item->product_image) }}" class="rounded-3 border object-fit-cover" style="width: 55px; height: 55px;" onerror="this.src='https://placehold.co/100x100/f1f5f9/1e3a8a?text=SHAM'">
                                                <span class="fw-bold text-dark small d-block text-truncate" style="max-width: 150px;">{{ $item->product_name }}</span>
                                            </div>
                                        </td>
                                        
                                        <td class="fw-semibold text-muted small">{{ number_format($item->product_price) }} ل.س</td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center justify-content-center gap-1">
                                                <form action="{{ route('cart.decrease', $item->id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-light border rounded-2 px-2 py-1"><i class="fas fa-minus small text-secondary"></i></button>
                                                </form>
                                                
                                                <span class="fw-bold px-3 text-dark border-0 bg-transparent" style="font-size: 14px;">{{ $item->quantity }}</span>
                                                
                                                <form action="{{ route('cart.increase', $item->id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-light border rounded-2 px-2 py-1"><i class="fas fa-plus small text-secondary"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                        
                                        <td class="fw-bold text-dark small">{{ number_format($itemTotal) }} ل.س</td>
                                        
                                        <td>
                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="m-0" onsubmit="return confirm('هل تريد إزالة هذا المنتج من السلة؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger p-0 border-0 fs-5"><i class="far fa-trash-alt"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="bg-white rounded-4 p-4 shadow-sm border sticky-top" style="top: 90px;">
                    <h5 class="fw-black text-dark mb-3" style="font-weight: 800; font-size: 16px;">ملخص الفاتورة النهائية</h5>
                    
                    <div class="d-flex justify-content-between align-items-center mb-2.5 py-1 text-muted small">
                        <span>إجمالي قيمة المشتريات:</span>
                        <span class="fw-bold">{{ number_format($grandTotal) }} ل.س</span>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom text-muted small">
                        <span>أجور التوصيل والشحن:</span>
                        <span class="text-success fw-bold">مجاني 🎁</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold text-dark">المطلوب سداده الآن:</span>
                        <span class="fw-black text-orange fs-4" style="color: #ea580c; font-weight: 900;">{{ number_format($grandTotal) }} <small style="font-size: 12px;">ل.س</small></span>
                    </div>

                    <form action="{{ route('cart.checkout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-orange w-100 fw-bold text-white rounded-3 py-2.5 shadow-sm mb-2" style="background-color: #ea580c; border: none;"><i class="fas fa-credit-card me-1"></i> تأكيد الشراء الفوري عبر شام كاش</button>
                    </form>
                    
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary w-100 fw-bold rounded-3 py-2.5 small" style="font-size: 13px; border-color: #cbd5e1; color: #475569;">العودة لمواصلة التسوق</a>
                </div>
            </div>

        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4 text-center p-5 bg-white">
            <div class="card-body py-5">
                <i class="fas fa-shopping-basket text-muted opacity-25 mb-3 d-block" style="font-size: 60px;"></i>
                <h5 class="fw-bold text-dark mb-2">سلة مشترياتك فارغة تماماً!</h5>
                <p class="text-muted small max-w-md mx-auto mb-4">لم تقم بإضافة بضائع حية إلى سلتك اليوم، تصفح الواجهة الرئيسية واختر أفضل العروض الحالية.</p>
                <a href="{{ url('/') }}" class="btn btn-orange text-white fw-bold px-4 py-2 rounded-3 shadow-sm" style="background-color: #ea580c; border: none; font-size: 13px;">ابدأ التسوق الآن <i class="fas fa-arrow-left ms-1"></i></a>
            </div>
        </div>
    @endif
</div>
@endsection