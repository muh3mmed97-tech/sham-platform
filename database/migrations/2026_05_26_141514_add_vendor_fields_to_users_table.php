<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $blueprint) {
            // حقل التمييز: user = عميل عادي، vendor = تاجر بالمنصة
            $blueprint->string('role')->default('user')->after('email');
            
            // متطلبات التاجر الزائدة (تكون nullable لأنها غير مطلوبة من العميل العادي)
            $blueprint->string('store_name')->nullable()->after('role');
            $blueprint->string('commercial_register')->nullable()->after('store_name'); // رقم السجل التجاري أو الهوية
            $blueprint->string('phone_number')->nullable()->after('commercial_register');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $blueprint) {
            $blueprint->dropColumn(['role', 'store_name', 'commercial_register', 'phone_number']);
        });
    }
};