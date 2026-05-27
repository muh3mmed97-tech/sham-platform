@extends('layouts.app')

@section('content')
<div class="container my-5" style="direction: rtl; font-family: 'Segoe UI', Tahoma, sans-serif; text-align: right;">
    
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 py-2.5 fw-bold text-success d-flex align-items-center gap-2" style="background-color: #e6f4ea; font-size: 14px;">
            <i class="fas fa-check-circle fs-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 py-2.5 fw-bold text-danger" style="background-color: #fce8e6; font-size: 14px;">
            <ul class="m-0 p-0 list-unstyled">
                @foreach ($errors->all() as $error)
                    <li><i class="fas fa-exclamation-circle me-1"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        
        <div class="col-lg-3">
            <div class="bg-white rounded-4 border p-3 shadow-sm sticky-top" style="top: 90px;">
                <div class="text-center py-3 border-bottom mb-3">
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center shadow-sm mx-auto mb-2" style="width: 60px; height: 60px; font-size: 22px; font-weight: bold; background: linear-gradient(135deg, #1e3a8a 0%, #ea580c 100%);">
                        {{ mb_substr(Auth::user()->name, 0, 1, 'utf-8') }}
                    </div>
                    <h6 class="fw-black text-dark m-0" style="font-weight: 800;">{{ Auth::user()->name }}</h6>
                    <small class="text-muted" style="font-size: 12px;">{{ Auth::user()->email }}</small>
                </div>

                <div class="nav flex-column nav-pills gap-1" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link active text-start fw-bold p-2.5 rounded-3 d-flex align-items-center gap-2" id="tab-orders" data-bs-toggle="pill" data-bs-target="#content-orders" type="button" role="tab"><i class="fas fa-box fs-5" style="width: 25px;"></i> طلباتي السابقة</button>
                    <button class="nav-link text-start fw-bold p-2.5 rounded-3 d-flex align-items-center gap-2" id="tab-wallet" data-bs-toggle="pill" data-bs-target="#content-wallet" type="button" role="tab"><i class="fas fa-wallet fs-5" style="width: 25px;"></i> محفظة شام كاش</button>
                    <button class="nav-link text-start fw-bold p-2.5 rounded-3 d-flex align-items-center gap-2" id="tab-profile" data-bs-toggle="pill" data-bs-target="#content-profile" type="button" role="tab"><i class="fas fa-user-edit fs-5" style="width: 25px;"></i> إعدادات الحساب</button>
                    <button class="nav-link text-start fw-bold p-2.5 rounded-3 d-flex align-items-center gap-2" id="tab-address" data-bs-toggle="pill" data-bs-target="#content-address" type="button" role="tab"><i class="fas fa-map-marked-alt fs-5" style="width: 25px;"></i> عنوان الشحن والتوصيل</button>
                    <button class="nav-link text-start fw-bold p-2.5 rounded-3 d-flex align-items-center gap-2" id="tab-security" data-bs-toggle="pill" data-bs-target="#content-security" type="button" role="tab"><i class="fas fa-lock fs-5" style="width: 25px;"></i> تغيير كلمة السر</button>
                    
                    <div class="border-top mt-3 pt-2">
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100 fw-bold rounded-3 py-2"><i class="fas fa-sign-out-alt me-1"></i> تسجيل الخروج</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="tab-content" id="v-pills-tabContent">
                
                <div class="tab-pane fade show active" id="content-orders" role="tabpanel">
                    <div class="bg-white rounded-4 p-4 border shadow-sm">
                        <h5 class="fw-black text-dark mb-1" style="font-weight: 800;"><i class="fas fa-box text-orange me-1" style="color: #ea580c;"></i> سجل طلباتي السابقة</h5>
                        <p class="text-muted small mb-4">تابع حركة شحناتك وفواتيرك الصادرة من مستودعات منصة شام حياً</p>
                        
                        @php
                            $userOrders = \Illuminate\Support\Facades\DB::table('orders')->where('user_id', Auth::id())->latest()->get();
                        @endphp

                        @if($userOrders->count() > 0)
                            <div class="table-responsive">
                                <table class="table align-middle text-center border m-0">
                                    <thead class="bg-light small text-secondary fw-bold">
                                        <tr>
                                            <th style="padding: 12px;">رقم الفاتورة</th>
                                            <th>التاريخ</th>
                                            <th>المبلغ الإجمالي</th>
                                            <th>حالة الدفع</th>
                                            <th>حالة التوصيل</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($userOrders as $order)
                                            <tr class="small">
                                                <td class="fw-bold text-primary py-3">
                                                    <a href="{{ route('cart.invoice', $order->id) }}" class="text-decoration-none"><i class="fas fa-file-invoice me-1"></i> {{ $order->invoice_number }}</a>
                                                </td>
                                                <td class="text-muted">{{ date('Y-m-d H:i', strtotime($order->created_at)) }}</td>
                                                <td class="fw-bold text-dark">{{ number_format($order->total_price) }} ل.س</td>
                                                <td>
                                                    <span class="badge rounded-pill px-2.5 py-1 {{ ($order->payment_status ?? 'paid') == 'paid' ? 'bg-success text-white' : 'bg-warning text-dark' }}">
                                                        {{ ($order->payment_status ?? 'paid') == 'paid' ? 'مدفوع 💳' : 'معلق' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @php
                                                        $statusMap = ['pending' => 'قيد المعالجة ⏳', 'shipped' => 'تم الشحن 🚛', 'completed' => 'تم التسليم ✅', 'cancelled' => 'ملغي ❌'];
                                                        $currentStatus = $order->status ?? 'pending';
                                                    @endphp
                                                    <span class="fw-bold text-secondary">{{ $statusMap[$currentStatus] ?? 'قيد الانتظار' }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-box-open text-muted opacity-25 mb-3 d-block" style="font-size: 50px;"></i>
                                <h6 class="fw-bold text-secondary">لا توجد طلبات سابقة مسجلة بحسابك حتى الآن!</h6>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="tab-pane fade" id="content-wallet" role="tabpanel">
                    <div class="bg-white rounded-4 p-4 border shadow-sm">
                        <h5 class="fw-black text-dark mb-1" style="font-weight: 800;"><i class="fas fa-wallet text-orange me-1" style="color: #ea580c;"></i> رصيد محفظة ShamCash</h5>
                        <p class="text-muted small mb-4">إدارة الرصيد المالي وإرسال حركات شحن وتغذية الحساب</p>
                        
                        <div class="p-4 rounded-3 text-white mb-4 text-center shadow-sm" style="background: linear-gradient(135deg, #1e3a8a 0%, #10b981 100%); max-width: 450px;">
                            <small class="opacity-90 d-block fw-semibold mb-1" style="font-size: 13px;">الرصيد المتاح الجاهز للاستخدام الفوري</small>
                            <h3 class="fw-black m-0" style="font-weight: 900; font-size: 32px;">{{ number_format(Auth::user()->balance, 2) }} <span style="font-size: 18px;">ل.س</span></h3>
                        </div>

                        <div class="bg-light rounded-3 p-3 border text-start" style="max-width: 550px;">
                            <span class="small fw-bold text-dark d-block mb-2 text-end"><i class="fas fa-coins text-warning me-1"></i> طلب شحن رصيد المحفظة الجديد حياً:</span>
                            <p class="text-muted text-end" style="font-size: 12px; line-height: 1.5;">يرجى تحويل قيمة الشحن المالي المباشر لحساب كاش الخاص بإدارة المنصة، ثم زودنا برقم وتفاصيل الحركة لتغذية حسابك بالملي:</p>
                            
                            <form action="{{ route('deposit.store') }}" method="POST" class="m-0">
                                @csrf
                                <div class="mb-3 text-end">
                                    <label class="form-label text-secondary small fw-bold mb-1">المبلغ المراد شحنه (ل.س)</label>
                                    <input type="number" name="amount" class="form-control rounded-3 py-2 text-dark fw-bold" placeholder="مثال: 50000" required min="1000">
                                </div>
                                <div class="mb-3 text-end">
                                    <label class="form-label text-secondary small fw-bold mb-1">رقم عملية التحويل / المرجع</label>
                                    <input type="text" name="transaction_number" class="form-control rounded-3 py-2 text-dark fw-bold" placeholder="أدخل رقم الإشعار المرجعي..." required>
                                </div>
                                <button type="submit" class="btn btn-dark w-100 rounded-3 fw-bold py-2 shadow-sm" style="background-color: #111827; border: none;"><i class="fas fa-paper-plane text-success me-1"></i> طلب شحن رصيد شام كاش</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="content-profile" role="tabpanel">
                    <div class="bg-white rounded-4 p-4 border shadow-sm" style="max-width: 550px;">
                        <h5 class="fw-black text-dark mb-1" style="font-weight: 800;"><i class="fas fa-user-edit text-orange me-1" style="color: #ea580c;"></i> إعدادات الحساب الشخصي</h5>
                        <p class="text-muted small mb-4">تحديث البيانات الأساسية للتواصل داخل المنصة</p>
                        
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label text-secondary small fw-bold mb-1">الاسم الكامل للمستخدم</label>
                                <input type="text" name="name" class="form-control rounded-3 py-2 text-dark fw-bold" value="{{ Auth::user()->name }}" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-secondary small fw-bold mb-1">البريد الإلكتروني الأساسي</label>
                                <input type="email" name="email" class="form-control rounded-3 py-2 text-dark fw-bold" value="{{ Auth::user()->email }}" required>
                            </div>
                            <button type="submit" class="btn btn-orange text-white w-100 rounded-3 fw-bold py-2 shadow-sm" style="background-color: #ea580c; border: none;">حفظ البيانات الحين</button>
                        </form>
                    </div>
                </div>

                <div class="tab-pane fade" id="content-address" role="tabpanel">
                    <div class="bg-white rounded-4 p-4 border shadow-sm" style="max-width: 600px;">
                        <h5 class="fw-black text-dark mb-1" style="font-weight: 800;"><i class="fas fa-map-marked-alt text-orange me-1" style="color: #ea580c;"></i> عنوان التوصيل والشحن الكامل</h5>
                        <p class="text-muted small mb-4">اختر الدولة والمدينة، وثبت تفاصيل سكنك لضمان الشحن السريع</p>
                        
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            <input type="hidden" name="name" value="{{ Auth::user()->name }}">
                            <input type="hidden" name="email" value="{{ Auth::user()->email }}">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-secondary small fw-bold mb-1"><i class="fas fa-globe text-primary me-1"></i> اختر الدولة</label>
                                    <select id="countrySelect" name="country" class="form-select rounded-3 py-2 text-dark fw-bold" required>
                                        <option value="" disabled selected>-- اختر الدولة للطلب --</option>
                                        <option value="syria">سوريا 🇸🇾</option>
                                        <option value="turkey">تركيا 🇹🇷</option>
                                        <option value="saudi">السعودية 🇸🇦</option>
                                        <option value="uae">الإمارات 🇦🇪</option>
                                        <option value="egypt">مصر 🇪🇬</option>
                                        <option value="iraq">العراق 🇮🇶</option>
                                        <option value="jordan">الأردن 🇯🇴</option>
                                        <option value="lebanon">لبنان 🇱🇧</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-secondary small fw-bold mb-1"><i class="fas fa-city text-primary me-1"></i> اختر المدينة</label>
                                    <select id="citySelect" name="city" class="form-select rounded-3 py-2 text-dark fw-bold" required disabled>
                                        <option value="" disabled selected>-- اختر الدولة أولاً --</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label text-secondary small fw-bold mb-1">المنطقة / الحي</label>
                                    <input type="text" name="district" class="form-control rounded-3 py-2 text-dark fw-bold" placeholder="مثال: الميدان، الشعلان، العزيزية، الفاتح، العليا..." value="{{ Auth::user()->district ?? '' }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-secondary small fw-bold mb-1">اسم الشارع والمعالم المقابلة</label>
                                    <input type="text" name="street" class="form-control rounded-3 py-2 text-dark fw-bold" placeholder="اسم الشارع وجانب أي مدرسة أو مسجد أو سوق..." value="{{ Auth::user()->street ?? '' }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-secondary small fw-bold mb-1">تفاصيل السكن الدقيقة (بناء، طابق، شقة)</label>
                                    <textarea name="address_details" class="form-control rounded-3 py-2 text-dark fw-bold" rows="3" placeholder="اكتب تفاصيل رقم البناء، الطابق، والجهة بالكامل لسهولة عمل المندوب..." required>{{ Auth::user()->address_details ?? '' }}</textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 rounded-3 fw-bold py-2 shadow-sm mt-4" style="background-color: #1e3a8a; border: none;">حفظ وتثبيت عنوان الشحن الحالي</button>
                        </form>
                    </div>
                </div>

                <div class="tab-pane fade" id="content-security" role="tabpanel">
                    <div class="bg-white rounded-4 p-4 border shadow-sm" style="max-width: 500px;">
                        <h5 class="fw-black text-dark mb-1" style="font-weight: 800;"><i class="fas fa-lock text-orange me-1" style="color: #ea580c;"></i> حماية الحساب وتغيير كلمة السر</h5>
                        <p class="text-muted small mb-4">قم بتغيير باسورك بشكل دوري لحماية محفظتك وبياناتك المباشرة</p>
                        
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            <input type="hidden" name="name" value="{{ Auth::user()->name }}">
                            <input type="hidden" name="email" value="{{ Auth::user()->email }}">

                            <div class="mb-3">
                                <label class="form-label text-secondary small fw-bold mb-1">كلمة السر الجديدة</label>
                                <input type="password" name="password" class="form-control rounded-3 py-2 text-dark fw-bold" placeholder="اكتب الباسورد الجديد (6 خانات على الأقل)..." required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-secondary small fw-bold mb-1">تأكيد كلمة السر الجديدة</label>
                                <input type="password" name="password_confirmation" class="form-control rounded-3 py-2 text-dark fw-bold" placeholder="أعد كتابة الباسورد للتأكيد الصارم..." required>
                            </div>
                            <button type="submit" class="btn btn-dark w-100 rounded-3 fw-bold py-2 shadow-sm" style="background-color: #1e293b; border: none;">تحديث وقفل كلمة السر الحين</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const citiesData = {
            syria: [
                { value: 'damascus', text: 'دمشق ✨' },
                { value: 'aleppo', text: 'حلب 🔥' },
                { value: 'homs', text: 'حمص' },
                { value: 'hama', text: 'حماة' },
                { value: 'latakia', text: 'اللاذقية' },
                { value: 'tartus', text: 'طرطوس' },
                { value: 'idlib', text: 'إدلب' },
                { value: 'daraa', text: 'درعا' },
                { value: 'sweida', text: 'السويداء' },
                { value: 'hasakah', text: 'الحسكة' },
                { value: 'deir-ez-zor', text: 'دير الزور' }
            ],
            turkey: [
                { value: 'istanbul', text: 'إسطنبول 🇹🇷' },
                { value: 'gaziantep', text: 'غازي عنتاب' },
                { value: 'hatay', text: 'هطاي / أنطاكيا' },
                { value: 'mersin', text: 'مرسين' },
                { value: 'bursa', text: 'بورصة' },
                { value: 'ankara', text: 'أنقرة' },
                { value: 'izmir', text: 'إزمير' },
                { value: 'şanlıurfa', text: 'أورفا' },
                { value: 'kahramanmaraş', text: 'مرعش' },
                { value: 'kayseri', text: 'قيصري' }
            ],
            saudi: [
                { value: 'riyadh', text: 'الرياض 🇸🇦' },
                { value: 'jeddah', text: 'جدة' },
                { value: 'mecca', text: 'مكة المكرمة' },
                { value: 'medina', text: 'المدينة المنورة' },
                { value: 'dammam', text: 'الدمام' },
                { value: 'khobar', text: 'الخبر' },
                { value: 'abha', text: 'أبها' }
            ],
            uae: [
                { value: 'dubai', text: 'دبي 🇦🇪' },
                { value: 'abu-dhabi', text: 'أبوظبي' },
                { value: 'sharjah', text: 'الشارقة' },
                { value: 'ajman', text: 'عجمان' },
                { value: 'al-ain', text: 'العين' }
            ],
            egypt: [
                { value: 'cairo', text: 'القاهرة 🇪🇬' },
                { value: 'alexandria', text: 'الإسكندرية' },
                { value: 'giza', text: 'الجيزة' },
                { value: 'mansoura', text: 'المنصورة' },
                { value: 'tanta', text: 'طنطا' }
            ],
            iraq: [
                { value: 'baghdad', text: 'بغداد 🇮🇶' },
                { value: 'erbil', text: 'أربيل' },
                { value: 'basra', text: 'البصرة' },
                { value: 'mosul', text: 'الموصل' },
                { value: 'sulaymaniyah', text: 'السليمانية' }
            ],
            jordan: [
                { value: 'amman', text: 'عمان 🇯🇴' },
                { value: 'irbid', text: 'إربد' },
                { value: 'zarqa', text: 'الزرقاء' },
                { value: 'aqaba', text: 'العقبة' }
            ],
            lebanon: [
                { value: 'beirut', text: 'بيروت 🇱🇧' },
                { value: 'tripoli', text: 'طرابلس' },
                { value: 'saida', text: 'صيدا' },
                { value: 'zahle', text: 'زحلة' }
            ]
        };

        const countrySelect = document.getElementById('countrySelect');
        const citySelect = document.getElementById('citySelect');

        countrySelect.addEventListener('change', function() {
            const selectedCountry = this.value;

            citySelect.innerHTML = '<option value="" disabled selected>-- اختر المدينة الآن --</option>';
            
            if (citiesData[selectedCountry]) {
                citySelect.disabled = false;
                citiesData[selectedCountry].forEach(function(city) {
                    const option = document.createElement('option');
                    option.value = city.value;
                    option.textContent = city.text;
                    citySelect.appendChild(option);
                });
            } else {
                citySelect.disabled = true;
            }
        });
    });
</script>

<style>
    .nav-pills .nav-link { color: #475569; background-color: transparent; transition: all 0.25s ease; border-right: 3px solid transparent; border-radius: 0; }
    .nav-pills .nav-link:hover { color: #ea580c; background-color: #f8fafc; }
    .nav-pills .nav-link.active { color: #ea580c !important; background-color: #ffedd5 !important; border-right: 3px solid #ea580c !important; }
</style>
@endsection