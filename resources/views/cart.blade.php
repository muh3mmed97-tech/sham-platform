<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجر مدى | سلة المشتريات</title>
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
        .cart-wrapper { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; }
        .product-thumbnail { width: 70px; height: 70px; object-fit: cover; border-radius: 8px; background: #fafafa; }
        .qty-btn { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 6px; font-weight: bold; border: 1px solid #cbd5e1; background-color: #fff; color: #475569; transition: all 0.2s; }
        .qty-btn:hover { background-color: #f1f5f9; border-color: #94a3b8; }
        .btn-remove { color: #e74c3c; background: none; border: none; font-size: 14px; font-weight: 600; transition: color 0.2s; }
        .btn-remove:hover { color: #c0392b; text-decoration: underline; }
        .summary-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; }
        .btn-checkout { background-color: #2ecc71; color: white; border: none; border-radius: 8px; font-weight: bold; padding: 12px; width: 100%; transition: background 0.2s; text-decoration: none; display: inline-block; text-align: center; font-size: 16px; }
        .btn-checkout:hover { background-color: #27ae60; color: white; }
    </style>
</head>
<body>

<header class="main-header shadow-sm mb-5">
    <div class="container d-flex align-items-center justify-content-between">
        <div>
            <a href="{{ url('/') }}" class="nav-link-custom me-4"><i class="fas fa-home me-1"></i> الرئيسية للمتجر</a>
            <a href="{{ url('/my-orders') }}" class="nav-link-custom"><i class="fas fa-history me-1"></i> سجل طلباتي</a>
        </div>
        <a href="{{ url('/') }}" class="brand-link-group">
            <div class="text-right">
                <h1 class="brand-title-text">مدى</h1>
                <span class="brand-subtitle-text">خياراتك مالها حدود</span>
            </div>
            <img src="{{ asset('images/logo.png') }}" style="height: 48px; width: auto;" alt="مدى">
        </a>
    </div>
</header>

<div class="container my-5 text-start">
    <div class="mb-4">
        <h2 class="fw-bold m-0" style="font-size: 24px;">سلة المشتريات</h2>
        <p class="text-muted small">راجع منتجاتك المفضلة وأتمم عملية الشراء</p>
    </div>

    @if(session()->has('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <i class="fas fa-check-circle me-1"></i> {{ session()->get('success') }}
        </div>
    @endif

    @if(session()->has('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <i class="fas fa-exclamation-circle me-1"></i> {{ session()->get('error') }}
        </div>
    @endif

    @if(session()->has('cart') && count(session()->get('cart')) > 0)
        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="cart-wrapper shadow-sm">
                    <table class="table align-middle m-0 text-start">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 ps-3">المنتج</th>
                                <th class="py-3">السعر</th>
                                <th class="py-3">الكمية</th>
                                <th class="py-3">الإجمالي</th>
                                <th class="py-3 text-center">إجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach(session()->get('cart') as $id => $item)
                                @php $total += $item['price'] * $item['quantity']; @endphp
                                <tr>
                                    <td class="py-3 ps-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ asset('uploads/products/' . basename($item['image'])) }}" class="product-thumbnail" alt="{{ $item['name'] }}" onerror="this.src='{{ asset('images/logo.png') }}'">
                                            <span class="fw-bold text-dark" style="font-size: 14px;">{{ $item['name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="fw-bold">{{ number_format($item['price']) }} ل.س</td>
                                    <td>
                                        <form action="{{ url('/cart/update/' . $id) }}" method="POST" class="d-flex align-items-center gap-2 m-0">
                                            @csrf
                                            <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}" class="qty-btn" {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>-</button>
                                            <span class="fw-bold px-2" style="font-size: 15px; min-width: 24px; text-align: center;">{{ $item['quantity'] }}</span>
                                            <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="qty-btn">+</button>
                                        </form>
                                    </td>
                                    <td class="fw-bold text-primary">{{ number_format($item['price'] * $item['quantity']) }} ل.س</td>
                                    <td class="text-center">
                                        <form action="{{ url('/cart/remove/' . $id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn-remove">
                                                <i class="fas fa-trash-alt me-1"></i> حذف
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="summary-card shadow-sm text-start">
                    <h4 class="fw-bold mb-4" style="font-size: 18px; border-bottom: 2px solid #f2f3f5; padding-bottom: 10px;">ملخص الطلب</h4>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">إجمالي المنتجات:</span>
                        <span class="fw-bold">{{ count(session()->get('cart')) }} منتجات</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4" style="border-top: 1px dashed #e2e8f0; padding-top: 15px;">
                        <span class="fw-bold text-dark" style="font-size: 16px;">المجموع الكلي:</span>
                        <span class="fw-bold text-success" style="font-size: 20px;">{{ number_format($total) }} ل.س</span>
                    </div>
                    
                    <form action="{{ url('/cart/checkout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn-checkout">
                            <i class="fas fa-credit-card me-1"></i> تأكيد شراء الطلب
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5 shadow-sm bg-white border border-dashed" style="border-radius: 14px;">
            <i class="fas fa-shopping-cart text-muted mb-3" style="font-size: 54px;"></i>
            <h4 class="fw-bold text-secondary mb-2">سلتك فارغة حالياً!</h4>
            <p class="text-muted small mb-4">اذهب للرئيسية وأضف بعض المنتجات لتبدأ التسوق</p>
            <a href="{{ url('/') }}" class="btn btn-primary px-4 fw-bold" style="background-color: #e67e22; border-color: #e67e22; border-radius: 8px;">
                <i class="fas fa-arrow-right me-1"></i> تصفح المنتجات الآن
            </a>
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>