<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration // هذه الطريقة الحديثة في لارافيل 9 وما فوق
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('store_name')->nullable();
            $table->string('vendor_phone')->nullable();
            $table->string('store_type')->nullable();
            $table->string('role')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['store_name', 'vendor_phone', 'store_type', 'role']);
        });
    }
};