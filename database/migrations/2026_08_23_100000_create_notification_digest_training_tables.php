<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('digest_buckets', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('policy',32);
            $table->timestampTz('window_start');
            $table->timestampTz('window_end');
            $table->string('status',24)->index();
            $table->timestampsTz();
            $table->unique(['user_id','policy','window_start','window_end'],'digest_window_unique');
        });
        Schema::create('digest_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('digest_bucket_id')->constrained('digest_buckets')->cascadeOnDelete();
            $table->string('notification_id',96);
            $table->jsonb('payload');
            $table->timestampsTz();
            $table->unique(['digest_bucket_id','notification_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('digest_items');
        Schema::dropIfExists('digest_buckets');
    }
};
