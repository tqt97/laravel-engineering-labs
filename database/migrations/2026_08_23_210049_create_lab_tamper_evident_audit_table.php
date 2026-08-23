<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_tamper_evident_audit', function (Blueprint $table): void {
            $table->id();
            $table->string('actor_key');
            $table->string('action');
            $table->string('record_hash');
            $table->string('previous_hash')->nullable();
            $table->timestamps();
            $table->index('actor_key');
        });
    }
    public function down(): void { Schema::dropIfExists('lab_tamper_evident_audit'); }
};
