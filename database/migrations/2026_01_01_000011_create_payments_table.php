<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { 
        Schema::create('payments', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->enum('method', ['cod','esewa','khalti']); $t->decimal('amount', 10, 2);
            $t->string('transaction_id')->nullable()->unique(); $t->string('reference')->nullable();
            $t->enum('status', ['pending','completed','failed','refunded'])->default('pending');
            $t->json('gateway_response')->nullable(); $t->timestamps();
            $t->index(['order_id','status']);
        }); }
    public function down(): void { Schema::dropIfExists('payments'); }
};
