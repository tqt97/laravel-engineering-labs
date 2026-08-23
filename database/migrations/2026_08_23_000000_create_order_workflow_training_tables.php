<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('workflow_orders', function (Blueprint $table): void {
            $table->id();
            $table->string('status',24)->index();
            $table->unsignedBigInteger('customer_id')->index();
            $table->bigInteger('total_minor');
            $table->timestampsTz();
        });
        Schema::create('order_transitions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workflow_order_id')->constrained('workflow_orders')->cascadeOnDelete();
            $table->string('from_state',24)->nullable();
            $table->string('to_state',24);
            $table->string('reason')->nullable();
            $table->timestampTz('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_transitions');
        Schema::dropIfExists('workflow_orders');
    }
};
