<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('sales', function (Blueprint $table) {
            $table->id(); $table->string('invoice_number',50)->unique();
            $table->foreignId('medicine_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity'); $table->decimal('unit_price',10,2);
            $table->date('sale_date'); $table->string('customer_reference',150)->nullable();
            $table->decimal('total_amount',12,2); $table->timestamps();
            $table->index(['sale_date','medicine_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('sales'); }
};
