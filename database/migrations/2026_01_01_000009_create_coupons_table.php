<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { 
        Schema::create('coupons', function (Blueprint $t) {
            $t->id(); $t->string('code')->unique(); $t->enum('type', ['percent','fixed'])->default('percent');
            $t->decimal('value', 10, 2); $t->decimal('min_order', 10, 2)->default(0);
            $t->decimal('max_discount', 10, 2)->nullable(); $t->integer('usage_limit')->nullable();
            $t->integer('used_count')->default(0); $t->date('expires_at')->nullable();
            $t->boolean('is_active')->default(true); $t->timestamps();
            $t->index(['code','is_active']);
        }); }
    public function down(): void { Schema::dropIfExists('coupons'); }
};
