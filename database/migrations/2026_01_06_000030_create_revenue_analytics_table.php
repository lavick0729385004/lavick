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
            $table->foreignId('branch_id')->nullable()->constrained('branches')->onDelete('cascade');
            $table->foreignId('department_id')->nullable()->constrained('departments')->onDelete('cascade');
            $table->foreignId('service_category_id')->nullable()->constrained('service_categories')->onDelete('cascade');
            $table->decimal('total_revenue', 15, 2)->default(0);
            $table->integer('total_patients')->default(0);
            $table->decimal('avg_revenue_per_patient', 10, 2)->default(0);
            $table->json('payment_method_breakdown')->nullable(); // {cash: 0, card: 0, insurance: 0, ...}
            $table->timestamps();
            $table->index(['date', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revenue_analytics');
    }
};
