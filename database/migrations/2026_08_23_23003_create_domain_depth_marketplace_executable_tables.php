<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('dd_exec_marketplace_orders', function (Blueprint $table): void {
            $table->id();
            $table->uuid('correlation_id')->index();
            $table->string('business_key')->unique();
            $table->string('command_key')->unique();
            $table->string('status')->index();
            $table->unsignedBigInteger('amount_minor')->default(0);
            $table->unsignedInteger('version')->default(1);
            $table->json('snapshot')->nullable();
            $table->timestamps();
        });
        Schema::create('dd_exec_marketplace_outbox', function (Blueprint $table): void {
            $table->id();
            $table->uuid('correlation_id')->index();
            $table->string('event_id')->unique();
            $table->string('aggregate_key')->index();
            $table->unsignedInteger('aggregate_version');
            $table->string('event_type')->index();
            $table->json('payload');
            $table->string('status')->default('pending')->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
        Schema::create('dd_exec_marketplace_seller_projection', function (Blueprint $table): void {
            $table->id();
            $table->string('aggregate_key')->unique();
            $table->unsignedInteger('last_version')->default(0);
            $table->string('last_event_id')->nullable()->unique();
            $table->string('status')->index();
            $table->json('view_state');
            $table->timestamps();
        });
        Schema::create('dd_exec_marketplace_payout_attempts', function (Blueprint $table): void {
            $table->id();
            $table->uuid('correlation_id')->index();
            $table->string('idempotency_key')->unique();
            $table->string('aggregate_key')->index();
            $table->string('status')->index();
            $table->string('provider_reference')->nullable()->unique();
            $table->unsignedInteger('attempt_count')->default(0);
            $table->text('last_error')->nullable();
            $table->timestamp('reconciled_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('dd_exec_marketplace_payout_attempts');
        Schema::dropIfExists('dd_exec_marketplace_seller_projection');
        Schema::dropIfExists('dd_exec_marketplace_outbox');
        Schema::dropIfExists('dd_exec_marketplace_orders');
    }
};
