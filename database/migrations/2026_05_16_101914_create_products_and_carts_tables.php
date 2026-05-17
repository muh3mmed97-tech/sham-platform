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
        // 1. إنشاء جدول المنتجات بالصيغة الكاملة والصحيحة لمتجر مدى
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 15, 2);
            $table->integer('quantity')->default(0); // إضافة عمود الكمية رسمياً في قاعدة البيانات
            $table->string('image_path')->nullable(); // إضافة عمود مسار الصورة رسمياً في قاعدة البيانات
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // ربطه بالأقسام
            $table->timestamps();
        });

        // 2. إنشاء جدول السلة (إذا كان موجوداً في نفس الملف لديك)
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('session_id')->nullable();
            $table->timestamps();
        });

        // 3. جدول عناصر السلة
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
        Schema::dropIfExists('products');
    }
};