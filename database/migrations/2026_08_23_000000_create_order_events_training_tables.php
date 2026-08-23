<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('event_orders', function (Blueprint $table): void {
            $table->id();
            $table->string('status',24)->index();
            $table->bigInteger('total_minor');
            $table->timestampsTz();
        });
        Schema::create('outbox_events', function (Blueprint $table): void {
            $table->id();
            $table->uuid('event_id')->unique();
            $table->string('aggregate_type',64);
            $table->string('aggregate_id',64)->index();
            $table->string('event_type',128)->index();
            $table->jsonb('payload');
            $table->timestampTz('published_at')->nullable()->index();
            $table->timestampsTz();
        });
        Schema::create('consumed_messages', function (Blueprint $table): void {
            $table->id();
            $table->uuid('message_id')->unique();
            $table->string('consumer',96);
            $table->timestampTz('consumed_at')->useCurrent();
            $table->unique(['message_id','consumer']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consumed_messages');
        Schema::dropIfExists('outbox_events');
        Schema::dropIfExists('event_orders');
    }
};
