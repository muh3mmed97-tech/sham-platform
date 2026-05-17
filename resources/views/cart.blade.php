<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سلة المشتريات - مدى</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light text-end">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">سلة المشتريات <i class="fas fa-shopping-cart text-warning"></i></h2>
            <a href="/" class="btn btn-outline-dark fw-bold px-4">← العودة للتسوق</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success fw-bold border-0 shadow-sm">{{ session('success') }}</div>
        @endif

        @if($cartItems->count() > 0)
            <div class="row">
                <div class="col-md-8">
                    @foreach($cartItems as $item)
                        <div class="card mb-3 shadow-sm border-0">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light p-3 rounded ms-3">
                                        <i class="fas fa-box fa-2x text-secondary opacity-50"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">{{ $item->product->name }}</h5>
                                        <p class="text-danger fw-bold mb-0">{{ number_format($item->product->price) }} ل.س</p>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control form-control-sm text-center" style="width: 55px;">
                                        <button type="submit" class="btn btn-sm btn-success ms-1"><i class="fas fa-sync-alt"></i></button>
                                    </form>

                                    <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل تريد الحذف؟')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="col-md-4 text-center">
                    <div class="card border-0 shadow-sm p-4">
                        <h5 class="fw-bold mb-3">المجموع الكلي</h5>
                        <h3 class="text-success fw-bold mb-4">{{ number_format($totalPrice) }} ل.س</h3>
                        <button class="btn btn-warning w-100 py-3 fw-bold text-white">إتمام الشراء</button>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-info py-5 text-center shadow-sm">
                <h4>سلتك فارغة حالياً</h4>
            </div>
        @endif
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>