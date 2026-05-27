@extends('layouts.app')

@section('content')
<div class="container my-5 text-start">
    <div class="mb-4">
        <h3 class="fw-black m-0" style="color: #1e3a8a; font-weight: 800;"><i class="fas fa-shopping-basket me-2"></i> سلة محتويات منصة شام</h3>
        <p class="text-muted small m-0 mt-1">تعديل وإدارة الكميات قبل الانتقال لبوابة الدفع الآمنة</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(count($cart) > 0)
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                    <div class="table-responsive">
                        <table class="table align-middle m-0">
                            <thead>
                                <tr class="text-muted small">
                                    <th>المنتج</th>
                                    <th>السعر</th>
                                    <th class="text-center">الكمية</th>
                                    <th>الإجمالي</th>
                                    <th class="text-center">إجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach($cart as $id => $details)
                                    @php $total += $details['price'] * $details['quantity']; @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                {{-- 🌟 مسار الصورة المصلح والجديد كلياً لمنع الكسر --}}
                                                <img src="{{ asset($details['image']) }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;" onerror="this.src='https://placehold.co/50x50/f1f5f9/1e3a8a?text=SHAM'">
                                                <span class="fw-bold text-dark d-inline-block text-truncate" style="max-width: 180px;">{{ $details['name'] }}</span>
                                            </div>
                                        </td>
                                        <td class="fw-bold">{{ number_format($details['price']) }} <span class="small text-muted">ل.س</span></td>
                                        <td class="text-center">
                                            <div class="d-flex align-items-center justify-content-center gap-2">
                                                <form action="{{ route('cart.decrease', $id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary px-2 py-0 fw-bold">-</button>
                                                </form>
                                                <span class="fw-bold px-2">{{ $details['quantity'] }}</span>
                                                <form action="{{ route('cart.increase', $id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary px-2 py-0 fw-bold">+</button>
                                                </form>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-success">{{ number_format($details['price'] * $details['quantity']) }} ل.س</td>
                                        <td class="text-center">
                                            <form action="{{ route('cart.remove') }}" method="POST" class="m-0">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                <button type="submit" class="btn btn-sm text-danger border-0 bg-transparent"><i class="fas fa-trash-alt"></i></button>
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
                <div class="card border-0 shadow-sm rounded-3 p-4 bg-white">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">ملخص الطلب</h5>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">إجمالي السلة:</span>
                        <span class="fw-black text-primary m-0" style="font-size: 20px;">{{ number_format($total) }} <span style="font-size: 14px; font-weight: bold;">ل.س</span></span>
                    </div>
                    <hr>
                    <a href="{{ route('checkout') }}" class="btn btn-success w-100 fw-bold py-2.5 rounded-3 shadow-sm" style="background-color: #198754; border: none;"><i class="fas fa-credit-card me-1"></i> الانتقال لتأكيد الدفع والشراء</a>
                    <a href="{{ url('/') }}" class="btn btn-light w-100 fw-bold py-2 mt-2 text-secondary rounded-3" style="font-size: 13px;">العودة للمتجر</a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5 bg-white rounded-3 shadow-sm card border-0">
            <i class="fas fa-shopping-cart text-muted mb-3" style="font-size: 54px; opacity: 0.4;"></i>
            <p class="fw-bold text-muted">sلة التسوق فارغة تماماً حالياً!</p>
            <div class="d-flex justify-content-center">
                <a href="{{ url('/') }}" class="btn btn-primary px-4 py-2 fw-bold" style="background-color: #1e3a8a; border: none; border-radius: 8px;">تصفح المنتجات الحين</a>
            </div>
        </div>
    @endif
</div>
@endsection