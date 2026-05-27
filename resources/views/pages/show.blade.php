@extends('layouts.app')

@section('content')
<div class="container my-5" style="direction: rtl; text-align: right; font-family: 'Segoe UI', Tahoma, sans-serif;">
    
    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mx-auto" style="max-width: 800px; border: 1px solid #e2e8f0 !important;">
        <div class="mb-4 pb-2 border-bottom">
            <h3 class="fw-black text-dark m-0" style="font-weight: 900; color: #1e3a8a !important; font-size: 24px;">{{ $pageData['title'] }}</h3>
            <p class="text-muted small m-0 mt-1">مركز المساعدة والدعم المعتمد لمنصة شام الرقمية لعام 2026</p>
        </div>

        <div class="fs-6 text-secondary p-4 bg-light rounded-3 border" style="line-height: 1.8; min-height: 160px; font-weight: 500;">
            {!! nl2br(e($pageData['content'])) !!}
        </div>

        <div class="mt-4 text-start">
            <a href="{{ url('/') }}" class="btn btn-orange text-white fw-bold px-4 py-2 rounded-3 shadow-sm" style="background-color: #ea580c; border: none; font-size: 14px;">
                <i class="fas fa-shopping-bag me-1"></i> العودة ومواصلة التسوق
            </a>
        </div>
    </div>

</div>
@endsection