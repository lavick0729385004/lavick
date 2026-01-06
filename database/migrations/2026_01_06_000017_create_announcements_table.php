<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->enum('type', ['info', 'warning', 'urgent'])->default('info');
            $table->json('target_roles')->nullable(); // Array of role IDs
            $table->json('target_departments')->nullable(); // Array of department IDs
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index('is_pinned');
            $table->index('start_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
