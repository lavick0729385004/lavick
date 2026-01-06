<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operational_metrics', function (Blueprint $table) {
            $table->id();
            $table->date('date')->index();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->enum('metric_type', ['wait_time', 'bed_occupancy', 'lab_tat', 'pharmacy_tat', 'emergency_tat'])->index();
            $table->decimal('value', 10, 2);
            $table->decimal('target', 10, 2)->nullable();
            $table->decimal('variance', 10, 2)->nullable();
            $table->timestamps();

            $table->index(['date', 'metric_type']);
            $table->index(['date', 'branch_id', 'metric_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operational_metrics');
    }
};
