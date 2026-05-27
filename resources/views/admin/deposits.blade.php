@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 px-md-5 my-4 text-start" style="font-family: 'Segoe UI', Tahoma, sans-serif;">
    
    <div class="mb-4">
        <h3 class="fw-black m-0" style="color: #1e3a8a; font-weight: 800;"><i class="fas fa-wallet text-success me-2"></i> إدارة إيداعات محفظة شام كاش</h3>
        <p class="text-muted small m-0 mt-1">مطابقة أرقام العمليات مع تطبيق شام كاش الحقيقي وضخ الأرصِدة الفورية بحسابات المستخدمين</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 py-3 fw-bold text-success d-flex align-items-center gap-2" style="background-color: #e6f4ea;">
            <i class="fas fa-check-circle fs-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white" style="border: 1px solid #e2e8f0 !important;">
        <div class="table-responsive">
            <table class="table align-middle m-0 table-hover">
                <thead class="table-light">
                    <tr class="text-muted small" style="font-size: 13px;">
                        <th class="ps-4">العميل صاحب الطلب</th>
                        <th>المبلغ المطلوب للشحن</th>
                        <th>رقم مرجع / حركة شام كاش</th>
                        <th>حالة الطلب الحالية</th>
                        <th class="text-center pe-4">إجراءات التحكم والإدارة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                        <tr>
                            <td class="ps-4">
                                <div>
                                    <span class="fw-bold text-dark d-block" style="font-size: 14px;">{{ $req->user->name }}</span>
                                    <small class="text-muted" style="font-size: 11px;">{{ $req->user->email }}</small>
                                </div>
                            </td>
                            <td class="fw-bold text-success" style="font-size: 15px;">{{ number_format($req->amount) }} ل.س</td>
                            <td>
                                <span class="badge bg-light text-dark border px-2.5 py-1.5 rounded-3 font-monospace fw-bold" style="font-size: 13px; letter-spacing: 0.5px;">
                                    {{ $req->transaction_number }}
                                </span>
                            </td>
                            <td>
                                @if($req->status == 'pending')
                                    <span class="badge bg-warning-subtle text-warning border px-2.5 py-1.5 rounded-3 fw-bold" style="font-size: 11px;">قيد الانتظار والمطابقة</span>
                                @elseif($req->status == 'approved')
                                    <span class="badge bg-success-subtle text-success border px-2.5 py-1.5 rounded-3 fw-bold" style="font-size: 11px;">تم قبول الحوالة وشحن الحساب</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border px-2.5 py-1.5 rounded-3 fw-bold" style="font-size: 11px;">مرفوض / حركة وهمية</span>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                @if($req->status == 'pending')
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <a href="{{ url('/admin/deposits/approve/'.$req->id) }}" class="btn btn-sm btn-success rounded-3 fw-bold px-3 py-1.5" style="font-size: 12px;">
                                            <i class="fas fa-check-circle me-1"></i> موافقة وشحن الرصيد
                                        </a>
                                        <a href="{{ url('/admin/deposits/reject/'.$req->id) }}" class="btn btn-sm btn-outline-danger rounded-3 fw-bold px-2 py-1.5" style="font-size: 12px;" onsubmit="return confirm('هل أنت متأكد من رفض هذا الطلب؟');">
                                            <i class="fas fa-times-circle"></i> رفض
                                        </a>
                                    </div>
                                @else
                                    <span class="text-muted small fw-bold" style="font-size: 12px;"><i class="fas fa-lock me-1"></i> تمت معالجة الطلب مسبقاً</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 bg-white rounded-4">
                                <i class="fas fa-receipt text-muted mb-3 d-block" style="font-size: 45px; opacity: 0.3;"></i>
                                <span class="fw-bold text-muted d-block mb-1">لا توجد أي طلبات شحن شام كاش واردة حالياً!</span>
                                <small class="text-muted">عندما يقوم أي عميل بإرسال إشعار تحويل، سيظهر هنا فوراً.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection