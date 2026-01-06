<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('patient_insurance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('insurance_company_id')->constrained('insurance_companies')->cascadeOnDelete();
            $table->foreignId('scheme_id')->constrained('insurance_schemes')->cascadeOnDelete();
            $table->string('member_number')->unique();
            $table->string('policy_number')->unique();
            $table->string('principal_member_name');
            $table->string('relationship');
            $table->date('valid_from');
            $table->date('valid_to');
            $table->decimal('coverage_limit', 14, 2);
            $table->decimal('utilized_amount', 14, 2)->default(0);
            $table->enum('status', ['active', 'expired', 'suspended'])->default('active');
            $table->string('card_photo')->nullable();
            $table->timestamps();
            $table->index('patient_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_insurance');
    }
};
