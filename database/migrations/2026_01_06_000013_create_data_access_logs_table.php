<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_access_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->nullable()->constrained('patients')->nullOnDelete();
            $table->string('record_type'); // Patient, EHR, Appointment, etc.
            $table->unsignedBigInteger('record_id');
            $table->enum('access_type', ['view', 'edit', 'print', 'export']);
            $table->text('access_reason')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('patient_id');
            $table->index('access_type');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_access_logs');
    }
};
