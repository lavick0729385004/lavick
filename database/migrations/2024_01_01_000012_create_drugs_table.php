<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drugs', function (Blueprint $table) {
            $table->id();
            $table->string('drug_code')->unique();
            $table->string('name');
            $table->string('generic_name')->nullable();
            $table->unsignedBigInteger('category_id');
            $table->enum('drug_type', ['tablet', 'capsule', 'syrup', 'injection', 'cream', 'drops', 'other'])->default('tablet');
            $table->string('strength');
            $table->string('unit')->default('mg');
            $table->string('manufacturer')->nullable();
            $table->boolean('requires_prescription')->default(true);
            $table->boolean('controlled_substance')->default(false);
            $table->unsignedInteger('reorder_level')->default(100);
            $table->text('storage_instructions')->nullable();
            $table->json('side_effects')->nullable();
            $table->json('contraindications')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('drug_categories')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drugs');
    }
};
