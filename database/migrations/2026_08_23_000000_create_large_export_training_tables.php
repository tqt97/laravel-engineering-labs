<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('export_jobs', function (Blueprint $table): void {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->string('status',24)->index();
            $table->jsonb('criteria')->nullable();
            $table->unsignedInteger('parts_count')->default(0);
            $table->timestampsTz();
        });
        Schema::create('export_parts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('export_job_id')->constrained('export_jobs')->cascadeOnDelete();
            $table->unsignedInteger('part_no');
            $table->string('path')->nullable();
            $table->unsignedBigInteger('rows_count')->default(0);
            $table->string('status',24)->index();
            $table->timestampsTz();
            $table->unique(['export_job_id','part_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('export_parts');
        Schema::dropIfExists('export_jobs');
    }
};
