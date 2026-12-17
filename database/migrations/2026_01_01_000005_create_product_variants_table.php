<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { 
        Schema::create('product_variants', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('size')->nullable(); $t->string('color')->nullable();
            $t->decimal('price', 10, 2)->nullable(); $t->integer('stock')->default(0);
            $t->string('sku')->nullable()->unique(); $t->timestamps();
            $t->index(['product_id','size','color']);
        }); }
    public function down(): void { Schema::dropIfExists('product_variants'); }
};
