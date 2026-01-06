<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('insurance_preauthorizations', function (Blueprint $table) {
            $table->id();
            $table->string('preauth_number')->unique();
            $table->foreignId('patient_insurance_id')->constrained('patient_insurance')->cascadeOnDelete();
            $table->foreignId('visit_id')->nullable()->constrained('visits')->nullOnDelete();
            $table->json('requested_services');
            $table->decimal('estimated_amount', 12, 2);
            $table->enum('status', ['pending', 'approved', 'denied', 'expired'])->default('pending');
            $table->decimal('approved_amount', 12, 2)->nullable();
            $table->string('approval_code')->nullable();
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('requested_at');
            $table->dateTime('responded_at')->nullable();
            $table->dateTime('valid_until')->nullable();
            $table->text('denial_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insurance_preauthorizations');
    }
};
