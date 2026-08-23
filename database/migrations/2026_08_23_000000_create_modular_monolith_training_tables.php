<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sales_orders', function (Blueprint $table): void {
            $table->id();
            $table->string('status',24)->index();
            $table->bigInteger('total_minor');
            $table->timestampsTz();
        });
        Schema::create('billing_payments', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('sales_order_id')->index();
            $table->string('status',24)->index();
            $table->bigInteger('amount_minor');
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('billing_payments');
        Schema::dropIfExists('sales_orders');
    }
};
