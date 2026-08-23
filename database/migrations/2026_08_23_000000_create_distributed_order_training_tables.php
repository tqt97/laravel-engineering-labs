<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_sagas', function (Blueprint $table): void {
            $table->id();
            $table->uuid('saga_id')->unique();
            $table->unsignedBigInteger('order_id')->index();
            $table->string('status',24)->index();
            $table->string('current_step',64)->nullable();
            $table->jsonb('context')->nullable();
            $table->timestampsTz();
        });
        Schema::create('saga_steps', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_saga_id')->constrained('order_sagas')->cascadeOnDelete();
            $table->string('step',64);
            $table->string('status',24)->index();
            $table->string('message_id')->nullable()->unique();
            $table->jsonb('result')->nullable();
            $table->timestampsTz();
            $table->unique(['order_saga_id','step']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saga_steps');
        Schema::dropIfExists('order_sagas');
    }
};
