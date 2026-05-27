@extends('layouts.app')

@section('content')
<div class="container my-5 text-start" style="font-family: 'Segoe UI', Tahoma, sans-serif; max-width: 800px;">
    
    <div class="d-flex justify-content-end mb-3 no-print">
        <button onclick="window.print();" class="btn btn-dark fw-bold rounded-3 shadow-sm px-4 py-2" style="background-color: #111827; border: none;">
            <i class="fas fa-print me-1"></i> طباعة الفاتورة / تنزيل PDF
        </button>
    </div>

    <div class="card border-0 shadow-lg rounded-4 p-5 bg-white position-relative overflow-hidden" id="invoice-card" style="border: 1px solid #e2e8f0 !important;">
        <div class="position-absolute end-0 top-0 opacity-5" style="transform: scale(2) translate(-10%, 10%); pointer-events: none;">
            <i class="fas fa-file-invoice" style="font-size: 200px; color: #1e3a8a;"></i>
        </div>

        <div class="row align-items-center mb-5 border-bottom pb-4">
            <div class="col-sm-6">
                <h3 class="fw-black m-0 mb-1" style="color: #1e3a8a; font-weight: 900;"><i class="fas fa-store text-primary me-2"></i> منصة شـام</h3>
                <small class="text-muted d-block">فاتورة مبيعات رقمية معتمدة وفورية</small>
            </div>
            <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                <span class="badge bg-success text-white fw-bold py-2 px-3 rounded-3 mb-2" style="font-size: 13px;"><i class="fas fa-check-circle me-1"></i> مدفوعة بالكامل آلياً</span>
                <div class="text-dark fw-bold small">رقم الفاتورة: <code class="text-primary font-monospace fs-6">{{ $order->invoice_number }}</code></div>
                <small class="text-muted d-block mt-1">تاريخ العملية: {{ date('Y-m-d H:i', strtotime($order->created_at)) }}</small>
            </div>
        </div>

        <div class="row g-4 mb-5 bg-light p-3 rounded-4 border mx-0">
            <div class="col-6">
                <span class="text-secondary small d-block mb-1" style="font-weight: 600;">السادة المستلمون:</span>
                <strong class="text-dark d-block mb-1">{{ Auth::user()->name }}</strong>
                <small class="text-muted">{{ Auth::user()->email }}</small>
            </div>
            <div class="col-6 text-end">
                <span class="text-secondary small d-block mb-1" style="font-weight: 600;">بوابة السداد الإلكتروني:</span>
                <strong class="text-success d-block mb-1"><i class="fas fa-wallet me-1"></i> محفظة شام كاش ShamCash</strong>
                <small class="text-muted">خصم مباشر وآمن تلقائياً</small>
            </div>
        </div>

        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle m-0">
                <thead class="table-light text-secondary small" style="font-weight: 700;">
                    <tr>
                        <th class="ps-3" style="width: 50%;">اسم المادة المشتراة</th>
                        <th class="text-center" style="width: 15%;">السعر المفرد</th>
                        <th class="text-center" style="width: 15%;">الكمية</th>
                        <th class="pe-3 text-end" style="width: 20%;">المجموع الكلي</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr class="text-dark">
                            <td class="ps-3 fw-bold">{{ $item->product_name }}</td>
                            <td class="text-center">{{ number_format($item->price) }} ل.س</td>
                            <td class="text-center fw-bold text-primary">{{ $item->quantity }}</td>
                            <td class="pe-3 text-end fw-bold text-dark">{{ number_format($item->price * $item->quantity) }} ل.س</td>
                        </tr>
                    @endforeach
                    <tr class="table-light">
                        <td colspan="3" class="text-end fw-bold text-dark ps-3 py-3" style="font-size: 15px;">الصافي الإجمالي المدفوع:</td>
                        <td class="pe-3 text-end fw-black text-success py-3" style="font-size: 18px; font-weight: 900;">{{ number_format($order->total_price) }} ل.س</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-5 pt-4 border-top">
            <i class="fas fa-heart text-danger mb-2 fs-5"></i>
            <p class="fw-bold text-dark m-0" style="font-size: 14px;">شكراً لتسوقكم وثقتكم بمنصة شام الرقمية!</p>
            <small class="text-muted" style="font-size: 11px;">هذه الفاتورة تم توليدها برمجياً وتعتبر مستند تسليم معتمد لدى التجار الشركاء بالمنصة.</small>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print, header, nav, .trendyol-fixed-bar, .modal { display: none !important; }
        body { background: #fff !important; padding: 0 !important; }
        .card { border: none !important; box-shadow: none !important; padding: 0 !important; }
        #invoice-card { padding: 0 !important; }
    }
</style>
@endsection