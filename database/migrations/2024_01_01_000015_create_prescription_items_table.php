<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescription_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('prescription_id');
            $table->unsignedBigInteger('drug_id');
            $table->string('dosage');
            $table->string('frequency');
            $table->unsignedSmallInteger('duration_days');
            $table->unsignedSmallInteger('quantity');
            $table->text('instructions')->nullable();
            $table->boolean('is_dispensed')->default(false);
            $table->unsignedSmallInteger('dispensed_quantity')->nullable();
            $table->unsignedBigInteger('dispensed_by')->nullable();
            $table->dateTime('dispensed_at')->nullable();
            $table->timestamps();

            $table->foreign('prescription_id')->references('id')->on('prescriptions')->cascadeOnDelete();
            $table->foreign('drug_id')->references('id')->on('drugs')->cascadeOnDelete();
            $table->foreign('dispensed_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescription_items');
    }
};
