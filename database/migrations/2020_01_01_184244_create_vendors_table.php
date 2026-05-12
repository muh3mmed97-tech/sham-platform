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
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('store_name'); // اسم المتجر (مثلاً: مفروشات الفرات)
            $table->string('slug')->unique(); // رابط المتجر الاحترافي
            $table->string('owner_name'); // اسم صاحب المتجر
            $table->string('phone'); // رقم التواصل
            $table->boolean('is_active')->default(false); // حالة الحساب (مفعل أم لا)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};