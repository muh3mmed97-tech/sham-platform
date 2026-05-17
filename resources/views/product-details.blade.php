<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - مـدى</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; }
        .product-img { border-radius: 20px; transition: 0.3s; border: 1px solid #ddd; }
        .comment-card { border-radius: 15px; border: none; background: #fff; margin-bottom: 15px; }
        .star-rating { color: #ffc107; }
        .btn-mada { background-color: #333; color: #fff; border-radius: 10px; }
        .btn-mada:hover { background-color: #000; color: #fff; }
    </style>
</head>
<body class="text-end">

    <nav class="navbar navbar-dark bg-dark mb-5 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="/">مـدى</a>
            <a href="/" class="btn btn-outline-light btn-sm fw-bold">العودة للمتجر</a>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row g-5">
            <div class="col-md-6 text-center">
                <div class="bg-white p-3 rounded-4 shadow-sm border">
                    <img src="{{ $product->image_path }}" class="img-fluid product-img w-100" alt="{{ $product->name }}">
                </div>
            </div>

            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/" class="text-decoration-none">الرئيسية</a></li>
                        <li class="breadcrumb-item active">{{ $product->category->name ?? 'عام' }}</li>
                    </ol>
                </nav>
                <h1 class="fw-bold mb-3 text-dark">{{ $product->name }}</h1>
                <h2 class="text-success fw-bold mb-4">{{ number_format($product->price) }} ل.س</h2>
                
                <div class="card border-0 shadow-sm p-4 mb-4" style="border-right: 5px solid #333 !important;">
                    <h5 class="fw-bold"><i class="fas fa-info-circle ms-2"></i> وصف المنتج:</h5>
                    <p class="text-muted fs-5 mt-2">{{ $product->description ?? 'لا يوجد وصف متاح حالياً.' }}</p>
                </div>

                <form action="{{ route('cart.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="btn btn-dark btn-lg w-100 fw-bold shadow-sm py-3 mb-3">
                        <i class="fas fa-shopping-cart ms-2"></i> إضافة إلى السلة
                    </button>
                </form>
            </div>
        </div>

        <hr class="my-5">

        <div class="row">
            <div class="col-md-8 mx-auto">
                <h4 class="fw-bold mb-4 text-dark">آراء الناس حول المنتج 💬</h4>

                @forelse($product->comments as $comment)
                    <div class="card comment-card shadow-sm p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong class="text-primary fs-5">{{ $comment->user->name }}</strong>
                            <div class="star-rating">
                                @for($i=1; $i<=5; $i++)
                                    <i class="fa{{ $i <= $comment->rating ? 's' : 'r' }} fa-star"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="mb-1 text-dark">{{ $comment->comment }}</p>
                        <small class="text-muted" style="font-size: 11px;">{{ $comment->created_at->diffForHumans() }}</small>
                    </div>
                @empty
                    <div class="alert alert-light text-center border shadow-sm">
                        لا توجد مراجعات لهذا المنتج بعد. كن أول من يضيف رأيه!
                    </div>
                @endforelse

                @auth
                <div class="card border-0 shadow mt-5 p-4 bg-white rounded-4">
                    <h5 class="fw-bold mb-3">أضف تجربتك للمنتج</h5>
                    <form action="{{ route('comment.store', $product->id) }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">التقييم:</label>
                                <select name="rating" class="form-select border-2" required>
                                    <option value="5">⭐⭐⭐⭐⭐ ممتاز</option>
                                    <option value="4">⭐⭐⭐⭐ جيد جداً</option>
                                    <option value="3">⭐⭐⭐ جيد</option>
                                    <option value="2">⭐⭐ مقبول</option>
                                    <option value="1">⭐ سيء</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">تعليقك:</label>
                            <textarea name="comment" class="form-control border-2" rows="3" placeholder="هل تنصح الآخرين بشرائه؟" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary fw-bold px-5 py-2 rounded-pill">إرسال التقييم</button>
                    </form>
                </div>
                @else
                <div class="text-center p-4 bg-light rounded-4 mt-4 shadow-sm">
                    لإضافة تقييم، يرجى <a href="{{ route('login') }}" class="fw-bold">تسجيل الدخول</a> أولاً.
                </div>
                @endauth
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>