<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lab_order_id');
            $table->unsignedBigInteger('lab_test_id');
            $table->enum('status', ['pending', 'collected', 'processing', 'completed', 'cancelled'])->default('pending');
            $table->dateTime('sample_collected_at')->nullable();
            $table->unsignedBigInteger('collected_by')->nullable();
            $table->text('result')->nullable();
            $table->enum('result_status', ['normal', 'abnormal', 'critical'])->nullable();
            $table->text('result_notes')->nullable();
            $table->unsignedBigInteger('resulted_by')->nullable();
            $table->dateTime('resulted_at')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->dateTime('verified_at')->nullable();
            $table->timestamps();

            $table->foreign('lab_order_id')->references('id')->on('lab_orders')->cascadeOnDelete();
            $table->foreign('lab_test_id')->references('id')->on('lab_tests')->cascadeOnDelete();
            $table->foreign('collected_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('resulted_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('verified_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_order_items');
    }
};
