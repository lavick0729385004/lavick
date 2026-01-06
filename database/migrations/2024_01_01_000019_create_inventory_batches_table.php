<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_batches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventory_item_id');
            $table->string('batch_number');
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('quantity_remaining');
            $table->decimal('unit_cost', 10, 2);
            $table->decimal('selling_price', 10, 2)->nullable();
            $table->date('manufacture_date')->nullable();
            $table->date('expiry_date');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->dateTime('received_date');
            $table->unsignedBigInteger('received_by');
            $table->timestamps();

            $table->foreign('inventory_item_id')->references('id')->on('inventory_items')->cascadeOnDelete();
            $table->foreign('supplier_id')->references('id')->on('suppliers')->nullOnDelete();
            $table->foreign('received_by')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_batches');
    }
};
