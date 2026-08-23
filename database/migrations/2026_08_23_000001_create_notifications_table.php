<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('notifications', function (Blueprint $table): void { $table->id(); $table->string('event_type'); $table->json('payload'); $table->string('status')->index(); $table->timestamps(); });
        Schema::create('notification_deliveries', function (Blueprint $table): void { $table->id(); $table->foreignId('notification_id')->constrained()->cascadeOnDelete(); $table->string('channel'); $table->string('status')->index(); $table->unsignedInteger('attempts')->default(0); $table->string('external_id')->nullable(); $table->text('last_error')->nullable(); $table->timestamp('sent_at')->nullable(); $table->timestamps(); $table->index(['notification_id','channel']); });
    }
    public function down(): void { Schema::dropIfExists('notification_deliveries'); Schema::dropIfExists('notifications'); }
};
