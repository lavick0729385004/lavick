<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revenue_analytics', function (Blueprint $table) {
            $table->id();
            $table->date('date')->index();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('service_category_id')->nullable()->constrained('service_categories')->nullOnDelete();
            $table->decimal('total_revenue', 12, 2)->default(0);
            $table->unsignedInteger('total_patients')->default(0);
            $table->decimal('avg_revenue_per_patient', 10, 2)->default(0);
            $table->json('payment_method_breakdown')->nullable();
            $table->timestamps();

            $table->index(['date', 'branch_id']);
            $table->index(['date', 'department_id']);
            $table->unique(['date', 'branch_id', 'department_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revenue_analytics');
    }
};
