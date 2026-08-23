<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('feature_flags', function (Blueprint $table): void {
            $table->id();
            $table->string('key')->unique();
            $table->boolean('enabled')->default(false)->index();
            $table->unsignedTinyInteger('rollout_percentage')->default(0);
            $table->jsonb('rules')->nullable();
            $table->timestampsTz();
        });
        Schema::create('feature_flag_targets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('feature_flag_id')->constrained('feature_flags')->cascadeOnDelete();
            $table->string('target_type',32);
            $table->string('target_key',128);
            $table->boolean('enabled');
            $table->timestampsTz();
            $table->unique(['feature_flag_id','target_type','target_key'],'flag_target_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feature_flag_targets');
        Schema::dropIfExists('feature_flags');
    }
};
