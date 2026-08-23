<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('status',24)->index();
            $table->string('plan_code',64);
            $table->timestampTz('current_period_end')->index();
            $table->timestampsTz();
        });
        Schema::create('renewal_attempts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('subscription_id')->constrained()->cascadeOnDelete();
            $table->string('period_key',32);
            $table->string('status',24)->index();
            $table->string('idempotency_key')->unique();
            $table->unsignedInteger('attempt_no');
            $table->timestampsTz();
            $table->unique(['subscription_id','period_key','attempt_no'],'renewal_attempt_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('renewal_attempts');
        Schema::dropIfExists('subscriptions');
    }
};
