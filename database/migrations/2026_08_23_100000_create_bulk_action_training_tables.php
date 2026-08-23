<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bulk_jobs', function (Blueprint $table): void {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->string('action',64);
            $table->string('status',24)->index();
            $table->unsignedBigInteger('success_count')->default(0);
            $table->unsignedBigInteger('failure_count')->default(0);
            $table->timestampsTz();
        });
        Schema::create('bulk_job_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('bulk_job_id')->constrained('bulk_jobs')->cascadeOnDelete();
            $table->string('target_id',96);
            $table->string('status',24)->index();
            $table->text('error')->nullable();
            $table->timestampsTz();
            $table->unique(['bulk_job_id','target_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulk_job_items');
        Schema::dropIfExists('bulk_jobs');
    }
};
