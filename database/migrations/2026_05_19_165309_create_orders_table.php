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
        // إنشاء جدول الطلبات المطور والمتوافق مع نظام الفواتير حياً 🌟
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // ربط الطلب بمعرّف المستخدم (الزبون)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // رقم الفاتورة المميز (الذي كان ناقصاً ويسبب المشكلة)
            $table->string('invoice_number')->unique(); 
            
            // السعر الإجمالي للطلب كاملاً
            $table->decimal('total_price', 15, 2);
            
            // حالة الدفع: مدفوع (paid) أو قيد الانتظار (pending)
            $table->string('payment_status')->default('pending');
            
            // حالة الطلب العامة للتوصيل والشحن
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