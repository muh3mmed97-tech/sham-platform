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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // ربط التذكرة بالعميل صاحب الحساب
            $table->string('subject'); // عنوان الاستفسار
            $table->string('department'); // القسم المختص (محفظة، شحن، عام)
            $table->text('message'); // نص التذكرة بالكامل
            $table->text('reply')->nullable(); // رد الإدارة (يكون فارغاً في البداية)
            $table->string('status')->default('open'); // حالة التذكرة (open, replied, closed)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};