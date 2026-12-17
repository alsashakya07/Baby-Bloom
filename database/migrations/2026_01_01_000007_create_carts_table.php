<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { 
        Schema::create('carts', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('session_id')->nullable(); $t->timestamps();
            $t->index(['user_id','session_id']);
        });
        Schema::create('cart_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('cart_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            $t->integer('quantity')->default(1); $t->decimal('price', 10, 2); $t->timestamps();
            $t->unique(['cart_id','product_id','product_variant_id']);
        }); }
    public function down(): void { Schema::dropIfExists('cart_items'); Schema::dropIfExists('carts'); }
};
