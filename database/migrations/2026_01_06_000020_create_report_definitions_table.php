<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_definitions', function (Blueprint $table) {
            $table->id();
            $table->string('report_code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('category', ['financial', 'clinical', 'operational', 'inventory', 'pharmacy', 'lab', 'hr'])->index();
            $table->string('module');
            $table->string('query_class');
            $table->json('parameters')->nullable();
            $table->json('columns');
            $table->json('default_filters')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->string('requires_permission')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->index(['category', 'module']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_definitions');
    }
};
