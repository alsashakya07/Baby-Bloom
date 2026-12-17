<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { 
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name'); $t->string('slug')->unique(); $t->text('description');
            $t->text('short_description')->nullable(); $t->decimal('price', 10, 2);
            $t->decimal('compare_price', 10, 2)->nullable(); $t->string('sku')->unique();
            $t->string('brand')->nullable(); $t->integer('stock')->default(0);
            $t->boolean('is_featured')->default(false); $t->boolean('is_active')->default(true);
            $t->string('age_group')->nullable(); $t->softDeletes(); $t->timestamps();
            $t->index(['category_id','is_active','is_featured']);
            // Fulltext is MySQL/Postgres only — SQLite (used on Vercel) does not support it.
            // Search uses LIKE queries, so nothing is lost by skipping it there.
            if (in_array(Schema::getConnection()->getDriverName(), ['mysql', 'pgsql'])) {
                $t->fullText(['name','description']);
            }
        }); }
    public function down(): void { Schema::dropIfExists('products'); }
};
