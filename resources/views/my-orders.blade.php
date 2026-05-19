<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجر مدى | سجل طلباتي</title>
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
        
        .orders-table { background: #ffffff; border-radius: 14px; overflow: hidden; border: 1px solid #e2e8f0; }
        .status-badge { font-weight: bold; padding: 5px 12px; border-radius: 20px; font-size: 13px; }
        .status-pending { background-color: #fef9e7; color: #f1c40f; }
        .status-canceled { background-color: #fadbd8; color: #e74c3c; }
        .status-completed { background-color: #e8f8f5; color: #2ecc71; }
        .btn-cancel { border-radius: 8px; font-weight: bold; font-size: 13px; padding: 6px 12px; transition: all 0.2s; }
    </style>
</head>
<body>

<header class="main-header shadow-sm mb-5">
    <div class="container d-flex align-items-center justify-content-between">
        <div>
            <a href="{{ url('/') }}" class="nav-link-custom me-4"><i class="fas fa-home me-1"></i> الرئيسية للمتجر</a>
            <a href="{{ url('/cart') }}" class="nav-link-custom"><i class="fas fa-shopping-basket me-1"></i> السلة</a>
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
        <h2 class="fw-bold m-0" style="font-size: 24px;">سجل طلباتي</h2>
        <p class="text-muted small">تابع حالة مشترياتك الحالية أو قم بإلغائها</p>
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

    <div class="orders-table shadow-sm">
        <table class="table table-hover align-middle m-0 text-start">
            <thead class="table-light">
                <tr>
                    <th class="py-3 ps-3">رقم الطلب</th>
                    <th class="py-3">التاريخ</th>
                    <th class="py-3">إجمالي الفاتورة</th>
                    <th class="py-3">حالة الطلب</th>
                    <th class="py-3 text-center">الإجراء</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-bold ps-3">#{{ $order->id }}</td>
                        <td class="text-muted">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td class="fw-bold text-dark">{{ number_format($order->total_price) }} ل.س</td>
                        <td>
                            @if($order->status == 'pending')
                                <span class="status-badge status-pending">قيد الانتظار</span>
                            @elseif($order->status == 'canceled')
                                <span class="status-badge status-canceled">ملغي</span>
                            @else
                                <span class="status-badge status-completed">تم التوصيل</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($order->status == 'pending')
                                <form action="{{ url('/orders/cancel/' . $order->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من رغبتك في إلغاء هذا الطلب وإعادة المنتجات للمستودع؟');" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-cancel">
                                        <i class="fas fa-times-circle me-1"></i> إلغاء الطلب
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small">لا يوجد إجراء متاح</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fas fa-box-open d-block mb-3" style="font-size: 48px;"></i>
                            لا توجد لديك أي طلبات مسجلة حتى الآن.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>