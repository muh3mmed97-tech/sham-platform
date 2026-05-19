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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            // ربط القطعة بالطلب الرئيسي التابعة له، وإذا حُذف الطلب تُحذف تفاصيله تلقائياً
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            // ربط القطعة بالمنتج الأصلي بجدول المنتجات
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            // الكمية التي اشتراها الزبون من هذا المنتج
            $table->integer('quantity');
            // سعر القطعة الواحدة وقت الشراء (لأن أسعار المنتجات قد تتغير بالمستقبل ونريد حفظ السعر القديم بالطلب)
            $table->decimal('price', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};