<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->unique()->constrained('patients')->cascadeOnDelete();
            $table->unsignedInteger('total_visits')->default(0);
            $table->decimal('total_spent', 12, 2)->default(0);
            $table->timestamp('last_visit_date')->nullable();
            $table->decimal('avg_visit_value', 10, 2)->default(0);
            $table->foreignId('primary_department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('primary_doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('risk_score', 5, 2)->default(0); // 0-100
            $table->decimal('churn_probability', 5, 2)->default(0); // 0-100
            $table->decimal('lifetime_value', 12, 2)->default(0);
            $table->timestamp('updated_at');
            $table->timestamps();

            $table->index(['risk_score']);
            $table->index(['churn_probability']);
            $table->index(['total_visits']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_analytics');
    }
};
