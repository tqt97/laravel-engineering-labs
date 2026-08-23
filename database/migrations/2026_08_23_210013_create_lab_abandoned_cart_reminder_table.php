<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_abandoned_cart_reminder', function (Blueprint $table): void {
            $table->id();
            $table->string('cart_key');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('status');
            $table->bigInteger('total_minor')->default(0);
            $table->timestamps();
            $table->index('cart_key');
        });
    }
    public function down(): void { Schema::dropIfExists('lab_abandoned_cart_reminder'); }
};
