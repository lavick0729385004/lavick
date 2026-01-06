<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dashboard_widgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dashboard_id')->constrained('dashboards')->onDelete('cascade');
            $table->string('widget_type');
            $table->string('title');
            $table->json('config')->nullable();
            $table->integer('position_x');
            $table->integer('position_y');
            $table->integer('width')->default(4);
            $table->integer('height')->default(3);
            $table->integer('refresh_interval')->default(300); // seconds
            $table->timestamps();
            $table->index('dashboard_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dashboard_widgets');
    }
};
