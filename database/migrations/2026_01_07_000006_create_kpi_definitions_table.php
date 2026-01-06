<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_definitions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('code')->unique()->index();
            $table->text('description')->nullable();
            $table->text('calculation_query');
            $table->decimal('target_value', 12, 2)->nullable();
            $table->string('unit')->nullable();
            $table->enum('trend_direction', ['up_good', 'down_good'])->default('up_good');
            $table->string('category')->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['category', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_definitions');
    }
};
