<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { 
        Schema::create('banners', function (Blueprint $t) {
            $t->id(); $t->string('title'); $t->string('subtitle')->nullable(); $t->string('image');
            $t->string('link_url')->nullable(); $t->string('button_text')->nullable();
            $t->boolean('is_active')->default(true); $t->integer('sort_order')->default(0);
            $t->timestamps(); $t->index(['is_active','sort_order']);
        }); }
    public function down(): void { Schema::dropIfExists('banners'); }
};
