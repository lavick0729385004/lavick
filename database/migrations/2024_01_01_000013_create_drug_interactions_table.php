<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drug_interactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('drug_id');
            $table->unsignedBigInteger('interacts_with_drug_id');
            $table->enum('severity', ['mild', 'moderate', 'severe', 'contraindicated'])->default('mild');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('drug_id')->references('id')->on('drugs')->cascadeOnDelete();
            $table->foreign('interacts_with_drug_id')->references('id')->on('drugs')->cascadeOnDelete();
            $table->unique(['drug_id', 'interacts_with_drug_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drug_interactions');
    }
};
