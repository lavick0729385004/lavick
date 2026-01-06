<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('insurance_schemes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insurance_company_id')->constrained('insurance_companies')->cascadeOnDelete();
            $table->string('scheme_name');
            $table->enum('scheme_type', ['corporate', 'individual', 'family']);
            $table->decimal('coverage_percentage', 5, 2);
            $table->decimal('max_coverage_amount', 14, 2);
            $table->boolean('requires_preauthorization')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insurance_schemes');
    }
};
