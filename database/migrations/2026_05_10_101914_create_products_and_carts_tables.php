<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable(); // أضفنا هذا السطر لأنه كان ينقصك
            $table->decimal('price', 15, 2);
            $table->string('image')->default('default.png');
            $table->foreignId('vendor_id')->nullable()->constrained()->onDelete('cascade');
            $table->json('attributes')->nullable();
            $table->timestamps();
        });

        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('carts');
        Schema::dropIfExists('products');
    }
};