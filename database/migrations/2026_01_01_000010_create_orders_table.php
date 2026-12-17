<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { 
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->string('order_number')->unique(); $t->foreignId('user_id')->constrained();
            $t->foreignId('address_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete();
            $t->enum('status', ['pending','confirmed','processing','shipped','delivered','cancelled'])->default('pending');
            $t->decimal('subtotal', 10, 2); $t->decimal('discount', 10, 2)->default(0);
            $t->decimal('delivery_charge', 10, 2)->default(0); $t->decimal('total', 10, 2);
            $t->enum('payment_method', ['cod','esewa','khalti'])->default('cod');
            $t->enum('payment_status', ['pending','paid','failed','refunded'])->default('pending');
            $t->text('notes')->nullable(); $t->softDeletes(); $t->timestamps();
            $t->index(['user_id','status','payment_status']);
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained(); $t->string('product_name');
            $t->string('variant_label')->nullable(); $t->integer('quantity');
            $t->decimal('price', 10, 2); $t->decimal('total', 10, 2); $t->timestamps();
        }); }
    public function down(): void { Schema::dropIfExists('order_items'); Schema::dropIfExists('orders'); }
};
