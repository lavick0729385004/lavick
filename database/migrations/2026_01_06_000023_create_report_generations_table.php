<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_definition_id')->constrained('report_definitions')->onDelete('cascade');
            $table->foreignId('saved_report_id')->nullable()->constrained('saved_reports')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->json('filters_used')->nullable();
            $table->enum('format', ['pdf', 'excel', 'csv', 'html'])->default('html');
            $table->string('file_path')->nullable();
            $table->bigInteger('file_size')->nullable();
            $table->integer('records_count')->default(0);
            $table->integer('generation_time_ms')->nullable();
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending')->index();
            $table->text('error_message')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status', 'created_at']);
            $table->index(['report_definition_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_generations');
    }
};
