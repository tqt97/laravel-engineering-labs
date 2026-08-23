<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('webhook_inbox', function (Blueprint $table): void {
            $table->id();
            $table->string('provider',32);
            $table->string('event_id');
            $table->char('payload_hash',64);
            $table->jsonb('payload');
            $table->string('status',24)->index();
            $table->timestampTz('processed_at')->nullable();
            $table->timestampsTz();
            $table->unique(['provider','event_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_inbox');
    }
};
