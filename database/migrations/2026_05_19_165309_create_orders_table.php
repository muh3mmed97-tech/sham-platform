<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // ربط الطلب بمعرّف المستخدم (الزبون)، وإذا حُذف المستخدم تُحذف طلباته تلقائياً لتنظيف القاعدة
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // السعر الإجمالي للطلب كاملاً
            $table->decimal('total_price', 10, 2);
            // حالة الطلب: قيد الانتظار (pending)، تم الشحن (shipped)، مكتمل (completed)، أو ملغي (cancelled)
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};