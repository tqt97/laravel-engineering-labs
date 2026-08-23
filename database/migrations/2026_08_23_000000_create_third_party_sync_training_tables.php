<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sync_sources', function (Blueprint $table): void {
            $table->id();
            $table->string('provider')->unique();
            $table->string('cursor')->nullable();
            $table->timestampTz('last_synced_at')->nullable();
            $table->timestampsTz();
        });
        Schema::create('sync_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sync_source_id')->constrained('sync_sources')->cascadeOnDelete();
            $table->string('external_id');
            $table->string('entity_type', 64)->index();
            $table->char('payload_hash',64);
            $table->jsonb('canonical_payload');
            $table->timestampsTz();
            $table->unique(['sync_source_id','entity_type','external_id'],'sync_external_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sync_records');
        Schema::dropIfExists('sync_sources');
    }
};
