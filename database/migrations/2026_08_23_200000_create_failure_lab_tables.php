<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_stock_items', function (Blueprint $table): void {
            $table->id();
            $table->string('sku')->unique();
            $table->integer('available')->default(0);
            $table->unsignedBigInteger('version')->default(0);
            $table->timestamps();
        });

        Schema::create('lab_idempotency_receipts', function (Blueprint $table): void {
            $table->id();
            $table->string('idempotency_key', 120)->unique();
            $table->uuid('response_id');
            $table->unsignedInteger('side_effect_count')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_idempotency_receipts');
        Schema::dropIfExists('lab_stock_items');
    }
};
