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
            $table->foreignId('patient_id')->unique()->constrained('patients')->onDelete('cascade');
            $table->integer('total_visits')->default(0);
            $table->decimal('total_spent', 12, 2)->default(0);
            $table->date('last_visit_date')->nullable();
            $table->decimal('avg_visit_value', 10, 2)->default(0);
            $table->string('primary_department')->nullable();
            $table->foreignId('primary_doctor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->decimal('risk_score', 5, 2)->default(0); // 0-100
            $table->decimal('churn_probability', 5, 2)->default(0); // 0-100
            $table->decimal('lifetime_value', 15, 2)->default(0);
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_analytics');
    }
};
