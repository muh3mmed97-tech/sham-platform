@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 px-md-5 my-4 text-start" style="font-family: 'Segoe UI', Tahoma, sans-serif;">
    <div class="mb-4">
        <h3 class="fw-black m-0" style="font-size: 24px; color: #1e3a8a; font-weight: 800;"><i class="fas fa-shopping-bag me-2 text-primary"></i> سلة محتويات منصة شام</h3>
        <p class="text-muted small m-0 mt-1">تعديل وإدارة الكميات المطلوبة قبل الانتقال لبوابة الدفع الآمنة شام كاش</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 py-3 fw-bold text-success d-flex align-items-center gap-2" style="background-color: #e6f4ea;">
            <i class="fas fa-check-circle fs-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 py-3 fw-bold text-danger d-flex align-items-center gap-2" style="background-color: #fce8e6;">
            <i class="fas fa-exclamation-circle fs-5"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(session('cart') && count(session('cart')) > 0)
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white" style="border: 1px solid #e2e8f0 !important;">
                    <div class="table-responsive">
                        <table class="table align-middle m-0 table-hover">
                            <thead class="table-light">
                                <tr class="text-muted small" style="font-size: 13px;">
                                    <th class="ps-4">المنتج</th>
                                    <th>السعر المفرد</th>
                                    <th class="text-center">الكمية المطلوبة</th>
                                    <th>المجموع الإجمالي</th>
                                    <th class="text-center pe-4">إزالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach(session('cart') as $id => $details)
                                    @php $total += $details['price'] * $details['quantity']; @endphp
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset($details['image']) }}" style="width: 55px; height: 55px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0;" onerror="this.src='https://placehold.co/55x55?text=SHAM'">
                                                <div>
                                                    <span class="fw-bold text-dark d-block" style="font-size: 14px;">{{ $details['name'] }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-secondary">{{ number_format($details['price']) }} ل.س</td>
                                        <td class="text-center">
                                            <div class="d-flex align-items-center justify-content-center gap-2">
                                                <form action="{{ route('cart.decrease', $id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary px-2 py-0 fw-bold rounded-3">-</button>
                                                </form>
                                                
                                                <span class="fw-bold px-2 text-dark">{{ $details['quantity'] }}</span>
                                                
                                                <form action="{{ route('cart.increase', $id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary px-2 py-0 fw-bold rounded-3">+</button>
                                                </form>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-success">{{ number_format($details['price'] * $details['quantity']) }} ل.س</td>
                                        <td class="text-center pe-4">
                                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="m-0" onsubmit="return confirm('هل تريد إزالة هذا المنتج من السلة؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm text-danger bg-transparent border-0 fs-5 p-0 cursor-pointer"><i class="fas fa-trash-alt"></i></button>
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
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white" style="border: 1px solid #e2e8f0 !important;">
                    <h5 class="fw-black text-dark mb-3" style="font-weight: 800;">ملخص الفاتورة النهائية</h5>
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                        <span class="text-muted small">إجمالي قيمة Mشتريات:</span>
                        <span class="fw-bold text-dark">{{ number_format($total) }} ل.س</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-dark fw-bold">المطلوب سداده الآن:</span>
                        <span class="fw-black text-success fs-4" style="font-weight: 900;">{{ number_format($total) }} ل.س</span>
                    </div>

                    <form action="{{ route('cart.checkout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2.5 rounded-3 mb-2 shadow-sm" style="background-color: #1e3a8a; border: none;">
                            <i class="fas fa-file-invoice-dollar me-1"></i> تأكيد الشراء الفوري عبر شام كاش
                        </button>
                    </form>

                    <a href="{{ url('/') }}" class="btn btn-light border w-100 fw-bold py-2.5 rounded-3 small mt-1">العودة لمواصلة التسوق</a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5 bg-white rounded-4 shadow-sm card border-0 my-4" style="border: 1px solid #e2e8f0 !important;">
            <i class="far fa-shopping-bag text-muted mb-3" style="font-size: 54px; opacity: 0.3;"></i>
            <p class="fw-bold text-muted mb-3">سلة المشتريات الخاصة بك فارغة تماماً حالياً!</p>
            <div class="d-flex justify-content-center">
                <a href="{{ url('/') }}" class="btn btn-primary px-4 py-2 fw-bold" style="background-color: #1e3a8a; border: none; border-radius: 8px;">استكشف المنتجات الآن</a>
            </div>
        </div>
    @endif
</div>
@endsection