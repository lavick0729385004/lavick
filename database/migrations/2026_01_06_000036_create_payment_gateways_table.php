<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('display_name');
            $table->boolean('is_active')->default(false);
            $table->boolean('is_default')->default(false);
            $table->json('config'); // Encrypted
            $table->json('supported_currencies')->default('["KES", "USD", "TZS"]');
            $table->decimal('min_amount', 12, 2)->default(1);
            $table->decimal('max_amount', 12, 2)->default(500000);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};
