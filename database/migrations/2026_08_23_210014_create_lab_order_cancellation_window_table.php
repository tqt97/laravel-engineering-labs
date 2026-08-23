<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_order_cancellation_window', function (Blueprint $table): void {
            $table->id();
            $table->string('reference');
            $table->string('status');
            $table->bigInteger('amount_minor')->default(0);
            $table->string('currency');
            $table->timestamps();
            $table->index('reference');
        });
    }
    public function down(): void { Schema::dropIfExists('lab_order_cancellation_window'); }
};
