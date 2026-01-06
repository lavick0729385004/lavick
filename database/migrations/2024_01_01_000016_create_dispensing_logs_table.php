<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dispensing_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('prescription_item_id');
            $table->unsignedBigInteger('batch_id')->nullable();
            $table->unsignedSmallInteger('quantity_dispensed');
            $table->unsignedBigInteger('dispensed_by');
            $table->boolean('patient_acknowledged')->default(false);
            $table->timestamps();

            $table->foreign('prescription_item_id')->references('id')->on('prescription_items')->cascadeOnDelete();
            $table->foreign('batch_id')->references('id')->on('inventory_batches')->nullOnDelete();
            $table->foreign('dispensed_by')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dispensing_logs');
    }
};
