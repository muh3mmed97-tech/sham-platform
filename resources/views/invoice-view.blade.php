@extends('layouts.app')

@section('content')
<div class="container my-5 font-sans" style="direction: rtl; text-align: right;">
    
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h4 class="fw-black text-dark m-0" style="font-weight: 800;"><i class="fas fa-file-invoice-dollar text-orange me-2" style="color: #ea580c;"></i> الفاتورة الرقمية الرسمية</h4>
            <p class="text-muted small m-0 mt-1">مستند تسليم فوري معتمد لعملية السداد الإلكتروني</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print();" class="btn btn-dark fw-bold btn-sm px-3 py-2 rounded-3 shadow-sm">
                <i class="fas fa-print me-1"></i> طباعة الفاتورة الحين
            </button>
            <a href="{{ url('/') }}" class="btn btn-outline-secondary fw-bold btn-sm px-3 py-2 rounded-3">
                <i class="fas fa-shopping-bag me-1"></i> مواصلة التسوق
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white p-5 position-relative invoice-card mx-auto" style="max-width: 850px; border: 1px solid #e2e8f0 !important;">
        
        <div class="paid-stamp-badge">✔ SHAM CASH - PAID (مدفوع)</div>

        <div class="row align-items-center border-bottom pb-4 mb-4">
            <div class="col-sm-6 text-sm-start text-center mb-3 mb-sm-0">
                <div class="d-flex align-items-center justify-content-sm-start justify-content-center gap-2">
                    <i class="fas fa-shopping-bag text-orange" style="color: #ea580c; font-size: 30px;"></i>
                    <h2 class="fw-black m-0" style="font-size: 28px; color: #1e3a8a; font-weight: 900;">منصة <span style="color: #ea580c;">شام</span></h2>
                </div>
                <p class="text-muted small m-0 mt-2">كل ما تحتاج، تحت سقف واحد | لعام 2026</p>
            </div>
            <div class="col-sm-6 text-sm-end text-center">
                <h4 class="fw-bold text-dark m-0 mb-1" style="font-size: 18px;">فاتورة مبيعات رقمية</h4>
                <span class="badge bg-soft-success text-success fw-bold px-3 py-1.5 rounded-2" style="background-color: #e6f4ea; font-size: 12px;">
                    <i class="fas fa-check-circle me-1"></i> سداد إلكتروني معتمد
                </span>
            </div>
        </div>

        <div class="row g-3 mb-4 bg-light rounded-4 p-4 text-start">
            <div class="col-md-6 border-sm-left" style="border-left: 1px solid #e2e8f0;">
                <h6 class="fw-bold text-secondary small mb-2"><i class="fas fa-user-tag me-1 text-primary"></i> السادة المستلمون (بيانات الزبون):</h6>
                <div class="text-dark fw-bold mb-1" style="font-size: 15px;">{{ Auth::user()->name }}</div>
                <div class="text-muted small mb-1"><i class="far fa-envelope me-1"></i> {{ Auth::user()->email }}</div>
                @if(Auth::user()->city)
                    <div class="text-muted small"><i class="fas fa-map-marker-alt me-1"></i> {{ Auth::user()->country == 'syria' ? 'سوريا 🇸🇾' : 'تركيا 🇹🇷' }}، {{ Auth::user()->city }} - {{ Auth::user()->district }}</div>
                    <div class="text-muted small" style="font-size: 11px;"><i class="fas fa-road me-1"></i> {{ Auth::user()->street }} | {{ Auth::user()->address_details }}</div>
                @else
                    <div class="text-muted small"><i class="fas fa-map-marker-alt me-1"></i> لم يتم تحديد عنوان الشحن والتوصيل بعد.</div>
                @endif
            </div>
            <div class="col-md-6 text-md-end">
                <h6 class="fw-bold text-secondary small mb-2"><i class="fas fa-info-circle me-1 text-primary"></i> تفاصيل حركة القيد المالي:</h6>
                <div class="text-dark small mb-1"><strong>رقم الفاتورة:</strong> <span class="text-primary fw-bold font-monospace">{{ $order->invoice_number }}</span></div>
                <div class="text-dark small mb-1"><strong>تاريخ الإصدار:</strong> <span class="font-monospace">{{ date('Y/m/d - h:i A', strtotime($order->created_at)) }}</span></div>
                <div class="text-dark small"><strong>طريقة الدفع:</strong> <span class="fw-bold text-success">محفظة شام كاش (ShamCash)</span></div>
            </div>
        </div>

        <div class="table-responsive mb-4">
            <table class="table align-middle text-center border m-0">
                <thead class="bg-dark text-white small">
                    <tr>
                        <th style="padding: 12px 15px;" class="text-start">اسم المادة المشتراة</th>
                        <th>السعر المفرد</th>
                        <th>الكمية</th>
                        <th class="text-end" style="padding-left: 15px;">المجموع الفرعي</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr class="small border-bottom">
                            <td class="text-start p-3 fw-bold text-dark" style="min-width: 250px;">
                                <i class="fas fa-cube text-muted me-2"></i> {{ $item->product_name }}
                            </td>
                            <td class="text-muted">{{ number_format($item->price) }} ل.س</td>
                            <td class="fw-bold text-dark">{{ $item->quantity }}</td>
                            <td class="text-end fw-bold text-dark" style="padding-left: 15px;">{{ number_format($item->price * $item->quantity) }} ل.س</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end mb-4">
            <div class="col-sm-5 text-sm-end">
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom text-muted small">
                    <span>المجموع الفرعي للمواد:</span>
                    <span class="fw-bold">{{ number_format($order->total_price) }} ل.س</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom text-muted small">
                    <span>أجور الشحن والتوصيل:</span>
                    <span class="text-success fw-bold">0.00 ل.س (شحن مجاني 🎁)</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-3 text-dark">
                    <span class="fw-bold" style="font-size: 15px;">الصافي الإجمالي المدفوع:</span>
                    <span class="fw-black text-orange fs-4" style="color: #ea580c; font-weight: 900;">{{ number_format($order->total_price) }} <small style="font-size: 12px; font-weight: bold;">ل.س</small></span>
                </div>
            </div>
        </div>

        <div class="border-top pt-4 text-center mt-5">
            <h6 class="fw-bold text-dark mb-2" style="font-size: 14px;"><i class="fas fa-heart text-danger me-1"></i> شكراً لتسوقكم وثقتكم المستمرة بمنصة شام الرقمية</h6>
            <p class="text-muted m-0 mx-auto max-w-md" style="font-size: 11px; line-height: 1.6;">
                هذه الفاتورة تم توليدها برمجياً وتعتبر مستند تسليم معتمد ومثبت حياً فور الصرف المالي لدى كافة المستودعات وشركاء الشحن والتوصيل بالمنصة.
            </p>
        </div>

    </div>
</div>

<style>
    .invoice-card {
        background-image: radial-gradient(#f8fafc 1px, transparent 0);
        background-size: 24px 24px;
        position: relative;
    }
    .bg-soft-success { background-color: #e6f4ea !important; }
    .text-orange { color: #ea580c !important; }
    
    /* ستايل الختم المائي الفخم مائل بخلفية شفافة */
    .paid-stamp-badge {
        position: absolute;
        top: 45%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-15deg);
        border: 4px dashed #10b981;
        color: #10b981;
        font-size: 32px;
        font-weight: 900;
        padding: 8px 30px;
        border-radius: 12px;
        opacity: 0.12;
        user-select: none;
        white-space: nowrap;
        z-index: 1;
        font-family: 'Segoe UI', Tahoma, sans-serif;
    }

    /* 🖨️ تخصيصات الطباعة الفورية لعزل الفاتورة الصافية فقط ورسوماتها */
    @media print {
        .no-print, nav, footer, .trendyol-fixed-bar {
            display: none !important;
        }
        body {
            background-color: #ffffff !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .container {
            max-width: 100% !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .invoice-card {
            border: none !important;
            box-shadow: none !important;
            padding: 20px 0 !important;
            max-width: 100% !important;
        }
        .paid-stamp-badge {
            opacity: 0.22 !important; /* زيادة وضوح الختم قليلاً عند الطباعة الورقية */
        }
    }
</style>
@endsection