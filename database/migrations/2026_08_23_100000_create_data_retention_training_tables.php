<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('retained_records', function (Blueprint $table): void {
            $table->id();
            $table->string('record_type',64)->index();
            $table->jsonb('payload');
            $table->boolean('legal_hold')->default(false)->index();
            $table->timestampTz('retain_until')->index();
            $table->timestampTz('purged_at')->nullable();
            $table->timestampsTz();
        });
        Schema::create('retention_runs', function (Blueprint $table): void {
            $table->id();
            $table->uuid('run_id')->unique();
            $table->unsignedBigInteger('purged_count')->default(0);
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retention_runs');
        Schema::dropIfExists('retained_records');
    }
};
