<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_stock_reservations', function (Blueprint $table): void {
            $table->id();
            $table->string('reservation_key')->unique();
            $table->string('sku')->index();
            $table->unsignedInteger('quantity');
            $table->string('status')->index();
            $table->timestamp('expires_at')->index();
            $table->timestamp('released_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_stock_reservations');
    }
};
