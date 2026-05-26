<x-app-layout>
    <div class="container mx-auto px-4 py-6" dir="rtl">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">📦 إدارة طلبات منصة مدى</h2>
            <span class="text-sm bg-gray-100 text-gray-600 py-1 px-3 rounded-md font-mono">تحديث فوري</span>
        </div>

        {{-- رسائل التنبيه والنجاح --}}
        @if(session('success'))
            <div class="bg-green-100 border-r-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4 shadow-sm font-bold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-r-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4 shadow-sm font-bold">
                {{ session('error') }}
            </div>
        @endif

        {{-- جدول عرض الطلبات --}}
        <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal border-b border-gray-200">
                            <th class="py-3 px-6 text-right font-bold">رقم الطلب</th>
                            <th class="py-3 px-6 text-right font-bold">الزبون</th>
                            <th class="py-3 px-6 text-center font-bold">إجمالي المبلغ</th>
                            <th class="py-3 px-6 text-center font-bold">تاريخ الطلب</th>
                            <th class="py-3 px-6 text-center font-bold">حالة الطلب</th>
                            <th class="py-3 px-6 text-center font-bold">اتخاذ إجراء</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm font-light">
                        @forelse($orders as $order)
                        <tr class="border-b border-gray-200 hover:bg-gray-50 transition duration-150">
                            <td class="py-4 px-6 text-right font-bold text-gray-900">
                                #{{ $order->id }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="font-semibold text-gray-800">{{ $order->user->name }}</div>
                                <div class="text-xs text-gray-400 font-mono">{{ $order->user->email }}</div>
                            </td>
                            <td class="py-4 px-6 text-center font-bold text-emerald-600 text-base">
                                {{ number_format($order->total_price, 2) }} د.أ
                            </td>
                            <td class="py-4 px-6 text-center font-mono text-gray-500">
                                {{ $order->created_at->format('Y-m-d H:i') }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($order->status == 'pending')
                                    <span class="bg-amber-100 text-amber-800 py-1 px-3 rounded-full text-xs font-bold border border-amber-200">معلق</span>
                                @elseif($order->status == 'processing')
                                    <span class="bg-blue-100 text-blue-800 py-1 px-3 rounded-full text-xs font-bold border border-blue-200">قيد التجهيز</span>
                                @elseif($order->status == 'shipped')
                                    <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs font-bold border border-green-200">تم الشحن</span>
                                @elseif($order->status == 'cancelled')
                                    <span class="bg-red-100 text-red-800 py-1 px-3 rounded-full text-xs font-bold border border-red-200">ملغي ومسترد</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($order->status !== 'cancelled')
                                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="bg-white border border-gray-300 text-gray-700 text-sm rounded-lg p-1.5 shadow-sm cursor-pointer font-medium">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ معلق</option>
                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>🔄 قيد التجهيز</option>
                                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>🚀 تم الشحن</option>
                                        <option value="cancelled" class="text-red-600 font-bold">❌ إلغاء وإرجاع المال</option>
                                    </select>
                                </form>
                                @else
                                    <span class="text-xs text-gray-400 italic">مغلق (تم الاسترداد)</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-400 font-medium bg-gray-50">
                                لا توجد طلبات واردة إلى المنصة حتى الآن.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>